<?php

foreach ([
    __DIR__ . '/../classes/AI/AiProviderException.php',
    __DIR__ . '/../classes/AI/AiProviderInterface.php',
    __DIR__ . '/../classes/AI/AiCircuitBreaker.php',
    __DIR__ . '/../classes/AI/AiResponseCache.php',
    __DIR__ . '/../classes/AI/AiRouter.php',
] as $file) {
    require_once $file;
}

class AiTestProvider implements AiProviderInterface
{
    public function __construct(
        private readonly string $providerName,
        private readonly ?string $response,
        private readonly ?AiProviderException $error = null,
        private readonly bool $enabled = true
    ) {}

    public function name(): string
    {
        return $this->providerName;
    }

    public function isEnabled(): bool
    {
        return $this->enabled;
    }

    public function generate(string $prompt): array
    {
        if ($this->error !== null) {
            throw $this->error;
        }
        return ['text' => (string)$this->response, 'provider' => $this->providerName, 'latency_ms' => 1];
    }
}

function aiTestDir(string $name): string
{
    $dir = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'studimate-ai-tests-' . $name . '-' . getmypid();
    if (!is_dir($dir)) {
        mkdir($dir, 0700, true);
    }
    return $dir;
}

function aiTestRouter(array $providers, string $name = 'router'): AiRouter
{
    $root = aiTestDir($name);
    $circuit = new AiCircuitBreaker($root . DIRECTORY_SEPARATOR . 'circuit');
    $cache = new AiResponseCache($root . DIRECTORY_SEPARATOR . 'cache', 300);
    return new AiRouter($providers, $circuit, $cache, 60);
}

function aiAssert(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
}

try {
    $primary = new AiTestProvider('primary', null, new AiProviderException('timeout', null, true));
    $secondary = new AiTestProvider('secondary', '{"topic":"Test","overview":"one","sections":[],"related_background":[],"takeaways":[]}');
    $router = aiTestRouter([$primary, $secondary], 'timeout');
    $result = $router->generate('Explain the topic', null);
    aiAssert($result['provider'] === 'secondary', 'Primary timeout did not fall back');

    $limited = new AiTestProvider('primary', null, new AiProviderException('rate limit', 429, true));
    $backup = new AiTestProvider('backup', 'Useful answer');
    $router = aiTestRouter([$limited, $backup], '429');
    $result = $router->generate('Create a quiz', null);
    aiAssert($result['provider'] === 'backup', '429 did not fall back');

    $invalid = new AiTestProvider('primary', 'not valid json');
    $valid = new AiTestProvider('backup', '{"answer":"A"}');
    $router = aiTestRouter([$invalid, $valid], 'invalid-json');
    $result = $router->generate('Return JSON', 'generic');
    aiAssert($result['provider'] === 'backup', 'Invalid JSON did not fall back');

    $downA = new AiTestProvider('primary', null, new AiProviderException('network error', null, true));
    $downB = new AiTestProvider('backup', null, new AiProviderException('server error', 503, true));
    $router = aiTestRouter([$downA, $downB], 'all-down');
    $allDown = false;
    try {
        $router->generate('Anything', null);
    } catch (RuntimeException $error) {
        $allDown = $error->getMessage() === 'all providers unavailable';
    }
    aiAssert($allDown, 'All providers down did not return the fallback failure');

    $root = aiTestDir('cooldown');
    $circuit = new AiCircuitBreaker($root . DIRECTORY_SEPARATOR . 'circuit');
    $cache = new AiResponseCache($root . DIRECTORY_SEPARATOR . 'cache', 300);
    $failed = new AiTestProvider('primary', null, new AiProviderException('timeout', null, true));
    $router = new AiRouter([$failed], $circuit, $cache, 60);
    for ($attempt = 0; $attempt < 3; $attempt++) {
        try {
            $router->generate('Fail repeatedly', null);
        } catch (RuntimeException $error) {
            aiAssert($error->getMessage() === 'all providers unavailable', 'Circuit breaker failure did not reach fallback');
        }
    }
    aiAssert(!$circuit->isAvailable('primary'), 'Provider did not open the circuit after 3 failures');

    $stateFile = $root . DIRECTORY_SEPARATOR . 'circuit' . DIRECTORY_SEPARATOR . 'ai-circuit.json';
    $states = json_decode((string)file_get_contents($stateFile), true);
    $states['primary']['opened_until'] = time() - 1;
    file_put_contents($stateFile, json_encode($states));
    $recovered = new AiTestProvider('primary', 'Recovered');
    $recoveryRouter = new AiRouter([$recovered], $circuit, $cache, 60);
    $result = $recoveryRouter->generate('Try after cooldown', null);
    aiAssert($result['text'] === 'Recovered', 'Provider did not recover after cooldown');

    echo "AI router tests passed.\n";
} catch (Throwable $error) {
    fwrite(STDERR, "AI router test failed: " . $error->getMessage() . "\n");
    exit(1);
}
