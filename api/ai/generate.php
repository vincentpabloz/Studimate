<?php
require_once dirname(__DIR__, 2) . '/includes/session_bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function aiApiRespond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (empty($_SESSION['user_id'])) {
    aiApiRespond(401, ['success' => false, 'message' => 'Sign in to use AI tools.']);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    aiApiRespond(405, ['success' => false, 'message' => 'Use POST to generate AI content.']);
}

require '../../config/db.php';
require '../../config/env.php';
require '../../includes/study_helpers.php';

foreach ([
    '../../classes/AI/AiProviderException.php',
    '../../classes/AI/AiProviderInterface.php',
    '../../classes/AI/AiHttp.php',
    '../../classes/AI/GeminiProvider.php',
    '../../classes/AI/OpenAiProvider.php',
    '../../classes/AI/HuggingFaceProvider.php',
    '../../classes/AI/AiCircuitBreaker.php',
    '../../classes/AI/AiResponseCache.php',
    '../../classes/AI/AiRateLimiter.php',
    '../../classes/AI/AiRouter.php',
] as $file) {
    require_once $file;
}

$input = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($input)) {
    aiApiRespond(400, ['success' => false, 'message' => 'The request body must be valid JSON.']);
}

$csrfToken = is_string($_SESSION['csrf_token'] ?? null) ? $_SESSION['csrf_token'] : '';
$submittedCsrf = is_string($input['csrf_token'] ?? null) ? $input['csrf_token'] : '';
if ($csrfToken === '' || !hash_equals($csrfToken, $submittedCsrf)) {
    aiApiRespond(403, ['success' => false, 'message' => 'Your session expired. Reload the page and try again.']);
}

$prompt = is_string($input['prompt'] ?? null) ? trim($input['prompt']) : '';
$outputType = is_string($input['output_type'] ?? null) ? $input['output_type'] : null;
if ($prompt === '' || mb_strlen($prompt) > 50000) {
    aiApiRespond(400, ['success' => false, 'message' => 'Provide a prompt with 1 to 50,000 characters.']);
}
if ($outputType !== null && !in_array($outputType, ['quiz', 'flashcard', 'explanation'], true)) {
    aiApiRespond(400, ['success' => false, 'message' => 'Choose a supported output type.']);
}

$rateLimit = max(1, (int)(getenv('AI_RATE_LIMIT_PER_USER_PER_MINUTE') ?: 10));
$storageRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'studimate-ai';
$rateLimiter = new AiRateLimiter($storageRoot . DIRECTORY_SEPARATOR . 'rate-limit');
if (!$rateLimiter->allow((int)$_SESSION['user_id'], $rateLimit)) {
    aiApiRespond(429, ['success' => false, 'message' => 'Too many AI requests. Please wait a minute and try again.']);
}

$timeout = max(1, (int)(getenv('AI_TIMEOUT_SECONDS') ?: 15));
$cooldown = max(1, (int)(getenv('AI_CIRCUIT_COOLDOWN_SECONDS') ?: 60));
$cacheTtl = max(30, (int)(getenv('AI_CACHE_TTL_SECONDS') ?: 300));
$circuit = new AiCircuitBreaker($storageRoot . DIRECTORY_SEPARATOR . 'circuit');
$cache = new AiResponseCache($storageRoot . DIRECTORY_SEPARATOR . 'cache', $cacheTtl);

$geminiKey = getenv('AI_GEMINI_API_KEY') ?: (getenv('GEMINI_API_KEY') ?: '');
$geminiModel = getenv('AI_GEMINI_MODEL') ?: (getenv('GEMINI_MODEL') ?: 'gemini-3.5-flash-lite');
$openAiKey = getenv('AI_OPENAI_API_KEY') ?: '';
$openAiModel = getenv('AI_OPENAI_MODEL') ?: '';
$huggingFaceKey = getenv('AI_HUGGINGFACE_API_KEY') ?: (getenv('HF_TOKEN') ?: (getenv('HUGGINGFACE_API_TOKEN') ?: ''));
$huggingFaceModel = getenv('AI_HUGGINGFACE_MODEL') ?: '';

$enabled = static function (string $name): bool {
    $value = getenv('AI_' . strtoupper($name) . '_ENABLED');
    if ($value === false) {
        return $name === 'gemini';
    }
    return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'on'], true);
};

$allProviders = [
    'gemini' => new GeminiProvider(
        $geminiKey,
        $geminiModel,
        getenv('AI_GEMINI_URL') ?: 'https://generativelanguage.googleapis.com',
        $timeout,
        $enabled('gemini')
    ),
    'openai' => new OpenAiProvider(
        $openAiKey,
        $openAiModel,
        getenv('AI_OPENAI_URL') ?: 'https://api.openai.com',
        $timeout,
        $enabled('openai')
    ),
    'huggingface' => new HuggingFaceProvider(
        $huggingFaceKey,
        $huggingFaceModel,
        getenv('AI_HUGGINGFACE_URL') ?: 'https://api-inference.huggingface.co',
        $timeout,
        $enabled('huggingface')
    ),
];

$providers = [];
$priority = getenv('AI_PROVIDER_PRIORITY') ?: 'gemini,openai,huggingface';
foreach (array_filter(array_map('trim', explode(',', $priority))) as $providerName) {
    if (isset($allProviders[$providerName]) && $enabled($providerName)) {
        $providers[] = $allProviders[$providerName];
    }
}

$router = new AiRouter($providers, $circuit, $cache, $cooldown);
try {
    $result = $router->generate($prompt, $outputType);
    aiApiRespond(200, [
        'success' => true,
        'text' => $result['text'],
        'provider' => $result['provider'],
        'latency_ms' => $result['latency_ms'],
        'cached' => $result['cached'],
    ]);
} catch (RuntimeException $error) {
    if ($error->getMessage() === 'provider request rejected') {
        aiApiRespond(502, ['success' => false, 'message' => 'The AI provider could not process this request.']);
    }
    aiApiRespond(503, ['success' => false, 'message' => 'AI study tools are temporarily unavailable. Please try again shortly.']);
}
