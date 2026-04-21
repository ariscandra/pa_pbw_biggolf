<?php
declare(strict_types=1);
require dirname(__DIR__) . "/config/bootstrap.php";
$nama = $_GET["f"] ?? "";
if (!is_string($nama) || $nama === "") {
    http_response_code(400);
    exit();
}
$nama = basename(str_replace("\\", "/", $nama));
if (!preg_match('/^galeri-(1[0-2]|[1-9])\.png$/i', $nama)) {
    http_response_code(404);
    exit();
}
$aset = BASE_PATH . "/assets/foto/" . $nama;
$publik = BASE_PATH . "/public/assets/img/foto/" . $nama;
$path = null;
if (is_file($aset)) {
    $path = $aset;
} elseif (is_file($publik)) {
    $path = $publik;
}
if ($path === null) {
    http_response_code(404);
    exit();
}
$real = realpath($path);
if ($real === false) {
    http_response_code(404);
    exit();
}
$okAset = realpath(BASE_PATH . "/assets/foto");
$okPublik = realpath(BASE_PATH . "/public/assets/img/foto");
$norm = static function (string $p): string {
    return strtolower(str_replace("\\", "/", $p));
};
$rn = $norm($real);
$diizinkan = false;
if ($okAset !== false) {
    $dn = rtrim($norm($okAset), "/");
    if (str_starts_with($rn, $dn . "/")) {
        $diizinkan = true;
    }
}
if ($okPublik !== false) {
    $dn = rtrim($norm($okPublik), "/");
    if (str_starts_with($rn, $dn . "/")) {
        $diizinkan = true;
    }
}
if (!$diizinkan) {
    http_response_code(404);
    exit();
}
header("Content-Type: image/png");
header("Cache-Control: public, max-age=86400");
readfile($path);
