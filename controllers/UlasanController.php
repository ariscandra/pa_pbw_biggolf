<?php
declare(strict_types=1);
require_once BASE_PATH . "/models/UlasanModel.php";
require_once BASE_PATH . "/lib/InputValidator.php";
final class UlasanController
{
    private const PANJANG_MIN_NAMA = 2;
    private const PANJANG_MAKS_NAMA = 120;
    private const PANJANG_MIN_ULASAN = 20;
    private const PANJANG_MAKS_ULASAN = 1000;

    public function tampilDaftar(): void
    {
        $this->pastikan_sesi();
        $ulasan = [];
        $ringkasan = [
            "total_ulasan" => 0,
            "avg_rating_total" => 0.0,
            "avg_rating_kebersihan" => 0.0,
            "avg_rating_kenyamanan_bay" => 0.0,
            "avg_rating_kualitas_caddy" => 0.0,
            "avg_rating_harga" => 0.0,
        ];
        $distribusi_bintang = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $kesalahan_basis_data = false;
        $aktif_tag = $this->normalisasi_tag($_GET["tag"] ?? null);
        $aktif_sort = $this->normalisasi_sort($_GET["sort"] ?? null);
        $aktif_paket = $this->normalisasi_paket($_GET["paket"] ?? null);
        $halaman = $this->normalisasi_halaman($_GET["page"] ?? null);
        $pilihan_vote = $this->normalisasi_pilihan_vote(
            $_SESSION["ulasan_vote_pilihan"] ?? [],
        );
        $per_halaman = 6;
        $total = 0;
        try {
            $model = new UlasanModel();
            $hasil = $model->ambil_disetujui_berfilter([
                "tag" => $aktif_tag,
                "sort" => $aktif_sort,
                "paket" => $aktif_paket,
                "halaman" => $halaman,
                "per_halaman" => $per_halaman,
            ]);
            $ulasan = $hasil["items"];
            $total = (int) ($hasil["total"] ?? 0);
            $halaman = (int) ($hasil["halaman"] ?? $halaman);
            $per_halaman = (int) ($hasil["per_halaman"] ?? $per_halaman);
            $ringkasan = $model->ambil_ringkasan_disetujui();
            $distribusi_bintang = $model->ambil_distribusi_bintang_disetujui();
        } catch (Throwable $error) {
            $kesalahan_basis_data = true;
            error_log(
                "[UlasanController::tampilDaftar] " . $error->getMessage(),
            );
        }
        $total_halaman = max(
            1,
            (int) ceil(($total > 0 ? $total : 1) / max(1, $per_halaman)),
        );
        $halaman = min($halaman, $total_halaman);
        $filter_aktif = [
            "tag" => $aktif_tag,
            "sort" => $aktif_sort,
            "paket" => $aktif_paket,
        ];
        $token_vote = bin2hex(random_bytes(16));
        $_SESSION["ulasan_vote_csrf"] = $token_vote;
        $token_kirim = $this->token_csrf_kirim_ulasan();
        $errorForm = $this->ambil_error_form_ulasan();
        $inputLama = $this->ambil_input_lama_ulasan();
        big_golf_render_halaman(
            [
                "judul_jendela" => "Ulasan | Big Golf",
                "route_aktif" => "ulasan",
                "ulasan_items" => $ulasan,
                "ulasan_ringkasan" => $ringkasan,
                "ulasan_distribusi_bintang" => $distribusi_bintang,
                "ulasan_filter_aktif" => $filter_aktif,
                "ulasan_paginasi" => [
                    "halaman" => $halaman,
                    "per_halaman" => $per_halaman,
                    "total" => $total,
                    "total_halaman" => $total_halaman,
                ],
                "ulasan_vote_csrf" => $token_vote,
                "ulasan_kirim_csrf" => $token_kirim,
                "ulasan_form_error" => $errorForm,
                "ulasan_form_input_lama" => $inputLama,
                "ulasan_buka_modal" => $errorForm !== [] || $inputLama !== [],
                "ulasan_vote_pilihan" => $pilihan_vote,
                "ulasan_kesalahan_basis_data" => $kesalahan_basis_data,
            ],
            BASE_PATH . "/views/ulasan/halaman.php",
        );
    }
    public function kirimVote(): void
    {
        $this->pastikan_sesi();
        if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
            http_response_code(405);
            header("Location: /ulasan");
            return;
        }
        $token_sesi = $_SESSION["ulasan_vote_csrf"] ?? "";
        $token_post = $_POST["_csrf"] ?? "";
        if (
            !is_string($token_sesi) ||
            !is_string($token_post) ||
            $token_sesi === "" ||
            !InputValidator::isHexToken($token_sesi) ||
            !InputValidator::isHexToken($token_post) ||
            !hash_equals($token_sesi, $token_post)
        ) {
            $_SESSION["flash_pesan"] =
                "Permintaan vote tidak valid. Silakan muat ulang halaman.";
            $_SESSION["flash_jenis"] = "error";
            header("Location: /ulasan");
            return;
        }
        $ulasan_id =
            InputValidator::strictInt($_POST["ulasan_id"] ?? null, 1, PHP_INT_MAX) ?? 0;
        $jenis_vote = is_string($_POST["jenis_vote"] ?? null)
            ? (string) $_POST["jenis_vote"]
            : "";
        $redirect_tujuan = $this->normalisasi_redirect(
            (string) ($_POST["redirect"] ?? "/ulasan"),
        );
        if (
            $ulasan_id < 1 ||
            ($jenis_vote !== "up" && $jenis_vote !== "down")
        ) {
            $_SESSION["flash_pesan"] = "Data vote tidak lengkap.";
            $_SESSION["flash_jenis"] = "error";
            header("Location: " . $redirect_tujuan);
            return;
        }
        $pilihan_vote = $this->normalisasi_pilihan_vote(
            $_SESSION["ulasan_vote_pilihan"] ?? [],
        );
        $pilihan_lama = $pilihan_vote[(string) $ulasan_id] ?? null;
        try {
            $model = new UlasanModel();
            $hasil_vote = $model->transisi_vote(
                $ulasan_id,
                is_string($pilihan_lama) ? $pilihan_lama : null,
                $jenis_vote,
            );
            if ($hasil_vote === null) {
                $_SESSION["flash_pesan"] =
                    "Ulasan tidak ditemukan atau belum disetujui.";
                $_SESSION["flash_jenis"] = "error";
                header("Location: " . $redirect_tujuan);
                return;
            }
            if (!is_array($_SESSION["ulasan_vote_pilihan"] ?? null)) {
                $_SESSION["ulasan_vote_pilihan"] = [];
            }
            $pilihan_akhir = is_string($hasil_vote["pilihan_akhir"] ?? null)
                ? (string) $hasil_vote["pilihan_akhir"]
                : null;
            if ($pilihan_akhir === null) {
                unset($_SESSION["ulasan_vote_pilihan"][(string) $ulasan_id]);
                $_SESSION["flash_pesan"] =
                    "Vote Anda untuk ulasan ini telah dibatalkan.";
                $_SESSION["flash_jenis"] = "sukses";
            } else {
                $_SESSION["ulasan_vote_pilihan"][
                    (string) $ulasan_id
                ] = $pilihan_akhir;
                if (
                    $pilihan_lama !== null &&
                    $pilihan_lama !== $pilihan_akhir
                ) {
                    $_SESSION["flash_pesan"] =
                        "Pilihan vote berhasil diperbarui.";
                } else {
                    $_SESSION["flash_pesan"] =
                        $pilihan_akhir === "up"
                            ? "Terima kasih, vote membantu telah dicatat."
                            : "Terima kasih, masukan Anda telah dicatat.";
                }
                $_SESSION["flash_jenis"] = "sukses";
            }
        } catch (Throwable $error) {
            error_log("[UlasanController::kirimVote] " . $error->getMessage());
            $_SESSION["flash_pesan"] = "Terjadi kendala saat menyimpan vote.";
            $_SESSION["flash_jenis"] = "error";
        }
        header("Location: " . $redirect_tujuan);
    }
    public function simpanBaru(): void
    {
        $this->pastikan_sesi();
        if (($_SERVER["REQUEST_METHOD"] ?? "GET") !== "POST") {
            header("Location: /ulasan");
            return;
        }
        $tokenSesi = $_SESSION["ulasan_kirim_csrf"] ?? "";
        $tokenPost = $_POST["_csrf"] ?? "";
        $redirectTujuan = $this->normalisasi_redirect_kirim(
            (string) ($_POST["redirect"] ?? "/ulasan"),
        );
        if (
            !is_string($tokenSesi) ||
            !is_string($tokenPost) ||
            $tokenSesi === "" ||
            !InputValidator::isHexToken($tokenSesi) ||
            !InputValidator::isHexToken($tokenPost) ||
            !hash_equals($tokenSesi, $tokenPost)
        ) {
            $_SESSION["flash_pesan"] =
                "Permintaan kirim ulasan tidak valid. Silakan muat ulang halaman.";
            $_SESSION["flash_jenis"] = "error";
            header("Location: " . $redirectTujuan);
            return;
        }
        $namaPengulas = $this->normalisasi_teks_singkat(
            $_POST["nama_pengulas"] ?? null,
            self::PANJANG_MAKS_NAMA,
        );
        $isiUlasan = $this->normalisasi_teks_singkat(
            $_POST["isi_ulasan"] ?? null,
            self::PANJANG_MAKS_ULASAN,
        );
        $ratingKebersihan = $this->normalisasi_rating_post(
            $_POST["rating_kebersihan"] ?? null,
        );
        $ratingKenyamanan = $this->normalisasi_rating_post(
            $_POST["rating_kenyamanan_bay"] ?? null,
        );
        $ratingCaddy = $this->normalisasi_rating_post(
            $_POST["rating_kualitas_caddy"] ?? null,
        );
        $ratingHarga = $this->normalisasi_rating_post(
            $_POST["rating_harga"] ?? null,
        );
        $ratingTotal = $this->hitung_rating_total_dari_aspek([
            $ratingKebersihan,
            $ratingKenyamanan,
            $ratingCaddy,
            $ratingHarga,
        ]);
        $errorForm = [];
        $namaLen = InputValidator::length($namaPengulas);
        $isiLen = InputValidator::length($isiUlasan);
        if ($namaPengulas === "") {
            $errorForm["nama_pengulas"] = "Nama wajib diisi.";
        } elseif ($namaLen < self::PANJANG_MIN_NAMA) {
            $errorForm["nama_pengulas"] = "Nama minimal 2 karakter.";
        } elseif ($namaLen > self::PANJANG_MAKS_NAMA) {
            $errorForm["nama_pengulas"] = "Nama maksimal 120 karakter.";
        } elseif (InputValidator::containsEmoji($namaPengulas)) {
            $errorForm["nama_pengulas"] =
                "Nama tidak boleh mengandung emoji atau simbol dekoratif.";
        }
        if ($isiUlasan === "") {
            $errorForm["isi_ulasan"] = "Isi ulasan wajib diisi.";
        } elseif ($isiLen < self::PANJANG_MIN_ULASAN) {
            $errorForm["isi_ulasan"] = "Isi ulasan minimal 20 karakter.";
        } elseif ($isiLen > self::PANJANG_MAKS_ULASAN) {
            $errorForm["isi_ulasan"] = "Isi ulasan maksimal 1000 karakter.";
        }
        if ($ratingKebersihan === null) {
            $errorForm["rating_kebersihan"] =
                "Pilih rating kebersihan sebelum kirim ulasan.";
        }
        if ($ratingKenyamanan === null) {
            $errorForm["rating_kenyamanan_bay"] =
                "Pilih rating kenyamanan bay sebelum kirim ulasan.";
        }
        if ($ratingCaddy === null) {
            $errorForm["rating_kualitas_caddy"] =
                "Pilih rating kualitas caddy sebelum kirim ulasan.";
        }
        if ($ratingHarga === null) {
            $errorForm["rating_harga"] = "Pilih rating harga sebelum kirim ulasan.";
        }
        if ($errorForm !== []) {
            $this->simpan_state_form_ulasan(
                $errorForm,
                [
                    "nama_pengulas" => $namaPengulas,
                    "isi_ulasan" => $isiUlasan,
                    "rating_kebersihan" => $ratingKebersihan,
                    "rating_kenyamanan_bay" => $ratingKenyamanan,
                    "rating_kualitas_caddy" => $ratingCaddy,
                    "rating_harga" => $ratingHarga,
                ],
            );
            $_SESSION["flash_pesan"] =
                "Ulasan belum bisa dikirim. Periksa kembali field yang ditandai.";
            $_SESSION["flash_jenis"] = "error";
            header("Location: " . $redirectTujuan);
            return;
        }
        $tagKunjungan =
            $this->normalisasi_tag($_POST["tag_kunjungan"] ?? null) ?? "Pemula";
        $paket = $this->normalisasi_paket($_POST["paket"] ?? null) ?? "Reguler";
        $tanggalKunjungan =
            is_string($_POST["tanggal_kunjungan"] ?? null) &&
            trim((string) $_POST["tanggal_kunjungan"]) !== ""
                ? (string) $_POST["tanggal_kunjungan"]
                : date("Y-m-d");
        try {
            $model = new UlasanModel();
            $model->tambah_menunggu([
                "nama_pengulas" => $namaPengulas,
                "rating_total" => $ratingTotal,
                "rating_kebersihan" => $ratingKebersihan,
                "rating_kenyamanan_bay" => $ratingKenyamanan,
                "rating_kualitas_caddy" => $ratingCaddy,
                "rating_harga" => $ratingHarga,
                "tag_kunjungan" => $tagKunjungan,
                "paket" => $paket,
                "isi_ulasan" => $isiUlasan,
                "terverifikasi" => 0,
                "tanggal_kunjungan" => $tanggalKunjungan,
            ]);
            $_SESSION["flash_pesan"] =
                "Terima kasih. Ulasan Anda tersimpan dan menunggu moderasi admin.";
            $_SESSION["flash_jenis"] = "sukses";
            $this->hapus_state_form_ulasan();
            header("Location: " . $redirectTujuan);
        } catch (Throwable $error) {
            error_log("[UlasanController::simpanBaru] " . $error->getMessage());
            $_SESSION["flash_pesan"] =
                "Ulasan belum dapat dikirim. Periksa kembali data Anda.";
            $_SESSION["flash_jenis"] = "error";
            $this->simpan_state_form_ulasan(
                ["form_umum" => "Terjadi kendala saat menyimpan ulasan."],
                [
                    "nama_pengulas" => $namaPengulas,
                    "isi_ulasan" => $isiUlasan,
                    "rating_kebersihan" => $ratingKebersihan,
                    "rating_kenyamanan_bay" => $ratingKenyamanan,
                    "rating_kualitas_caddy" => $ratingCaddy,
                    "rating_harga" => $ratingHarga,
                ],
            );
            header("Location: " . $redirectTujuan);
        }
    }
    private function pastikan_sesi(): void
    {
        big_golf_mulai_session_aman();
    }
    private function normalisasi_tag(mixed $nilai): ?string
    {
        if (!is_string($nilai)) {
            return null;
        }
        $tag = trim($nilai);
        if ($tag === "" || $tag === "semua") {
            return null;
        }
        $daftar = ["Pemula", "Rutin", "Kunjungan Pertama", "Olahraga Malam"];
        if (!in_array($tag, $daftar, true)) {
            return null;
        }
        return $tag;
    }
    private function normalisasi_paket(mixed $nilai): ?string
    {
        if (!is_string($nilai)) {
            return null;
        }
        $paket = trim($nilai);
        if ($paket === "" || $paket === "semua") {
            return null;
        }
        $daftar = ["Reguler", "Kecil"];
        if (!in_array($paket, $daftar, true)) {
            return null;
        }
        return $paket;
    }
    private function normalisasi_sort(mixed $nilai): string
    {
        $sort = is_string($nilai) ? trim($nilai) : "";
        $daftar = ["terbaru", "tertinggi", "terendah"];
        if (!in_array($sort, $daftar, true)) {
            return "terbaru";
        }
        return $sort;
    }
    private function normalisasi_halaman(mixed $nilai): int
    {
        $halaman = is_numeric($nilai) ? (int) $nilai : 1;
        return max(1, $halaman);
    }
    private function normalisasi_redirect(string $nilai): string
    {
        $path = parse_url($nilai, PHP_URL_PATH);
        $query = parse_url($nilai, PHP_URL_QUERY);
        if (
            !is_string($path) ||
            $path === "" ||
            !str_starts_with($path, "/ulasan")
        ) {
            return "/ulasan";
        }
        return $query !== null && $query !== "" ? $path . "?" . $query : $path;
    }
    private function normalisasi_redirect_kirim(string $nilai): string
    {
        $path = parse_url($nilai, PHP_URL_PATH);
        if (!is_string($path) || $path === "") {
            return "/ulasan";
        }
        if ($path === "/") {
            return "/#beranda-ulasan";
        }
        if ($path === "/ulasan") {
            return "/ulasan";
        }
        return "/ulasan";
    }
    private function normalisasi_teks_singkat(mixed $nilai, int $maks): string
    {
        unset($maks);
        $hasil = InputValidator::normalizeText($nilai);
        if ($hasil === "") {
            return "";
        }
        return $hasil;
    }

    public static function ambil_error_form_ulasan_dari_sesi(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return [];
        }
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

    public static function ambil_input_lama_ulasan_dari_sesi(): array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return [];
        }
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

    private function ambil_error_form_ulasan(): array
    {
        return self::ambil_error_form_ulasan_dari_sesi();
    }

    private function ambil_input_lama_ulasan(): array
    {
        return self::ambil_input_lama_ulasan_dari_sesi();
    }

    private function simpan_state_form_ulasan(array $error, array $input): void
    {
        $_SESSION["ulasan_form_error"] = $error;
        $_SESSION["ulasan_form_input_lama"] = $input;
    }

    private function hapus_state_form_ulasan(): void
    {
        unset($_SESSION["ulasan_form_error"], $_SESSION["ulasan_form_input_lama"]);
    }
    private function token_csrf_kirim_ulasan(): string
    {
        $token = $_SESSION["ulasan_kirim_csrf"] ?? null;
        if (is_string($token) && $token !== "") {
            return $token;
        }
        $token_baru = bin2hex(random_bytes(16));
        $_SESSION["ulasan_kirim_csrf"] = $token_baru;
        return $token_baru;
    }
    private function normalisasi_rating_post(mixed $nilai): ?int
    {
        return InputValidator::strictInt($nilai, 1, 5);
    }
    private function hitung_rating_total_dari_aspek(array $nilai): int
    {
        if ($nilai === []) {
            return 1;
        }
        $rata = array_sum($nilai) / count($nilai);
        $bulat = (int) round($rata);
        return max(1, min(5, $bulat));
    }
    private function normalisasi_pilihan_vote(mixed $nilai): array
    {
        if (!is_array($nilai)) {
            return [];
        }
        $hasil = [];
        foreach ($nilai as $id => $pilihan) {
            if ((!is_string($id) && !is_int($id)) || !is_string($pilihan)) {
                continue;
            }
            if ($pilihan !== "up" && $pilihan !== "down") {
                continue;
            }
            $hasil[(string) $id] = $pilihan;
        }
        return $hasil;
    }
}
