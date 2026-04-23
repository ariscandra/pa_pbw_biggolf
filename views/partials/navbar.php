<?php
declare(strict_types=1);
$aria_halaman = static function (string $nama) use ($route_aktif): string {
    return ($route_aktif ?? "") === $nama ? ' aria-current="page"' : "";
};
$kelas_aktif = static function (string $nama) use ($route_aktif): string {
    return ($route_aktif ?? "") === $nama ? " aktif" : "";
};
$di_beranda = ($route_aktif ?? "") === "beranda";
?>

<header

    id="navbar-utama"

    class="navbar-tema<?= $di_beranda ? " navbar-tema--di-beranda" : "" ?>"

    aria-label="Navigasi utama"

>

    <nav class="navbar-tema__baris navbar-tema__intro-desktop d-none d-md-flex" aria-label="Tautan laman (desktop)">

        <a class="navbar-tema__tautan navbar-tema__intro-item navbar-tema__intro-item--0<?= $kelas_aktif(
            "tentang",
        ) ?>" href="/tentang"<?= $aria_halaman("tentang") ?>>Tentang</a>

        <a class="navbar-tema__tautan navbar-tema__intro-item navbar-tema__intro-item--1<?= $kelas_aktif(
            "fasilitas",
        ) ?>" href="/fasilitas"<?= $aria_halaman("fasilitas") ?>>Fasilitas</a>

        <a class="navbar-tema__tautan navbar-tema__intro-item navbar-tema__intro-item--2<?= $kelas_aktif(
            "galeri",
        ) ?>" href="/galeri"<?= $aria_halaman("galeri") ?>>Galeri</a>

        <a class="navbar-tema__logo navbar-tema__intro-item navbar-tema__intro-item--logo" href="/" title="Beranda" aria-label="Beranda">

            <img

                src="/assets/img/logo/logo_navbar.png"

                alt=""

                class="navbar-tema__logo-gambar"

                width="140"

                height="56"

                decoding="async"

                loading="eager"

            >

        </a>

        <a class="navbar-tema__tautan navbar-tema__intro-item navbar-tema__intro-item--3<?= $kelas_aktif(
            "lokasi",
        ) ?>" href="/lokasi-kontak#blok-lokasi" data-nav-section="lokasi"<?= $aria_halaman(
    "lokasi",
) ?>>Lokasi</a>

        <a class="navbar-tema__tautan navbar-tema__intro-item navbar-tema__intro-item--4<?= $kelas_aktif(
            "kontak",
        ) ?>" href="/lokasi-kontak#blok-kontak" data-nav-section="kontak"<?= $aria_halaman(
    "kontak",
) ?>>Kontak</a>

        <a class="navbar-tema__tautan navbar-tema__intro-item navbar-tema__intro-item--5<?= $kelas_aktif(
            "ulasan",
        ) ?>" href="/ulasan"<?= $aria_halaman("ulasan") ?>>Ulasan</a>

    </nav>



    <div class="navbar-tema__mobile-shell navbar-tema__intro-mobile d-md-none">

        <div class="navbar-tema__mobile-sisi navbar-tema__mobile-sisi--kiri">

            <div class="dropdown">

                <button

                    type="button"

                    class="navbar-tema__menu-btn navbar-tema__intro-mobile-item navbar-tema__intro-mobile-item--menu dropdown-toggle"

                    data-bs-toggle="dropdown"

                    data-bs-display="static"

                    aria-expanded="false"

                    aria-haspopup="true"

                    id="navbar-menu-mobile"

                    aria-label="Buka menu navigasi"

                >

                    <i class="bi bi-list" aria-hidden="true"></i>

                </button>

                <ul class="dropdown-menu dropdown-menu-start navbar-tema__panel-nav" aria-labelledby="navbar-menu-mobile">

                    <li>

                        <a class="dropdown-item navbar-tema__panel-item<?= $kelas_aktif(
                            "tentang",
                        ) ?>" href="/tentang"<?= $aria_halaman(
    "tentang",
) ?>>Tentang</a>

                    </li>

                    <li>

                        <a class="dropdown-item navbar-tema__panel-item<?= $kelas_aktif(
                            "fasilitas",
                        ) ?>" href="/fasilitas"<?= $aria_halaman(
    "fasilitas",
) ?>>Fasilitas</a>

                    </li>

                    <li>

                        <a class="dropdown-item navbar-tema__panel-item<?= $kelas_aktif(
                            "galeri",
                        ) ?>" href="/galeri"<?= $aria_halaman(
    "galeri",
) ?>>Galeri</a>

                    </li>

                    <li><hr class="dropdown-divider navbar-tema__panel-pemisah"></li>

                    <li>

                        <a class="dropdown-item navbar-tema__panel-item<?= $kelas_aktif(
                            "lokasi",
                        ) ?>" href="/lokasi-kontak#blok-lokasi" data-nav-section="lokasi"<?= ($route_aktif ??
    "") ===
"lokasi"
    ? $aria_halaman("lokasi")
    : "" ?>>Lokasi</a>

                    </li>

                    <li>

                        <a class="dropdown-item navbar-tema__panel-item<?= $kelas_aktif(
                            "kontak",
                        ) ?>" href="/lokasi-kontak#blok-kontak" data-nav-section="kontak"<?= ($route_aktif ??
    "") ===
"kontak"
    ? $aria_halaman("kontak")
    : "" ?>>Kontak</a>

                    </li>

                    <li>

                        <a class="dropdown-item navbar-tema__panel-item<?= $kelas_aktif(
                            "ulasan",
                        ) ?>" href="/ulasan"<?= $aria_halaman(
    "ulasan",
) ?>>Ulasan</a>

                    </li>

                </ul>

            </div>

        </div>

        <a class="navbar-tema__logo navbar-tema__logo--shell navbar-tema__intro-mobile-item navbar-tema__intro-mobile-item--logo" href="/" title="Beranda" aria-label="Beranda">

            <img

                src="/assets/img/logo/logo_navbar.png"

                alt=""

                class="navbar-tema__logo-gambar"

                width="140"

                height="56"

                decoding="async"

                loading="eager"

            >

        </a>

        <div class="navbar-tema__mobile-sisi navbar-tema__mobile-sisi--kanan" aria-hidden="true">

            <span class="navbar-tema__menu-sizer navbar-tema__intro-mobile-item navbar-tema__intro-mobile-item--ghost"></span>

        </div>

    </div>

</header>

