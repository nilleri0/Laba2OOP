<?php

declare(strict_types=1);

require_once __DIR__ . '/src/Wiki/WikiException.php';
require_once __DIR__ . '/src/Wiki/Article.php';
require_once __DIR__ . '/src/Console/ConsoleInput.php';
require_once __DIR__ . '/src/Console/ConsoleOutput.php';
require_once __DIR__ . '/src/Wiki/WikiClient.php';
require_once __DIR__ . '/src/Wiki/ResponseParser.php';
require_once __DIR__ . '/src/Browser.php';
require_once __DIR__ . '/src/WikiApp.php';

$app = new App\WikiApp();
$app->run();
