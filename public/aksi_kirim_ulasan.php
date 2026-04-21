<?php
declare(strict_types=1);
require dirname(__DIR__) . "/config/bootstrap.php";
require BASE_PATH . "/koneksi.php";
require BASE_PATH . "/controllers/UlasanController.php";
$kontroler = new UlasanController();
$kontroler->simpanBaru();
exit();
