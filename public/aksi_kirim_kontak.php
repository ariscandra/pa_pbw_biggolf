<?php
declare(strict_types=1);
require dirname(__DIR__) . "/config/bootstrap.php";
require BASE_PATH . "/controllers/LokasiKontakController.php";
$kontroler = new LokasiKontakController();
$kontroler->prosesKirimForm();
