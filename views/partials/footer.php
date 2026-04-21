<?php
declare(strict_types=1) ?>
<footer class="footer-tema">
    <div class="container footer-tema__wadah px-3 px-md-4 py-3 py-md-4">
        <div class="footer-tema__grid">
            <section class="footer-tema__kolom footer-tema__kolom--nav" aria-labelledby="footer-judul-nav">
                <h2 id="footer-judul-nav" class="footer-tema__judul-kolom">Navigasi Cepat</h2>
                <ul class="footer-tema__daftar-tautan list-unstyled mb-0">
                    <li><a href="/tentang">Tentang</a></li>
                    <li><a href="/fasilitas">Fasilitas</a></li>
                    <li><a href="/galeri">Galeri</a></li>
                    <li><a href="/lokasi-kontak">Lokasi</a></li>
                    <li><a href="/lokasi-kontak">Kontak</a></li>
                    <li><a href="/ulasan">Ulasan</a></li>
                </ul>
            </section>
            <section class="footer-tema__kolom footer-tema__kolom--links" aria-labelledby="footer-judul-hubungi">
                <h2 id="footer-judul-hubungi" class="footer-tema__judul-kolom">LINKS</h2>
                <div class="d-flex flex-wrap gap-1 gap-md-2 align-items-center" role="group" aria-label="Tautan Google Maps, WhatsApp, dan login admin">
                    <a class="btn-ikon-footer" href="<?= htmlspecialchars(
                        BIG_GOLF_URL_MAPS,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>" target="_blank" rel="noopener noreferrer" aria-label="Buka lokasi di Google Maps"><i class="bi bi-geo-alt-fill" aria-hidden="true"></i></a>
                    <a class="btn-ikon-footer" href="<?= htmlspecialchars(
                        BIG_GOLF_URL_WA,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat WhatsApp Big Golf"><i class="bi bi-whatsapp" aria-hidden="true"></i></a>
                    <a class="btn-ikon-footer" href="/login.php" aria-label="Login admin"><i class="bi bi-person" aria-hidden="true"></i></a>
                </div>
                <div class="footer-tema__jam-di-links">
                    <h2 id="footer-judul-jam" class="footer-tema__judul-kolom">Jam Operasional</h2>
                    <p class="footer-tema__teks-kecil mb-0">
                        Setiap Hari: Pukul 07.00-21.00 WITA
                    </p>
                </div>
            </section>
        </div>
        <hr class="footer-tema__pemisah border-secondary opacity-25">
        <div class="footer-tema__bawah">
            <div class="footer-tema__tahun-mount">
                <span id="footer-tahun-vue"></span>
            </div>
            <p class="footer-tema__kredit mb-0">Created By Radar Pramuka</p>
        </div>
    </div>
</footer>

