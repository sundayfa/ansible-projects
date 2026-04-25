<?php
function db(): PDO {
    static $pdo = null;
    if ($pdo !== null) return $pdo;
    $host = getenv('DB_HOST') ?: 'db';
    $name = getenv('DB_NAME') ?: 'vulnlab';
    $user = getenv('DB_USER') ?: 'vulnuser';
    $pass = getenv('DB_PASS') ?: 'vulnpass';
    $pdo = new PDO(
        "mysql:host=$host;dbname=$name;charset=utf8mb4",
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => true,
        ]
    );
    return $pdo;
}

function mysqli_conn(): mysqli {
    static $m = null;
    if ($m !== null) return $m;
    $host = getenv('DB_HOST') ?: 'db';
    $name = getenv('DB_NAME') ?: 'vulnlab';
    $user = getenv('DB_USER') ?: 'vulnuser';
    $pass = getenv('DB_PASS') ?: 'vulnpass';
    $m = new mysqli($host, $user, $pass, $name);
    if ($m->connect_error) {
        die("DB connection failed: " . $m->connect_error);
    }
    return $m;
}
