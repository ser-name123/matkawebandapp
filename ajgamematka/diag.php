<?php
header('Content-Type: text/plain');
echo "PHP=" . PHP_VERSION . "\n";
echo "DB_HOST=" . (getenv('DB_HOST') ?: '(unset)') . "\n";
echo "DB_PORT=" . (getenv('DB_PORT') ?: '(unset)') . "\n";
echo "DB_USER=" . (getenv('DB_USER') ?: '(unset)') . "\n";
echo "DB_NAME=" . (getenv('DB_NAME') ?: '(unset)') . "\n";
echo "DB_SSL=" . (getenv('DB_SSL') ?: '(unset)') . "\n";
echo "EXT_MYSQLI=" . (extension_loaded('mysqli') ? 'yes' : 'no') . "\n";
echo "EXT_GD=" . (extension_loaded('gd') ? 'yes' : 'no') . "\n";
echo "EXT_OPENSSL=" . (extension_loaded('openssl') ? 'yes' : 'no') . "\n";
echo "EXT_MBSTRING=" . (extension_loaded('mbstring') ? 'yes' : 'no') . "\n";
$m = mysqli_init();
mysqli_options($m, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
$m->ssl_set(NULL, NULL, NULL, '/etc/ssl/certs', NULL);
$flags = (getenv('DB_SSL') === 'true') ? (MYSQLI_CLIENT_SSL | MYSQLI_CLIENT_SSL_DONT_VERIFY_SERVER_CERT) : 0;
try {
    $ok = @$m->real_connect(
        getenv('DB_HOST') ?: 'localhost',
        getenv('DB_USER') ?: 'root',
        getenv('DB_PASS') !== false ? getenv('DB_PASS') : '',
        getenv('DB_NAME') ?: 'u428789313_ajgames',
        (int)(getenv('DB_PORT') ?: 3306),
        NULL,
        $flags
    );
    echo "DB_CONNECT=" . ($ok ? "OK (" . $m->server_info . ")" : "FAIL: " . mysqli_connect_error()) . "\n";
} catch (Throwable $t) {
    echo "DB_EXC=" . $t->getMessage() . "\n";
}
