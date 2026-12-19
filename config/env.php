<?php
$envFile = dirname(__DIR__) . '/.env';
$environment = is_file($envFile) ? parse_ini_file($envFile, false, INI_SCANNER_RAW) : [];

foreach ($environment as $name => $value) {
	if (getenv($name) === false) {
		$normalized = trim((string)$value);
		$_ENV[$name] = $normalized;
		putenv($name . '=' . $normalized);
	}
}
