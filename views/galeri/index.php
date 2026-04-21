<?php
declare(strict_types=1);
$kolaseGaleri = $data["galeri_kolase"] ?? [];
$polaKartu = [
    "is-hero",
    "is-tall",
    "is-wide",
    "",
    "is-wide",
    "",
    "is-tall",
    "",
    "is-wide",
    "",
    "is-tall",
    "",
];
?>
<section class="galeri-laman py-5" data-galeri-page>
    <div class="container galeri-laman__wadah">
        <header class="galeri-laman__hero">
            <p class="galeri-laman__eyebrow mb-2">Big Golf Driving Range</p>
            <h1 class="mb-3">Galeri Big Golf</h1>
            <p class="galeri-laman__intro mb-0">
                Kurasi visual dan pemandangan fasilitas di Big Golf Driving Range
            </p>
            <p class="galeri-laman__panduan mb-0">
                <span class="galeri-laman__panduan-item"><i class="bi bi-x-lg" aria-hidden="true"></i><span>Esc menutup</span></span>
                <span class="galeri-laman__panduan-sep" aria-hidden="true">|</span>
                <span class="galeri-laman__panduan-item"><i class="bi bi-arrow-left-right" aria-hidden="true"></i><span>Panah kiri/kanan berpindah foto</span></span>
            </p>
        </header>

        <?php if ($kolaseGaleri !== []): ?>
        <div class="galeri-laman__grid" id="galeri-grid" aria-label="Grid foto galeri Big Golf">
            <?php foreach ($kolaseGaleri as $idx => $item): ?>
                <?php
                $kartuModifier = $polaKartu[$idx % count($polaKartu)];
                $nomorFoto = str_pad((string) ($idx + 1), 2, "0", STR_PAD_LEFT);
                ?>
                <button
                    type="button"
                    class="galeri-laman__kartu <?= $kartuModifier ?>"
                    data-galeri-card
                    data-galeri-open
                    data-galeri-index="<?= $idx ?>"
                    data-galeri-src="<?= htmlspecialchars(
                        (string) ($item["url"] ?? ""),
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>"
                    data-galeri-alt="<?= htmlspecialchars(
                        (string) ($item["alt"] ?? ""),
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>"
                    aria-label="Buka foto <?= $nomorFoto ?> ke fullscreen"
                    style="--galeri-stagger: <?= ($idx % 12) * 48 ?>ms"
                >
                    <img
                        src="<?= htmlspecialchars(
                            (string) ($item["url"] ?? ""),
                            ENT_QUOTES,
                            "UTF-8",
                        ) ?>"
                        alt="<?= htmlspecialchars(
                            (string) ($item["alt"] ?? ""),
                            ENT_QUOTES,
                            "UTF-8",
                        ) ?>"
                        loading="<?= $idx < 3 ? "eager" : "lazy" ?>"
                        decoding="async"
                        fetchpriority="<?= $idx === 0 ? "high" : "auto" ?>"
                        width="1920"
                        height="1080"
                        class="galeri-laman__gambar"
                    >
                    <span class="galeri-laman__kartu-meta" aria-hidden="true">
                        <span class="galeri-laman__label">Foto <?= $nomorFoto ?></span>
                        <span class="galeri-laman__hint">
                            <i class="bi bi-arrows-fullscreen" aria-hidden="true"></i>
                        </span>
                    </span>
                </button>
            <?php endforeach; ?>
        </div>
        <?php else: ?>
        <p class="alert alert-warning mb-0 mt-4">Aset galeri belum tersedia.</p>
        <?php endif; ?>
    </div>
</section>

<dialog
    class="galeri-lightbox"
    id="galeri-lightbox"
    role="dialog"
    aria-modal="true"
    aria-labelledby="galeri-lightbox-judul"
    aria-describedby="galeri-lightbox-counter"
>
    <div class="galeri-lightbox__panel" data-galeri-dialog-panel>
        <h2 class="visually-hidden" id="galeri-lightbox-judul">Lightbox Galeri Big Golf</h2>
        <div class="galeri-lightbox__toolbar">
            <p id="galeri-lightbox-counter" class="galeri-lightbox__counter mb-0" data-galeri-counter>1/12</p>
            <button type="button" class="galeri-lightbox__tutup" aria-label="Tutup galeri fullscreen" data-galeri-close>
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <figure class="galeri-lightbox__figure mb-0">
            <img id="galeri-lightbox-img" src="" alt="" class="galeri-lightbox__gambar" width="1920" height="1080">
        </figure>

        <button type="button" class="galeri-lightbox__nav galeri-lightbox__nav--prev" aria-label="Foto sebelumnya" data-galeri-prev>
            <i class="bi bi-chevron-left" aria-hidden="true"></i>
        </button>
        <button type="button" class="galeri-lightbox__nav galeri-lightbox__nav--next" aria-label="Foto berikutnya" data-galeri-next>
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
        </button>
    </div>
</dialog>

