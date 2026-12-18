<?php
require_once dirname(__DIR__, 2) . '/includes/session_bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function aiHealthRespond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if (empty($_SESSION['user_id'])) {
    aiHealthRespond(401, ['success' => false, 'message' => 'Sign in to view AI health.']);
}

require '../../config/db.php';
require '../../config/env.php';
$account = $pdo->prepare('SELECT role,is_active FROM users WHERE id=?');
$account->execute([(int)$_SESSION['user_id']]);
$row = $account->fetch();
if (!$row || !(int)$row['is_active']) {
    aiHealthRespond(401, ['success' => false, 'message' => 'Sign in to view AI health.']);
}
if ($row['role'] !== 'admin') {
    aiHealthRespond(403, ['success' => false, 'message' => 'Administrator access is required.']);
}

foreach ([
    '../../classes/AI/AiProviderException.php',
    '../../classes/AI/AiProviderInterface.php',
    '../../classes/AI/AiHttp.php',
    '../../classes/AI/GeminiProvider.php',
    '../../classes/AI/OpenAiProvider.php',
    '../../classes/AI/HuggingFaceProvider.php',
    '../../classes/AI/AiCircuitBreaker.php',
    '../../classes/AI/AiResponseCache.php',
    '../../classes/AI/AiRouter.php',
] as $file) {
    require_once $file;
}

$timeout = max(1, (int)(getenv('AI_TIMEOUT_SECONDS') ?: 15));
$storageRoot = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'studimate-ai';
$circuit = new AiCircuitBreaker($storageRoot . DIRECTORY_SEPARATOR . 'circuit');
$cache = new AiResponseCache($storageRoot . DIRECTORY_SEPARATOR . 'cache', 300);
$enabled = static function (string $name): bool {
    $value = getenv('AI_' . strtoupper($name) . '_ENABLED');
    if ($value === false) return $name === 'gemini';
    return in_array(strtolower(trim($value)), ['1', 'true', 'yes', 'on'], true);
};
$geminiKey = getenv('AI_GEMINI_API_KEY') ?: (getenv('GEMINI_API_KEY') ?: '');
$geminiModel = getenv('AI_GEMINI_MODEL') ?: (getenv('GEMINI_MODEL') ?: 'gemini-3.5-flash-lite');
$providers = [
    'gemini' => new GeminiProvider($geminiKey, $geminiModel, getenv('AI_GEMINI_URL') ?: 'https://generativelanguage.googleapis.com', $timeout, $enabled('gemini')),
    'openai' => new OpenAiProvider(getenv('AI_OPENAI_API_KEY') ?: '', getenv('AI_OPENAI_MODEL') ?: '', getenv('AI_OPENAI_URL') ?: 'https://api.openai.com', $timeout, $enabled('openai')),
    'huggingface' => new HuggingFaceProvider(getenv('AI_HUGGINGFACE_API_KEY') ?: (getenv('HF_TOKEN') ?: (getenv('HUGGINGFACE_API_TOKEN') ?: '')), getenv('AI_HUGGINGFACE_MODEL') ?: '', getenv('AI_HUGGINGFACE_URL') ?: 'https://api-inference.huggingface.co', $timeout, $enabled('huggingface')),
];
$priority = getenv('AI_PROVIDER_PRIORITY') ?: 'gemini,openai,huggingface';
$ordered = [];
foreach (array_filter(array_map('trim', explode(',', $priority))) as $name) {
    if (isset($providers[$name])) {
        $ordered[] = $providers[$name];
        unset($providers[$name]);
    }
}
$ordered = array_merge($ordered, array_values($providers));
$router = new AiRouter($ordered, $circuit, $cache, 60);
aiHealthRespond(200, ['success' => true, 'providers' => $router->health([])]);
