<?php
declare(strict_types=1);
$judul_jendela = htmlspecialchars(
    $data["judul_jendela"] ?? "Big Golf",
    ENT_QUOTES,
    "UTF-8",
);
$route_aktif = $data["route_aktif"] ?? null;
$di_beranda = ($route_aktif ?? "") === "beranda";
$di_galeri = ($route_aktif ?? "") === "galeri";
$tampilkan_navbar = ($data["tampilkan_navbar"] ?? true) !== false;
$tampilkan_footer = ($data["tampilkan_footer"] ?? true) !== false;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $judul_jendela ?></title>
    <link rel="icon" type="image/png" href="/assets/img/logo/logo_navbar.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/assets/css/tema.css" rel="stylesheet">
    <?php if ($di_beranda): ?>
    <script>
    (function () {
      try {
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
          document.documentElement.classList.add('beranda-scroll-js');
          document.documentElement.classList.add('beranda-intro-js');
        }
      } catch (e) {}
    })();
    </script>
    <?php endif; ?>
</head>
<body class="tema-big-golf d-flex flex-column min-vh-100<?=
    ($di_beranda ? " tema-big-golf--beranda" : "") .
    ($di_galeri ? " tema-big-golf--galeri" : "")
?>">
<?php if ($tampilkan_navbar): ?>
<?php require BASE_PATH . "/views/partials/navbar.php"; ?>
<?php endif; ?>
<?php require BASE_PATH . "/views/partials/flash.php"; ?>

<main id="konten-utama" class="flex-grow-1<?= $di_beranda
    ? ""
    : (!$tampilkan_navbar
        ? ""
        : " konten-utama--padding-navbar") ?>">
<?php require $isi_halaman; ?>
</main>

<?php if ($tampilkan_footer): ?>
<?php require BASE_PATH . "/views/partials/footer.php"; ?>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="https://unpkg.com/vue@3.4.21/dist/vue.global.js"></script>
<script src="/assets/js/ulasan-modal.js" defer></script>
<?php if ($di_beranda): ?>
<script src="/assets/js/beranda-ulasan.js" defer></script>
<?php endif; ?>
<?php if ($di_galeri): ?>
<script src="/assets/js/galeri.js" defer></script>
<?php endif; ?>
<script>
(function () {
  var body = document.body;
  var html = document.documentElement;
  if (body && body.classList.contains('tema-big-golf--beranda')) {
    var reduceMotion = false;
    try {
      reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    } catch (e) {}
    if (!reduceMotion && html.classList.contains('beranda-intro-js')) {
      var hasHash = window.location.hash && window.location.hash !== '#';
      var introDurasiFallback = hasHash ? 900 : 1900;
      var introSelesai = false;
      var tandaiIntroSelesai = function () {
        if (introSelesai) {
          return;
        }
        introSelesai = true;
        body.classList.remove('beranda-intro-aktif');
        body.classList.add('beranda-intro-selesai');
        document.dispatchEvent(new CustomEvent('beranda:intro-selesai'));
      };
      body.classList.add('beranda-intro-aktif');
      if (hasHash) {
        body.classList.add('beranda-intro-hash-singkat');
      }
      var heroPenutup = document.querySelector('.hero-beranda__intro-node--2');
      if (heroPenutup) {
        heroPenutup.addEventListener('animationend', tandaiIntroSelesai, { once: true });
      }
      window.setTimeout(tandaiIntroSelesai, introDurasiFallback);
    }
  }
  var nav = document.getElementById('navbar-utama');
  if (nav) {
    var sinkron = function () {
      nav.classList.toggle('is-scrolled', window.scrollY > 48);
    };
    var sinkronLokasiKontak = function () {
      if (window.location.pathname !== '/lokasi-kontak') {
        return;
      }
      var hash = window.location.hash || '';
      var aktif = hash === '#blok-kontak' ? 'kontak' : 'lokasi';
      var tautanLokasiKontak = nav.querySelectorAll('[data-nav-section="lokasi"], [data-nav-section="kontak"]');
      tautanLokasiKontak.forEach(function (tautan) {
        var tipe = tautan.getAttribute('data-nav-section');
        var isAktif = tipe === aktif;
        tautan.classList.toggle('aktif', isAktif);
        if (isAktif) {
          tautan.setAttribute('aria-current', 'page');
          return;
        }
        tautan.removeAttribute('aria-current');
      });
    };
    window.addEventListener('scroll', sinkron, { passive: true });
    window.addEventListener('pageshow', sinkron);
    window.addEventListener('hashchange', sinkronLokasiKontak);
    sinkron();
    sinkronLokasiKontak();
    requestAnimationFrame(function () {
      sinkron();
      sinkronLokasiKontak();
    });
  }
  if (typeof Vue !== 'undefined') {
    var el = document.getElementById('footer-tahun-vue');
    if (el) {
      Vue.createApp({
        template: '<span class="small">(c) {{ tahun }} Big Golf Driving Range</span>',
        data: function () { return { tahun: new Date().getFullYear() }; }
      }).mount(el);
    }
  }
})();
</script>
</body>
</html>
