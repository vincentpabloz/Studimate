# StudiMate AI fallback

## Folder structure

```text
api/ai/
  generate.php
  health.php
classes/AI/
  AiProviderInterface.php
  AiProviderException.php
  AiHttp.php
  GeminiProvider.php
  OpenAiProvider.php
  HuggingFaceProvider.php
  AiCircuitBreaker.php
  AiResponseCache.php
  AiRateLimiter.php
  AiRouter.php
tests/
  ai_router_test.php
```

The AI service is backend-only. The browser must call:

- `POST /api/ai/generate`
- `GET /api/ai/health` (signed-in administrator)

## Request

```json
{
  "csrf_token": "session csrf token",
  "prompt": "Create five review questions...",
  "output_type": "quiz"
}
```

`output_type` can be `quiz`, `flashcard`, `explanation`, or omitted for plain text. Provider credentials and names are never returned or accepted from the browser.

The generation endpoint is protected by session authentication and CSRF. Health is additionally restricted to administrators.

## Configuration

Copy `.env.example` to `.env` and configure the provider variables. Provider priority is read from `AI_PROVIDER_PRIORITY`. Set `AI_*_ENABLED=false` to disable a provider.

Responses are cached in the system temporary directory for `AI_CACHE_TTL_SECONDS`. Per-user rate limiting uses `AI_RATE_LIMIT_PER_USER_PER_MINUTE`.

## Add a provider

1. Create `classes/AI/YourProvider.php` implementing `AiProviderInterface`.
2. Implement `name()`, `isEnabled()`, and `generate($prompt)`, returning `text`, `provider`, and `latency_ms`.
3. Throw `AiProviderException` with the appropriate reason, HTTP status, and retry flag.
4. Add its configuration variables to `.env.example` and `config/env.php`.
5. Construct and register it in `api/ai/generate.php` and `api/ai/health.php`.
6. Add its name to `AI_PROVIDER_PRIORITY` in the desired order.
7. Add unit coverage for its timeout/error behavior.
