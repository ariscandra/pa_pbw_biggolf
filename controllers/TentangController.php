<?php
declare(strict_types=1);
final class TentangController
{
    public function tampil(): void
    {
        $data = [
            "judul_jendela" => "Tentang | Big Golf",
            "route_aktif" => "tentang",
        ];
        big_golf_render_halaman($data, BASE_PATH . "/views/tentang/index.php");
    }
}
