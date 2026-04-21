<?php
declare(strict_types=1);
final class FasilitasController
{
    public function tampil(): void
    {
        $data = [
            "judul_jendela" => "Fasilitas | Big Golf",
            "route_aktif" => "fasilitas",
        ];
        big_golf_render_halaman(
            $data,
            BASE_PATH . "/views/fasilitas/index.php",
        );
    }
}
