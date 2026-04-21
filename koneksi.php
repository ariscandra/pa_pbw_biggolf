<?php
declare(strict_types=1);
if (!defined("BIG_GOLF_DB_HOST")) {
    define(
        "BIG_GOLF_DB_HOST",
        getenv("BIG_GOLF_DB_HOST") !== false &&
        getenv("BIG_GOLF_DB_HOST") !== ""
            ? getenv("BIG_GOLF_DB_HOST")
            : "127.0.0.1",
    );
}
if (!defined("BIG_GOLF_DB_NAME")) {
    define(
        "BIG_GOLF_DB_NAME",
        getenv("BIG_GOLF_DB_NAME") !== false &&
        getenv("BIG_GOLF_DB_NAME") !== ""
            ? getenv("BIG_GOLF_DB_NAME")
            : "big_golf",
    );
}
if (!defined("BIG_GOLF_DB_USER")) {
    define(
        "BIG_GOLF_DB_USER",
        getenv("BIG_GOLF_DB_USER") !== false &&
        getenv("BIG_GOLF_DB_USER") !== ""
            ? getenv("BIG_GOLF_DB_USER")
            : "root",
    );
}
if (!defined("BIG_GOLF_DB_PASS")) {
    define(
        "BIG_GOLF_DB_PASS",
        getenv("BIG_GOLF_DB_PASS") !== false ? getenv("BIG_GOLF_DB_PASS") : "",
    );
}
function big_golf_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = sprintf(
        "mysql:host=%s;dbname=%s;charset=utf8mb4",
        BIG_GOLF_DB_HOST,
        BIG_GOLF_DB_NAME,
    );
    $pdo = new PDO($dsn, BIG_GOLF_DB_USER, BIG_GOLF_DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}
