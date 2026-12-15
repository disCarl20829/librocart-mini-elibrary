<?php
// Local configuration is stored outside version control.
$local = dirname(__DIR__, 2) . '/.env';
$config = is_readable($local) ? parse_ini_file($local, false, INI_SCANNER_RAW) : [];
$config = is_array($config) ? $config : [];
$setting = static function ($key, $default) use ($config) {
    $value = getenv($key);
    return $value !== false ? $value : ($config[$key] ?? $default);
};
$host = $setting('DB_HOST', '127.0.0.1');
$dbuser = $setting('DB_USER', 'root');
$dbpass = $setting('DB_PASSWORD', '');
$db = $setting('DB_NAME', 'elibrary');
$const = new mysqli($host, $dbuser, $dbpass, $db, (int) $setting('DB_PORT', '3306'));
if ($const->connect_error) {
    die('Database connection failed.');
}
