<?php
declare(strict_types=1);
final class GaleriController
{
    private static function daftarGaleriResmi(): array
    {
        $sumberAset = BASE_PATH . "/assets/foto";
        $sumberPublik = BASE_PATH . "/public/assets/img/foto";
        $olehBasename = [];
        foreach ([$sumberAset, $sumberPublik] as $dir) {
            if (!is_dir($dir)) {
                continue;
            }
            $hasil = glob(
                $dir . DIRECTORY_SEPARATOR . "galeri-*.png",
                GLOB_NOSORT,
            );
            if ($hasil === false) {
                continue;
            }
            foreach ($hasil as $path) {
                if (!is_string($path) || !is_file($path)) {
                    continue;
                }
                $base = basename($path);
                if (!preg_match('/^galeri-(1[0-2]|[1-9])\.png$/i', $base)) {
                    continue;
                }
                if (!isset($olehBasename[$base])) {
                    $olehBasename[$base] = $base;
                }
            }
        }
        $nama = array_values($olehBasename);
        sort($nama, SORT_NATURAL | SORT_FLAG_CASE);
        return $nama;
    }
    private static function susunKolaseGaleri(array $namaGaleri): array
    {
        if ($namaGaleri === []) {
            return [];
        }
        $pilihan = array_slice($namaGaleri, 0, min(12, count($namaGaleri)));
        $keluar = [];
        foreach ($pilihan as $nama) {
            $keluar[] = [
                "url" => "/galeri-aset.php?f=" . rawurlencode($nama),
                "alt" => "Galeri Big Golf Driving Range - " . $nama,
            ];
        }
        return $keluar;
    }
    public function tampil(): void
    {
        $namaGaleri = self::daftarGaleriResmi();
        $data = [
            "judul_jendela" => "Galeri | Big Golf",
            "route_aktif" => "galeri",
            "galeri_kolase" => self::susunKolaseGaleri($namaGaleri),
        ];
        big_golf_render_halaman($data, BASE_PATH . "/views/galeri/index.php");
    }
}
