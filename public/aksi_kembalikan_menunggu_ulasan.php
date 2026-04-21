<?php
declare(strict_types=1);
require dirname(__DIR__) . "/config/bootstrap.php";
require BASE_PATH . "/koneksi.php";
require BASE_PATH . "/controllers/AdminAuthController.php";
$kontroler = new AdminAuthController();
$kontroler->aksi_kembalikan_menunggu_ulasan();
