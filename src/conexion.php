
<?php

$database_url = getenv('DATABASE_URL');

$url = parse_url($database_url);

$host = $url['host'];
$port = $url['port'] ?? 5432;
$db = ltrim($url['path'], '/');
$user = urldecode($url['user']);
$pass = urldecode($url['pass']);

try {
    $conn = new PDO(
        "pgsql:host=$host;port=$port;dbname=$db;sslmode=require",
        $user,
        $pass
    );

    $conn->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

?>
