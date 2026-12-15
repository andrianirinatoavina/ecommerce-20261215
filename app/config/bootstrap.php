<?php

declare(strict_types=1);

$projectRoot = dirname(__DIR__, 2);
require $projectRoot . '/vendor/autoload.php';

use Tracy\Debugger;
use flight\debug\tracy\TracyExtensionLoader;

$debugSetting = getenv('APP_DEBUG');
if ($debugSetting === false) {
    $debugSetting = true;
    $environmentFile = $projectRoot . '/.env';
    if (is_file($environmentFile)) {
        $environmentLines = file($environmentFile, FILE_IGNORE_NEW_LINES);
        if ($environmentLines === false) {
            throw new RuntimeException('Unable to read the .env file.');
        }

        foreach ($environmentLines as $line) {
            if (preg_match('/^\s*(?:export\s+)?APP_DEBUG\s*=\s*(.*?)\s*$/', $line, $matches)) {
                $debugSetting = trim($matches[1]);
                if (strlen($debugSetting) >= 2 && in_array($debugSetting[0], ['"', "'"], true)) {
                    $debugSetting = substr($debugSetting, 1, -1);
                } else {
                    $debugSetting = preg_replace('/\s+#.*$/', '', $debugSetting);
                }
                break;
            }
        }
    }
}

$debugEnabled = filter_var($debugSetting, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
if ($debugEnabled === null) {
    throw new InvalidArgumentException('APP_DEBUG must be a boolean value.');
}

$debugMode = PHP_SAPI === 'cli-server' && $debugEnabled && class_exists(Debugger::class);
if ($debugMode) {
    Debugger::enable(Debugger::Development);
}

$app = Flight::app();
$app->set('flight.views.path', dirname(__DIR__) . '/views');
$app->set('flight.views.extension', '.php');
$app->set('flight.views.restrict_to_path', true);
$app->set('flight.allow_method_override', false);
$app->set('flight.log_errors', true);
$app->set('flight.handle_errors', !$debugMode);
$app->set('flight.content_length', !$debugMode);
$app->set('app.debug', $debugMode);
$app->set('csp_nonce', bin2hex(random_bytes(16)));

if ($debugMode && Debugger::$showBar) {
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    new TracyExtensionLoader($app);
}

$router = $app->router();
require __DIR__ . '/routes.php';

$app->start();
