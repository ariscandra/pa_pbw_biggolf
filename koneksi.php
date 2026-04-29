<?php
declare(strict_types=1);
if (!function_exists("big_golf_env")) {
    function big_golf_env(string $kunci, ?string $default = null): ?string
    {
        $nilai = getenv($kunci);
        if (is_string($nilai) && $nilai !== "") {
            return $nilai;
        }
        $nilaiEnv = $_ENV[$kunci] ?? null;
        if (is_string($nilaiEnv) && $nilaiEnv !== "") {
            return $nilaiEnv;
        }
        $nilaiServer = $_SERVER[$kunci] ?? null;
        if (is_string($nilaiServer) && $nilaiServer !== "") {
            return $nilaiServer;
        }
        return $default;
    }
}
if (!defined("BIG_GOLF_DB_HOST")) {
    define(
        "BIG_GOLF_DB_HOST",
        big_golf_env("BIG_GOLF_DB_HOST", "127.0.0.1"),
    );
}
if (!defined("BIG_GOLF_DB_NAME")) {
    define(
        "BIG_GOLF_DB_NAME",
        big_golf_env("BIG_GOLF_DB_NAME", "big_golf"),
    );
}
if (!defined("BIG_GOLF_DB_USER")) {
    define(
        "BIG_GOLF_DB_USER",
        big_golf_env("BIG_GOLF_DB_USER", "root"),
    );
}
if (!defined("BIG_GOLF_DB_PASS")) {
    define(
        "BIG_GOLF_DB_PASS",
        big_golf_env("BIG_GOLF_DB_PASS", ""),
    );
}
function big_golf_pdo(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $opsiPdo = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $kandidatHost = [BIG_GOLF_DB_HOST];
    $localhostAlias = ["127.0.0.1", "localhost"];
    if (!in_array(BIG_GOLF_DB_HOST, $localhostAlias, true)) {
        $kandidatHost[] = "127.0.0.1";
        $kandidatHost[] = "localhost";
    }
    $kandidatHost = array_values(array_unique($kandidatHost));
    $errorTerakhir = null;
    foreach ($kandidatHost as $host) {
        $dsn = sprintf(
            "mysql:host=%s;dbname=%s;charset=utf8mb4",
            $host,
            BIG_GOLF_DB_NAME,
        );
        try {
            $pdo = new PDO($dsn, BIG_GOLF_DB_USER, BIG_GOLF_DB_PASS, $opsiPdo);
            return $pdo;
        } catch (Throwable $error) {
            $errorTerakhir = $error;
        }
    }
    if ($errorTerakhir instanceof Throwable) {
        throw $errorTerakhir;
    }
    throw new RuntimeException("Koneksi database gagal dibuat.");
}
