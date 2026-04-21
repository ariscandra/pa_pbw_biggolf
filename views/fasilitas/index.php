<?php
declare(strict_types=1) ?>
<section class="fasilitas py-5" aria-labelledby="judul-fasilitas">
    <div class="container px-3">
        <header class="fasilitas__header mx-auto mb-4 mb-md-5" data-fasilitas-reveal data-delay="0">
            <p class="fasilitas__eyebrow text-uppercase mb-2">Laman Fasilitas</p>
            <h1 id="judul-fasilitas" class="mb-3">Paket Bermain dan Fasilitas Pendukung Big Golf</h1>
            <p class="mb-0 text-secondary">
                Informasi paket disusun agar mudah dibandingkan, dengan catatan operasional penting
                supaya pengunjung dapat merencanakan sesi latihan secara lebih nyaman.
            </p>
        </header>

        <div class="fasilitas__blok mb-4 mb-md-5" data-fasilitas-reveal data-delay="1">
            <h2 class="h4 mb-3">Tabel Paket Bermain</h2>
            <div class="table-responsive fasilitas__tabel-wrap">
                <table class="table fasilitas__tabel mb-0">
                    <thead>
                        <tr>
                            <th scope="col">Paket</th>
                            <th scope="col">Jumlah Bola</th>
                            <th scope="col" class="text-md-end">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Paket Reguler</strong></td>
                            <td>100 bola (1 keranjang)</td>
                            <td class="text-md-end">Rp 80.000</td>
                        </tr>
                        <tr>
                            <td><strong>Paket Kecil</strong></td>
                            <td>50 bola</td>
                            <td class="text-md-end">Rp 45.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="fasilitas__blok mb-4 mb-md-5" data-fasilitas-reveal data-delay="2">
            <h2 class="h4 mb-3">Catatan untuk Pengunjung</h2>
            <aside class="fasilitas__callout" aria-label="Catatan penting untuk pengunjung">
                <p class="fasilitas__callout-title mb-2">
                    <i class="bi bi-info-circle me-2" aria-hidden="true"></i>
                    Mohon diperhatikan sebelum memulai latihan
                </p>
                <ul class="mb-0">
                    <li>Harga paket berlaku sama pada hari kerja maupun akhir pekan.</li>
                    <li>Kapasitas operasional saat ini adalah 10 bay aktif.</li>
                    <li>Area tetap beroperasi hingga malam hari dengan lampu penerangan.</li>
                    <li>Caddy tersedia dan wajib mendampingi demi keamanan area sekitar pemukiman.</li>
                    <li>Tersedia pilihan makanan serta minuman di lokasi.</li>
                </ul>
            </aside>
        </div>

        <div class="fasilitas__blok" data-fasilitas-reveal data-delay="3">
            <h2 class="h4 mb-3">Fasilitas Pendukung</h2>
            <div class="row g-3">
                <div class="col-12 col-md-6" data-fasilitas-reveal data-delay="4">
                    <article class="fasilitas__kartu h-100">
                        <div class="fasilitas__kartu-ikon" aria-hidden="true">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h3 class="h6 mb-2">Bay Latihan</h3>
                        <p class="mb-0 text-secondary">Ruang pukul tertata agar sesi latihan tetap aman dan fokus.</p>
                    </article>
                </div>
                <div class="col-12 col-md-6" data-fasilitas-reveal data-delay="5">
                    <article class="fasilitas__kartu h-100">
                        <div class="fasilitas__kartu-ikon" aria-hidden="true">
                            <i class="bi bi-person-check"></i>
                        </div>
                        <h3 class="h6 mb-2">Caddy Pendamping</h3>
                        <p class="mb-0 text-secondary">Pendampingan tersedia untuk menjaga alur latihan lebih terarah.</p>
                    </article>
                </div>
                <div class="col-12 col-md-6" data-fasilitas-reveal data-delay="6">
                    <article class="fasilitas__kartu h-100">
                        <div class="fasilitas__kartu-ikon" aria-hidden="true">
                            <i class="bi bi-lightbulb"></i>
                        </div>
                        <h3 class="h6 mb-2">Penerangan Malam</h3>
                        <p class="mb-0 text-secondary">Pencahayaan area mendukung latihan hingga jadwal malam.</p>
                    </article>
                </div>
                <div class="col-12 col-md-6" data-fasilitas-reveal data-delay="7">
                    <article class="fasilitas__kartu h-100">
                        <div class="fasilitas__kartu-ikon" aria-hidden="true">
                            <i class="bi bi-cup-hot"></i>
                        </div>
                        <h3 class="h6 mb-2">Area Makan dan Minum</h3>
                        <p class="mb-0 text-secondary">Pilihan konsumsi tersedia untuk jeda singkat di sela sesi.</p>
                    </article>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.fasilitas__header {
    max-width: 760px;
}
.fasilitas__eyebrow {
    letter-spacing: 0.08em;
    font-size: 0.75rem;
    color: var(--brand-primary);
}
[data-fasilitas-reveal] {
    opacity: 0;
    transform: translateY(14px);
    transition:
        opacity 420ms cubic-bezier(0.22, 1, 0.36, 1),
        transform 420ms cubic-bezier(0.22, 1, 0.36, 1);
    transition-delay: calc(var(--reveal-delay, 0) * 70ms);
}
[data-fasilitas-reveal].is-muncul {
    opacity: 1;
    transform: translateY(0);
}
.fasilitas__tabel-wrap {
    border-radius: 1rem;
    border: 1px solid rgba(20, 34, 26, 0.1);
    box-shadow: 0 10px 24px rgba(20, 34, 26, 0.06);
    overflow: hidden;
    background: var(--bg-surface);
}
.fasilitas__tabel {
    margin-bottom: 0;
}
.fasilitas__tabel thead th {
    background: var(--brand-primary);
    color: #fff;
    border-bottom-color: rgba(20, 34, 26, 0.12);
}
.fasilitas__tabel tbody tr:nth-child(even) {
    background: rgba(238, 241, 236, 0.55);
}
.fasilitas__tabel tbody tr {
    transition: background-color 180ms ease;
}
.fasilitas__tabel tbody tr:hover {
    background: rgba(201, 162, 39, 0.13);
}
.fasilitas__tabel td,
.fasilitas__tabel th {
    padding: 0.9rem 1rem;
}
.fasilitas__callout {
    border-left: 4px solid var(--accent-cta);
    border-radius: 0.75rem;
    background: rgba(201, 162, 39, 0.12);
    border-top: 1px solid rgba(20, 34, 26, 0.08);
    border-right: 1px solid rgba(20, 34, 26, 0.08);
    border-bottom: 1px solid rgba(20, 34, 26, 0.08);
    padding: 1rem 1rem 1rem 1.1rem;
    box-shadow: 0 10px 24px rgba(20, 34, 26, 0.06);
    transition: transform 220ms ease, box-shadow 220ms ease;
}
.fasilitas__callout:hover {
    transform: translateY(-2px);
    box-shadow: 0 14px 28px rgba(20, 34, 26, 0.1);
}
.fasilitas__callout-title {
    font-weight: 600;
    color: var(--brand-primary);
}
.fasilitas__callout ul {
    padding-left: 1.2rem;
    margin: 0;
}
.fasilitas__callout li + li {
    margin-top: 0.3rem;
}
.fasilitas__kartu {
    border-radius: 0.9rem;
    border: 1px solid rgba(20, 34, 26, 0.1);
    background: var(--bg-surface);
    padding: 1rem;
    box-shadow: 0 8px 18px rgba(20, 34, 26, 0.05);
    transition: transform 220ms ease, box-shadow 220ms ease, border-color 220ms ease;
}
.fasilitas__kartu:hover,
.fasilitas__kartu:focus-within {
    transform: translateY(-4px);
    box-shadow: 0 14px 28px rgba(20, 34, 26, 0.1);
    border-color: rgba(201, 162, 39, 0.46);
}
.fasilitas__kartu-ikon {
    width: 2.5rem;
    height: 2.5rem;
    border-radius: 0.7rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 0.7rem;
    background: rgba(201, 162, 39, 0.14);
    color: var(--brand-primary);
    font-size: 1.1rem;
}
.fasilitas__kartu:hover .fasilitas__kartu-ikon,
.fasilitas__kartu:focus-within .fasilitas__kartu-ikon {
    background: rgba(201, 162, 39, 0.2);
}
@media (prefers-reduced-motion: reduce) {
    [data-fasilitas-reveal] {
        opacity: 1;
        transform: none;
        transition: none;
    }
    .fasilitas__callout,
    .fasilitas__kartu,
    .fasilitas__tabel tbody tr {
        transition: none;
    }
}
</style>

<script>
(function () {
  var blocks = Array.prototype.slice.call(document.querySelectorAll('[data-fasilitas-reveal]'));
  if (!blocks.length) {
    return;
  }
  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {}
  if (reduceMotion || typeof IntersectionObserver === 'undefined') {
    blocks.forEach(function (block) {
      block.style.setProperty('--reveal-delay', '0');
      block.classList.add('is-muncul');
    });
    return;
  }
  var observer = new IntersectionObserver(function (entries, obs) {
    entries.forEach(function (entry) {
      if (!entry.isIntersecting) {
        return;
      }
      entry.target.classList.add('is-muncul');
      obs.unobserve(entry.target);
    });
  }, { threshold: 0.15 });
  blocks.forEach(function (block) {
    var delay = parseInt(block.getAttribute('data-delay') || '0', 10);
    if (isNaN(delay) || delay < 0) {
      delay = 0;
    }
    block.style.setProperty('--reveal-delay', String(delay));
    observer.observe(block);
  });
})();
</script>

