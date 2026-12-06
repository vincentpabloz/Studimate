<?php
$envFile = dirname(__DIR__) . '/.env';
$environment = is_file($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_RAW) : [];

foreach ([
	'GEMINI_API_KEY', 'GEMINI_MODEL', 'HF_TOKEN', 'HUGGINGFACE_API_TOKEN',
	'APP_URL', 'SMTP_HOST', 'SMTP_PORT', 'SMTP_SECURE', 'SMTP_USER', 'SMTP_PASS', 'SMTP_FROM', 'SMTP_FROM_NAME',
	'STUDIMATE_EMBEDDING_URL', 'STUDIMATE_EMBEDDING_MODEL',
	'CONTENT_REUSE_SAME_THRESHOLD', 'CONTENT_REUSE_SIMILAR_THRESHOLD',
] as $name) {
	if (isset($environment[$name]) && getenv($name) === false) {
		$_ENV[$name] = trim((string)$environment[$name]);
	}
}
