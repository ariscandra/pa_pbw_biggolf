<?php
declare(strict_types=1);
require_once BASE_PATH . "/lib/InputValidator.php";
final class LokasiKontakController
{
    private const PANJANG_MAKS_NAMA = 120;
    private const PANJANG_MIN_NAMA = 2;
    private const PANJANG_MAKS_KONTAK = 120;
    private const PANJANG_MIN_KONTAK = 8;
    private const PANJANG_MAKS_PESAN = 1000;
    private const PANJANG_MIN_PESAN = 10;
    private const OPSI_PREFERENSI = ["", "Pagi", "Siang", "Sore", "Malam"];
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
            !InputValidator::isHexToken($tokenSesi) ||
            !InputValidator::isHexToken($tokenKirim) ||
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
        } elseif (
            InputValidator::length($nama) < self::PANJANG_MIN_NAMA
        ) {
            $error["nama"] = "Nama minimal 2 karakter.";
        } elseif (
            InputValidator::length($nama) > self::PANJANG_MAKS_NAMA
        ) {
            $error["nama"] = "Nama maksimal 120 karakter.";
        } elseif (InputValidator::containsEmoji($nama)) {
            $error["nama"] = "Nama tidak boleh mengandung emoji.";
        } elseif (preg_match('/[<>]/', $nama) === 1) {
            $error["nama"] = "Nama mengandung karakter yang tidak diizinkan.";
        }
        if ($kontak === "") {
            $error["kontak"] = "Email atau telepon wajib diisi.";
        } elseif (
            InputValidator::length($kontak) < self::PANJANG_MIN_KONTAK
        ) {
            $error["kontak"] = "Kontak minimal 8 karakter.";
        } elseif (
            InputValidator::length($kontak) > self::PANJANG_MAKS_KONTAK
        ) {
            $error["kontak"] = "Kontak maksimal 120 karakter.";
        } elseif (InputValidator::containsEmoji($kontak)) {
            $error["kontak"] = "Kontak tidak boleh mengandung emoji.";
        } elseif (preg_match('/[<>]/', $kontak) === 1) {
            $error["kontak"] = "Kontak mengandung karakter yang tidak diizinkan.";
        } elseif (!InputValidator::isEmailOrPhone($kontak)) {
            $error["kontak"] = "Kontak harus berupa email atau nomor telepon yang valid.";
        }
        if (
            !in_array($preferensi, self::OPSI_PREFERENSI, true)
        ) {
            $error["preferensi_kunjungan"] = "Preferensi kunjungan tidak valid.";
        }
        if ($pesan === "") {
            $error["pesan"] = "Pesan wajib diisi.";
        } elseif (
            InputValidator::length($pesan) < self::PANJANG_MIN_PESAN
        ) {
            $error["pesan"] = "Pesan minimal 10 karakter.";
        } elseif (
            InputValidator::length($pesan) > self::PANJANG_MAKS_PESAN
        ) {
            $error["pesan"] = "Pesan maksimal 1000 karakter.";
        } elseif (preg_match('/[<>]/', $pesan) === 1) {
            $error["pesan"] = "Pesan mengandung karakter yang tidak diizinkan.";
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
