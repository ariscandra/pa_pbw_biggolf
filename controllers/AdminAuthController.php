<?php
declare(strict_types=1);
require_once BASE_PATH . "/models/AdminPenggunaModel.php";
require_once BASE_PATH . "/models/UlasanModel.php";
require_once BASE_PATH . "/lib/InputValidator.php";
final class AdminAuthController
{
    private const IDLE_TIMEOUT_DETIK = 2700;
    private const LOGIN_MAKS_GAGAL = 6;
    private const LOGIN_JEDA_DETIK = 180;
    private const OPSI_STATUS_ULASAN = [
        "menunggu",
        "disetujui",
        "disembunyikan",
    ];
    public function tampil_form_login(): void
    {
        big_golf_mulai_session_aman();
        $this->kirim_header_no_cache();
        if ($this->sudah_login()) {
            big_golf_redirect_ke("/admin/dashboard");
        }
        $token = $_SESSION["admin_login_csrf"] ?? null;
        if (!is_string($token) || $token === "") {
            $token = bin2hex(random_bytes(16));
            $_SESSION["admin_login_csrf"] = $token;
        }
        big_golf_render_halaman(
            [
                "judul_jendela" => "Login Admin | Big Golf",
                "route_aktif" => null,
                "tampilkan_navbar" => false,
                "tampilkan_footer" => false,
                "admin_login_csrf" => $token,
            ],
            BASE_PATH . "/views/admin/login.php",
        );
    }
    public function proses_login(): void
    {
        if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
            http_response_code(405);
            header("Allow: POST");
            echo "Method Not Allowed";
            exit();
        }
        big_golf_mulai_session_aman();
        $this->cek_blokir_login_sementara();
        $tokenSesi = $_SESSION["admin_login_csrf"] ?? "";
        $tokenPost = $_POST["csrf_token"] ?? "";
        if (
            !is_string($tokenSesi) ||
            !is_string($tokenPost) ||
            $tokenSesi === "" ||
            !InputValidator::isHexToken($tokenSesi) ||
            !InputValidator::isHexToken($tokenPost) ||
            !hash_equals($tokenSesi, $tokenPost)
        ) {
            $_SESSION["flash_pesan"] =
                "Permintaan login tidak valid. Muat ulang halaman dan coba lagi.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        $username = is_string($_POST["username"] ?? null)
            ? trim((string) $_POST["username"])
            : "";
        $password = is_string($_POST["password"] ?? null)
            ? (string) $_POST["password"]
            : "";
        if ($username === "" || $password === "") {
            $this->catat_gagal_login();
            $_SESSION["flash_pesan"] = "Username dan password wajib diisi.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        if (!InputValidator::isAllowedUsername($username)) {
            $this->catat_gagal_login();
            $_SESSION["flash_pesan"] =
                "Format username tidak valid.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        $panjangPassword = InputValidator::length($password);
        if ($panjangPassword > 255) {
            $this->catat_gagal_login();
            $_SESSION["flash_pesan"] =
                "Password maksimal 255 karakter.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        try {
            $model = new AdminPenggunaModel();
            $admin = $model->cari_berdasarkan_username($username);
        } catch (Throwable $error) {
            error_log(
                "[AdminAuthController::proses_login] " . $error->getMessage(),
            );
            $_SESSION["flash_pesan"] =
                "Terjadi kendala pada server saat login.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        $hashValid =
            is_array($admin) &&
            is_string($admin["password_hash"] ?? null) &&
            password_verify($password, (string) $admin["password_hash"]);
        if (!$hashValid) {
            $this->catat_gagal_login();
            $_SESSION["flash_pesan"] = "Username atau password tidak sesuai.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        $this->reset_gagal_login();
        session_regenerate_id(true);
        $_SESSION["admin_auth"] = [
            "admin_id" => (int) ($admin["id"] ?? 0),
            "admin_username" => (string) ($admin["username"] ?? ""),
            "waktu_login" => time(),
            "last_activity" => time(),
        ];
        unset($_SESSION["admin_login_csrf"]);
        $_SESSION["flash_pesan"] = "Login admin berhasil.";
        $_SESSION["flash_jenis"] = "sukses";
        big_golf_redirect_ke("/admin/dashboard");
    }
    public function dashboard(): void
    {
        big_golf_mulai_session_aman();
        $this->kirim_header_no_cache();
        if (!$this->sudah_login()) {
            $_SESSION["flash_pesan"] = $this->session_kedaluwarsa()
                ? "Sesi admin kedaluwarsa. Silakan login ulang."
                : "Silakan login untuk mengakses dashboard admin.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        $admin = is_array($_SESSION["admin_auth"] ?? null)
            ? $_SESSION["admin_auth"]
            : [];
        $nama = is_string($admin["admin_username"] ?? null)
            ? (string) $admin["admin_username"]
            : "admin";
        $tokenModerasi = $this->token_csrf_moderasi();
        $antrianMenunggu = [];
        $daftarTerkini = [];
        $ringkasanStatus = [
            "menunggu" => 0,
            "disetujui" => 0,
            "disembunyikan" => 0,
        ];
        try {
            $model = new UlasanModel();
            $antrianMenunggu = $model->ambil_antrian_menunggu(12);
            $daftarTerkini = $model->ambil_daftar_admin_terkini(8);
            $ringkasanStatus = $model->ringkasan_status_admin();
        } catch (Throwable $error) {
            error_log(
                "[AdminAuthController::dashboard] " . $error->getMessage(),
            );
            $_SESSION["flash_pesan"] =
                "Data moderasi belum dapat dimuat sepenuhnya.";
            $_SESSION["flash_jenis"] = "error";
        }
        big_golf_render_halaman(
            [
                "judul_jendela" => "Dashboard Admin | Big Golf",
                "route_aktif" => null,
                "tampilkan_navbar" => false,
                "tampilkan_footer" => false,
                "admin_username" => $nama,
                "admin_moderasi_csrf" => $tokenModerasi,
                "admin_logout_csrf" => $this->token_csrf_logout(),
                "admin_antrian_menunggu" => $antrianMenunggu,
                "admin_daftar_terkini" => $daftarTerkini,
                "admin_ringkasan_status" => $ringkasanStatus,
            ],
            BASE_PATH . "/views/admin/dashboard.php",
        );
    }
    public function aksi_setujui_ulasan(): void
    {
        $this->proses_moderasi("disetujui", "setujui");
    }
    public function aksi_sembunyikan_ulasan(): void
    {
        $this->proses_moderasi("disembunyikan", "sembunyikan");
    }
    public function aksi_kembalikan_menunggu_ulasan(): void
    {
        $this->proses_moderasi("menunggu", "kembalikan_menunggu");
    }
    public function aksi_edit_ulasan(): void
    {
        big_golf_mulai_session_aman();
        $this->validasi_post_moderasi();
        $ulasanId =
            InputValidator::strictInt($_POST["ulasan_id"] ?? null, 1, PHP_INT_MAX) ?? 0;
        $statusEkspektasi = is_string($_POST["expected_status"] ?? null)
            ? trim((string) $_POST["expected_status"])
            : "";
        $isi = is_string($_POST["isi_ulasan"] ?? null)
            ? (string) $_POST["isi_ulasan"]
            : "";
        $rating = InputValidator::strictInt(
            $_POST["rating_total"] ?? null,
            1,
            5,
        ) ?? 0;
        if (
            $ulasanId < 1 ||
            !in_array($statusEkspektasi, self::OPSI_STATUS_ULASAN, true)
        ) {
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] = "Permintaan edit ulasan tidak valid.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $admin = is_array($_SESSION["admin_auth"] ?? null)
            ? $_SESSION["admin_auth"]
            : [];
        $adminId = (int) ($admin["admin_id"] ?? 0);
        try {
            $model = new UlasanModel();
            $hasil = $model->edit_ulasan_admin(
                $ulasanId,
                $adminId,
                ["isi_ulasan" => $isi, "rating_total" => $rating],
                $statusEkspektasi,
            );
        } catch (Throwable $error) {
            error_log(
                "[AdminAuthController::aksi_edit_ulasan] " .
                    $error->getMessage(),
            );
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] = "Edit ulasan gagal diproses.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $this->rotasi_csrf_moderasi();
        if ($hasil === "not_found") {
            $_SESSION["flash_pesan"] = "Ulasan tidak ditemukan untuk diedit.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        if ($hasil === "stale_conflict") {
            $_SESSION["flash_pesan"] =
                "Data berubah dari tampilan terakhir. Muat ulang dashboard lalu edit lagi.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        if ($hasil === "unchanged") {
            $_SESSION["flash_pesan"] =
                "Tidak ada perubahan isi/rating pada ulasan.";
            $_SESSION["flash_jenis"] = "sukses";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $_SESSION["flash_pesan"] = "Ulasan berhasil diperbarui.";
        $_SESSION["flash_jenis"] = "sukses";
        big_golf_redirect_ke("/admin/dashboard");
    }
    public function aksi_hapus_ulasan(): void
    {
        big_golf_mulai_session_aman();
        $this->validasi_post_moderasi();
        $ulasanId =
            InputValidator::strictInt($_POST["ulasan_id"] ?? null, 1, PHP_INT_MAX) ?? 0;
        $statusEkspektasi = is_string($_POST["expected_status"] ?? null)
            ? trim((string) $_POST["expected_status"])
            : "";
        if (
            $ulasanId < 1 ||
            !in_array($statusEkspektasi, self::OPSI_STATUS_ULASAN, true)
        ) {
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] = "Permintaan hapus ulasan tidak valid.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $admin = is_array($_SESSION["admin_auth"] ?? null)
            ? $_SESSION["admin_auth"]
            : [];
        $adminId = (int) ($admin["admin_id"] ?? 0);
        try {
            $model = new UlasanModel();
            $hasil = $model->hapus_ulasan_admin(
                $ulasanId,
                $adminId,
                $statusEkspektasi,
            );
        } catch (Throwable $error) {
            error_log(
                "[AdminAuthController::aksi_hapus_ulasan] " .
                    $error->getMessage(),
            );
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] = "Hapus ulasan gagal diproses.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $this->rotasi_csrf_moderasi();
        if ($hasil === "not_found") {
            $_SESSION["flash_pesan"] = "Ulasan tidak ditemukan untuk dihapus.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        if ($hasil === "stale_conflict") {
            $_SESSION["flash_pesan"] =
                "Data berubah dari tampilan terakhir. Muat ulang dashboard lalu coba lagi.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $_SESSION["flash_pesan"] = "Ulasan berhasil dihapus permanen.";
        $_SESSION["flash_jenis"] = "sukses";
        big_golf_redirect_ke("/admin/dashboard");
    }
    public function aksi_logout(): void
    {
        big_golf_mulai_session_aman();
        $this->validasi_post_logout();
        $this->kirim_header_no_cache();
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), "", [
                "expires" => time() - 42000,
                "path" => $params["path"] ?? "/",
                "domain" => $params["domain"] ?? "",
                "secure" => (bool) ($params["secure"] ?? false),
                "httponly" => (bool) ($params["httponly"] ?? true),
                "samesite" => (string) ($params["samesite"] ?? "Lax"),
            ]);
        }
        session_destroy();
        big_golf_mulai_session_aman();
        session_regenerate_id(true);
        $_SESSION["flash_pesan"] = "Logout admin berhasil.";
        $_SESSION["flash_jenis"] = "sukses";
        big_golf_redirect_ke("/login.php");
    }
    private function sudah_login(): bool
    {
        $auth = $_SESSION["admin_auth"] ?? null;
        if (!is_array($auth)) {
            return false;
        }
        $adminIdValid = isset($auth["admin_id"]) && (int) $auth["admin_id"] > 0;
        if (!$adminIdValid) {
            return false;
        }
        $last = (int) ($auth["last_activity"] ?? ($auth["waktu_login"] ?? 0));
        if ($last < 1 || time() - $last > self::IDLE_TIMEOUT_DETIK) {
            $_SESSION["admin_auth_expired"] = true;
            unset($_SESSION["admin_auth"]);
            return false;
        }
        $_SESSION["admin_auth"]["last_activity"] = time();
        return true;
    }
    private function session_kedaluwarsa(): bool
    {
        $expired = ($_SESSION["admin_auth_expired"] ?? false) === true;
        unset($_SESSION["admin_auth_expired"]);
        return $expired;
    }
    private function token_csrf_moderasi(): string
    {
        $token = $_SESSION["admin_moderasi_csrf"] ?? null;
        if (is_string($token) && $token !== "") {
            return $token;
        }
        $token = bin2hex(random_bytes(16));
        $_SESSION["admin_moderasi_csrf"] = $token;
        return $token;
    }
    private function token_csrf_logout(): string
    {
        $token = $_SESSION["admin_logout_csrf"] ?? null;
        if (is_string($token) && $token !== "") {
            return $token;
        }
        $token = bin2hex(random_bytes(16));
        $_SESSION["admin_logout_csrf"] = $token;
        return $token;
    }
    private function validasi_post_moderasi(): bool
    {
        if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
            http_response_code(405);
            header("Allow: POST");
            echo "Method Not Allowed";
            exit();
        }
        if (!$this->sudah_login()) {
            $_SESSION["flash_pesan"] =
                "Silakan login untuk melanjutkan moderasi.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        $tokenSesi = $_SESSION["admin_moderasi_csrf"] ?? "";
        $tokenPost = $_POST["csrf_token"] ?? "";
        if (
            !is_string($tokenSesi) ||
            !is_string($tokenPost) ||
            $tokenSesi === "" ||
            !InputValidator::isHexToken($tokenSesi) ||
            !InputValidator::isHexToken($tokenPost) ||
            !hash_equals($tokenSesi, $tokenPost)
        ) {
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] = "Token CSRF moderasi tidak valid.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        return true;
    }
    private function validasi_post_logout(): void
    {
        if (($_SERVER["REQUEST_METHOD"] ?? "") !== "POST") {
            http_response_code(405);
            header("Allow: POST");
            echo "Method Not Allowed";
            exit();
        }
        if (!$this->sudah_login()) {
            $_SESSION["flash_pesan"] = "Sesi admin tidak aktif.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/login.php");
        }
        $tokenSesi = $_SESSION["admin_logout_csrf"] ?? "";
        $tokenPost = $_POST["csrf_token"] ?? "";
        if (
            !is_string($tokenSesi) ||
            !is_string($tokenPost) ||
            $tokenSesi === "" ||
            !InputValidator::isHexToken($tokenSesi) ||
            !InputValidator::isHexToken($tokenPost) ||
            !hash_equals($tokenSesi, $tokenPost)
        ) {
            $_SESSION["flash_pesan"] = "Permintaan logout tidak valid.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
    }
    private function proses_moderasi(string $statusBaru, string $aksiLog): void
    {
        big_golf_mulai_session_aman();
        $this->validasi_post_moderasi();
        $ulasanId =
            InputValidator::strictInt($_POST["ulasan_id"] ?? null, 1, PHP_INT_MAX) ?? 0;
        $statusEkspektasi = is_string($_POST["expected_status"] ?? null)
            ? trim((string) $_POST["expected_status"])
            : "";
        if (
            !in_array($statusEkspektasi, self::OPSI_STATUS_ULASAN, true)
        ) {
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] =
                "Status ekspektasi moderasi tidak valid.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        if ($ulasanId < 1) {
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] = "ID ulasan tidak valid untuk moderasi.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $admin = is_array($_SESSION["admin_auth"] ?? null)
            ? $_SESSION["admin_auth"]
            : [];
        $adminId = (int) ($admin["admin_id"] ?? 0);
        try {
            $model = new UlasanModel();
            $hasil = $model->moderasi_status(
                $ulasanId,
                $statusBaru,
                $adminId,
                $aksiLog,
                $statusEkspektasi,
            );
        } catch (Throwable $error) {
            error_log(
                "[AdminAuthController::proses_moderasi] " .
                    $error->getMessage(),
            );
            $this->rotasi_csrf_moderasi();
            $_SESSION["flash_pesan"] = "Moderasi belum berhasil diproses.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $this->rotasi_csrf_moderasi();
        if ($hasil === "not_found") {
            $_SESSION["flash_pesan"] = "Ulasan target tidak ditemukan.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        if ($hasil === "stale_conflict") {
            $_SESSION["flash_pesan"] =
                "Data ulasan berubah dari tampilan terakhir. Muat ulang dashboard lalu coba lagi.";
            $_SESSION["flash_jenis"] = "error";
            big_golf_redirect_ke("/admin/dashboard");
        }
        if ($hasil === "unchanged") {
            $_SESSION["flash_pesan"] =
                "Status ulasan sudah sesuai aksi tersebut.";
            $_SESSION["flash_jenis"] = "sukses";
            big_golf_redirect_ke("/admin/dashboard");
        }
        $_SESSION["flash_pesan"] = match ($statusBaru) {
            "disetujui" => "Ulasan berhasil disetujui dan tampil di publik.",
            "disembunyikan" => "Ulasan berhasil disembunyikan dari publik.",
            default => "Ulasan dikembalikan ke antrian menunggu.",
        };
        $_SESSION["flash_jenis"] = "sukses";
        big_golf_redirect_ke("/admin/dashboard");
    }
    private function rotasi_csrf_moderasi(): void
    {
        $_SESSION["admin_moderasi_csrf"] = bin2hex(random_bytes(16));
    }
    private function cek_blokir_login_sementara(): void
    {
        $lockUntil = (int) ($_SESSION["admin_login_lock_until"] ?? 0);
        if ($lockUntil <= time()) {
            return;
        }
        $_SESSION["flash_pesan"] =
            "Terlalu banyak percobaan login. Coba lagi beberapa saat.";
        $_SESSION["flash_jenis"] = "error";
        big_golf_redirect_ke("/login.php");
    }
    private function catat_gagal_login(): void
    {
        $gagal = (int) ($_SESSION["admin_login_gagal"] ?? 0) + 1;
        $_SESSION["admin_login_gagal"] = $gagal;
        if ($gagal >= self::LOGIN_MAKS_GAGAL) {
            $_SESSION["admin_login_lock_until"] =
                time() + self::LOGIN_JEDA_DETIK;
            $_SESSION["admin_login_gagal"] = 0;
        }
    }
    private function reset_gagal_login(): void
    {
        unset(
            $_SESSION["admin_login_gagal"],
            $_SESSION["admin_login_lock_until"],
        );
    }
    private function kirim_header_no_cache(): void
    {
        header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
        header("Pragma: no-cache");
        header("Expires: 0");
    }
}
