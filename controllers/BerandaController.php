<?php
declare(strict_types=1);
require_once BASE_PATH . "/models/UlasanModel.php";
final class BerandaController
{
    private static function tokenCsrfUlasan(): string
    {
        big_golf_mulai_session_aman();
        $token = $_SESSION["ulasan_kirim_csrf"] ?? null;
        if (is_string($token) && $token !== "") {
            return $token;
        }
        $tokenBaru = bin2hex(random_bytes(16));
        $_SESSION["ulasan_kirim_csrf"] = $tokenBaru;
        return $tokenBaru;
    }
    private static function namaGaleriResmi(string $basename): bool
    {
        return (bool) preg_match('/^galeri-(1[0-2]|[1-9])\.png$/i', $basename);
    }
    private static function stripGaleriBeranda(): array
    {
        $sumberAset = BASE_PATH . "/assets/foto";
        $sumberPublik = BASE_PATH . "/public/assets/img/foto";
        $olehBasename = [];
        foreach ([$sumberAset, $sumberPublik] as $dir) {
            if (!is_dir($dir)) {
                continue;
            }
            $pola = $dir . DIRECTORY_SEPARATOR . "galeri-*.png";
            $ditemukan = glob($pola, GLOB_NOSORT);
            if ($ditemukan === false) {
                continue;
            }
            foreach ($ditemukan as $path) {
                if (!is_string($path) || !is_file($path)) {
                    continue;
                }
                $base = basename($path);
                if (!self::namaGaleriResmi($base)) {
                    continue;
                }
                if (!isset($olehBasename[$base])) {
                    $olehBasename[$base] = $path;
                }
            }
        }
        $files = array_values($olehBasename);
        if ($files === []) {
            return [];
        }
        shuffle($files);
        $n = count($files);
        if ($n <= 3) {
            $ambil = $n;
        } else {
            $ambil = random_int(3, min(4, $n));
        }
        $pilihan = array_slice($files, 0, $ambil);
        $keluar = [];
        foreach ($pilihan as $path) {
            $nama = basename($path);
            $keluar[] = [
                "url" => "/galeri-aset.php?f=" . rawurlencode($nama),
                "alt" => "Cuplikan galeri Big Golf Driving Range",
            ];
        }
        return $keluar;
    }
    private static function normalisasiCuplikanUlasan(
        array $baris,
        int $batas,
    ): array {
        $hasil = [];
        foreach ($baris as $row) {
            if (!is_array($row)) {
                continue;
            }
            $rating = (int) ($row["rating_total"] ?? 0);
            if ($rating < 4 || $rating > 5) {
                continue;
            }
            $teks = trim((string) ($row["isi_ulasan"] ?? ""));
            if ($teks === "") {
                continue;
            }
            $nama = trim((string) ($row["nama_pengulas"] ?? "Pengunjung"));
            if ($nama === "") {
                $nama = "Pengunjung";
            }
            $hasil[] = [
                "id" => (int) ($row["id"] ?? 0),
                "nama" => $nama,
                "rating" => $rating,
                "tanggal" => self::formatBulanTahunIndonesia(
                    (string) ($row["dibuat_pada"] ?? ""),
                ),
                "terverifikasi" => ((int) ($row["terverifikasi"] ?? 0)) === 1,
                "teks" => $teks,
            ];
            if (count($hasil) >= $batas) {
                break;
            }
        }
        return $hasil;
    }
    private static function formatBulanTahunIndonesia(string $nilai): string
    {
        $nilaiBersih = trim($nilai);
        if ($nilaiBersih === "") {
            return "Baru saja";
        }
        try {
            $dt = new DateTimeImmutable($nilaiBersih);
        } catch (Throwable) {
            return "Baru saja";
        }
        $bulan = [
            1 => "Januari",
            2 => "Februari",
            3 => "Maret",
            4 => "April",
            5 => "Mei",
            6 => "Juni",
            7 => "Juli",
            8 => "Agustus",
            9 => "September",
            10 => "Oktober",
            11 => "November",
            12 => "Desember",
        ];
        $idx = (int) $dt->format("n");
        return ($bulan[$idx] ?? "Baru") . " " . $dt->format("Y");
    }

    private static function ambilErrorFormUlasanDariSesi(): array
    {
        $error = $_SESSION["ulasan_form_error"] ?? [];
        unset($_SESSION["ulasan_form_error"]);
        if (!is_array($error)) {
            return [];
        }
        $hasil = [];
        foreach ($error as $kunci => $pesan) {
            if (!is_string($kunci) || !is_string($pesan)) {
                continue;
            }
            $hasil[$kunci] = $pesan;
        }
        return $hasil;
    }

    private static function ambilInputLamaUlasanDariSesi(): array
    {
        $input = $_SESSION["ulasan_form_input_lama"] ?? [];
        unset($_SESSION["ulasan_form_input_lama"]);
        if (!is_array($input)) {
            return [];
        }
        $hasil = [];
        $allowed = [
            "nama_pengulas",
            "isi_ulasan",
            "rating_kebersihan",
            "rating_kenyamanan_bay",
            "rating_kualitas_caddy",
            "rating_harga",
        ];
        foreach ($allowed as $kunci) {
            $nilai = $input[$kunci] ?? null;
            if (is_string($nilai)) {
                $hasil[$kunci] = $nilai;
                continue;
            }
            if (is_int($nilai) && $nilai >= 1 && $nilai <= 5) {
                $hasil[$kunci] = (string) $nilai;
            }
        }
        return $hasil;
    }
    public function tampil(): void
    {
        $cuplikanUlasan = [];
        try {
            $model = new UlasanModel();
            $barisDisetujui = $model->ambil_disetujui(12);
            $cuplikanUlasan = self::normalisasiCuplikanUlasan(
                $barisDisetujui,
                3,
            );
        } catch (Throwable $error) {
            error_log(
                "[BerandaController::tampil] gagal memuat cuplikan ulasan: " .
                    $error->getMessage(),
            );
        }
        $data = [
            "judul_jendela" => "Beranda | Big Golf",
            "route_aktif" => "beranda",
            "strip_galeri" => self::stripGaleriBeranda(),
            "beranda_ulasan_csrf" => self::tokenCsrfUlasan(),
            "beranda_ulasan_items" => $cuplikanUlasan,
            "ulasan_form_error" => self::ambilErrorFormUlasanDariSesi(),
            "ulasan_form_input_lama" => self::ambilInputLamaUlasanDariSesi(),
        ];
        big_golf_render_halaman($data, BASE_PATH . "/views/beranda/index.php");
    }
}
