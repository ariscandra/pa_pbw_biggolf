<?php
declare(strict_types=1);
if (!defined("BASE_PATH")) {
    define("BASE_PATH", dirname(__DIR__));
}
require_once BASE_PATH . "/config/url_publik.php";
spl_autoload_register(function (string $class): void {
    if (!str_ends_with($class, "Controller")) {
        return;
    }
    $berkas = BASE_PATH . "/controllers/" . $class . ".php";
    if (is_file($berkas)) {
        require $berkas;
    }
});
function big_golf_path_dari_permintaan(): string
{
    $mentah = $_SERVER["REQUEST_URI"] ?? "/";
    $path = parse_url((string) $mentah, PHP_URL_PATH);
    if (!is_string($path) || $path === "") {
        $path = "/";
    }
    $path = "/" . ltrim(str_replace("\\", "/", $path), "/");
    if ($path !== "/") {
        $path = rtrim($path, "/") ?: "/";
    }
    $r = $_GET["r"] ?? null;
    if (is_string($r) && trim($r) !== "") {
        $index_saja = $path === "/" || $path === "/index.php";
        if ($index_saja) {
            $seg = trim($r, " \t\n\r\0\x0B/");
            $seg = ltrim($seg, "/");
            if ($seg !== "") {
                $keluar = "/" . $seg;
                return rtrim($keluar, "/") ?: "/";
            }
        }
    }
    if ($path === "/index.php") {
        return "/";
    }
    return $path;
}
function big_golf_render_halaman(array $data, string $isi_halaman): void
{
    require BASE_PATH . "/views/layouts/utama.php";
}
function big_golf_request_https(): bool
{
    $https = $_SERVER["HTTPS"] ?? null;
    if (is_string($https) && strtolower($https) !== "off" && $https !== "") {
        return true;
    }
    $forwarded = $_SERVER["HTTP_X_FORWARDED_PROTO"] ?? null;
    if (is_string($forwarded) && strtolower($forwarded) === "https") {
        return true;
    }
    return false;
}
function big_golf_mulai_session_aman(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "domain" => "",
        "secure" => big_golf_request_https(),
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
}
function big_golf_redirect_ke(string $path): never
{
    header("Location: " . $path, true, 302);
    exit();
}
