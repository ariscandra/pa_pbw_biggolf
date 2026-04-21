<?php
declare(strict_types=1);
final class LokasiKontakController
{
    private static function tokenCsrfKontak(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return "";
        }
        $token = $_SESSION["lokasi_kontak_csrf"] ?? null;
        if (is_string($token) && $token !== "") {
            return $token;
        }
        $baru = bin2hex(random_bytes(16));
        $_SESSION["lokasi_kontak_csrf"] = $baru;
        return $baru;
    }
    private static function ambilErrorForm(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return [];
        }
        $error = $_SESSION["lokasi_kontak_error"] ?? [];
        unset($_SESSION["lokasi_kontak_error"]);
        if (!is_array($error)) {
            return [];
        }
        $keluar = [];
        foreach ($error as $kunci => $pesan) {
            if (!is_string($kunci) || !is_string($pesan)) {
                continue;
            }
            $keluar[$kunci] = $pesan;
        }
        return $keluar;
    }
    private static function ambilInputLama(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return [];
        }
        $lama = $_SESSION["lokasi_kontak_input_lama"] ?? [];
        unset($_SESSION["lokasi_kontak_input_lama"]);
        if (!is_array($lama)) {
            return [];
        }
        $keluar = [];
        foreach ($lama as $kunci => $nilai) {
            if (!is_string($kunci) || !is_string($nilai)) {
                continue;
            }
            $keluar[$kunci] = $nilai;
        }
        return $keluar;
    }
    public function tampil(): void
    {
        big_golf_mulai_session_aman();
        $data = [
            "judul_jendela" => "Lokasi & Kontak | Big Golf",
            "route_aktif" => "lokasi",
            "lokasi_kontak_error" => self::ambilErrorForm(),
            "lokasi_kontak_input_lama" => self::ambilInputLama(),
            "lokasi_kontak_csrf" => self::tokenCsrfKontak(),
        ];
        big_golf_render_halaman(
            $data,
            BASE_PATH . "/views/lokasi_kontak/index.php",
        );
    }
    private static function bersihkanInput($nilai): string
    {
        if (!is_string($nilai)) {
            return "";
        }
        return trim(preg_replace("/\s+/u", " ", $nilai) ?? "");
    }
    private static function urlWaDenganPesan(
        string $nama,
        string $kontak,
        string $pesan,
        string $preferensi = "",
    ): string {
        $waDasar = defined("BIG_GOLF_URL_WA")
            ? (string) BIG_GOLF_URL_WA
            : "https://wa.me/6282122000928";
        $baris = [
            "Halo Admin Big Golf Driving Range,",
            "",
            "Saya ingin menghubungi Big Golf melalui form website.",
            "",
            "*Data Pengunjung*",
            "- Nama: " . $nama,
            "- Kontak: " . $kontak,
        ];
        if ($preferensi !== "") {
            $baris[] = "- Preferensi Kunjungan: " . $preferensi;
        }
        $baris[] = "";
        $baris[] = "*Pesan*";
        $baris[] = $pesan;
        $baris[] = "";
        $baris[] =
            "Catatan: saya memahami kunjungan bersifat walk-in dan menghubungi WhatsApp ini untuk pertanyaan lebih lanjut.";
        $pesanGabung = implode("\n", $baris);
        $separator = str_contains($waDasar, "?") ? "&" : "?";
        return $waDasar . $separator . "text=" . rawurlencode($pesanGabung);
    }
    public function prosesKirimForm(): void
    {
        big_golf_mulai_session_aman();
        if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
            header("Location: /lokasi-kontak#blok-kontak");
            exit();
        }
        $tokenSesi = $_SESSION["lokasi_kontak_csrf"] ?? "";
        $tokenKirim = $_POST["_csrf"] ?? "";
        if (
            !is_string($tokenSesi) ||
            !is_string($tokenKirim) ||
            $tokenSesi === "" ||
            !hash_equals($tokenSesi, $tokenKirim)
        ) {
            $_SESSION["flash_pesan"] =
                "Permintaan form tidak valid. Silakan muat ulang halaman lalu coba lagi.";
            $_SESSION["flash_jenis"] = "error";
            header("Location: /lokasi-kontak#blok-kontak");
            exit();
        }
        $nama = self::bersihkanInput($_POST["nama"] ?? null);
        $kontak = self::bersihkanInput($_POST["kontak"] ?? null);
        $preferensi = self::bersihkanInput(
            $_POST["preferensi_kunjungan"] ?? null,
        );
        $pesan = self::bersihkanInput($_POST["pesan"] ?? null);
        $error = [];
        if ($nama === "") {
            $error["nama"] = "Nama wajib diisi.";
        }
        if ($kontak === "") {
            $error["kontak"] = "Email atau telepon wajib diisi.";
        }
        if ($pesan === "") {
            $error["pesan"] = "Pesan wajib diisi.";
        }
        if ($error !== []) {
            $_SESSION["lokasi_kontak_error"] = $error;
            $_SESSION["lokasi_kontak_input_lama"] = [
                "nama" => $nama,
                "kontak" => $kontak,
                "preferensi_kunjungan" => $preferensi,
                "pesan" => $pesan,
            ];
            $_SESSION["flash_pesan"] =
                "Form belum dapat dikirim. Mohon lengkapi field wajib.";
            $_SESSION["flash_jenis"] = "error";
            header("Location: /lokasi-kontak#blok-kontak");
            exit();
        }
        $urlTujuan = self::urlWaDenganPesan(
            $nama,
            $kontak,
            $pesan,
            $preferensi,
        );
        header("Location: " . $urlTujuan);
        exit();
    }
}
