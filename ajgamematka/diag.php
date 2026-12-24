<?php
ini_set('display_errors', 1);
error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
set_exception_handler(function ($e) {
    header('Content-Type: text/plain', true, 200);
    echo "UNCAUGHT_EXCEPTION: " . get_class($e) . ": " . $e->getMessage() . "\n" . $e->getFile() . ":" . $e->getLine() . "\n" . $e->getTraceAsString();
    exit;
});
register_shutdown_function(function () {
    $e = error_get_last();
    if ($e && in_array($e['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR, E_USER_ERROR], true)) {
        header('Content-Type: text/plain', true, 200);
        echo "SHUTDOWN_FATAL: {$e['message']} in {$e['file']}:{$e['line']}\n";
    }
});
$_SERVER['CI_ENV'] = 'testing';
require __DIR__ . '/index.php';
