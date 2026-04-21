<?php
declare(strict_types=1);
function big_golf_jalankan_router(): void
{
    $path = big_golf_path_dari_permintaan();
    if ($path === "/") {
        $kontroler = new BerandaController();
        $kontroler->tampil();
        return;
    }
    if ($path === "/tentang") {
        $kontroler = new TentangController();
        $kontroler->tampil();
        return;
    }
    if ($path === "/fasilitas") {
        $kontroler = new FasilitasController();
        $kontroler->tampil();
        return;
    }
    if ($path === "/galeri") {
        $kontroler = new GaleriController();
        $kontroler->tampil();
        return;
    }
    if ($path === "/lokasi-kontak") {
        $kontroler = new LokasiKontakController();
        $kontroler->tampil();
        return;
    }
    if ($path === "/ulasan") {
        $kontroler = new UlasanController();
        $kontroler->tampilDaftar();
        return;
    }
    if ($path === "/ulasan/vote") {
        $kontroler = new UlasanController();
        $kontroler->kirimVote();
        return;
    }
    if ($path === "/admin/dashboard") {
        $kontroler = new AdminAuthController();
        $kontroler->dashboard();
        return;
    }
    http_response_code(404);
    big_golf_render_halaman(
        [
            "judul_jendela" => "Tidak Ditemukan | Big Golf",
            "route_aktif" => null,
        ],
        BASE_PATH . "/views/errors/404.php",
    );
}
