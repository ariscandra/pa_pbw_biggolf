<?php
declare(strict_types=1);
$errorForm = $data["lokasi_kontak_error"] ?? [];
$inputLama = $data["lokasi_kontak_input_lama"] ?? [];
$errorForm = is_array($errorForm) ? $errorForm : [];
$inputLama = is_array($inputLama) ? $inputLama : [];
$nilaiNama = is_string($inputLama["nama"] ?? null) ? $inputLama["nama"] : "";
$nilaiKontak = is_string($inputLama["kontak"] ?? null)
    ? $inputLama["kontak"]
    : "";
$nilaiPreferensi = is_string($inputLama["preferensi_kunjungan"] ?? null)
    ? $inputLama["preferensi_kunjungan"]
    : "";
$nilaiPesan = is_string($inputLama["pesan"] ?? null) ? $inputLama["pesan"] : "";
$tokenCsrf = is_string($data["lokasi_kontak_csrf"] ?? null)
    ? $data["lokasi_kontak_csrf"]
    : "";
$urlMaps = defined("BIG_GOLF_URL_MAPS")
    ? (string) BIG_GOLF_URL_MAPS
    : "https://maps.app.goo.gl/ijpkUQdA8cPriaqR7";
?>
<section class="lokasi-kontak py-5" aria-labelledby="judul-lokasi-kontak" data-lokasi-kontak-page>
    <div class="container px-3">
        <header class="lokasi-kontak__header mx-auto mb-4 mb-md-4 text-center lokasi-kontak__reveal" data-lokasi-reveal style="--lokasi-delay: 0ms">
            <p class="lokasi-kontak__eyebrow text-uppercase mb-2">Laman Lokasi dan Kontak</p>
            <h1 id="judul-lokasi-kontak" class="mb-3">Lokasi Big Golf dan Form Hubungi Kami</h1>
            <p class="mb-0 text-secondary">
                Gunakan navigasi kartu di bawah untuk berpindah cepat antara informasi lokasi dan form kontak.
            </p>
        </header>

        <nav class="lokasi-kontak__nav mb-3 mb-md-4 lokasi-kontak__reveal" aria-label="Navigasi blok lokasi dan kontak" data-lokasi-reveal style="--lokasi-delay: 80ms">
            <a class="lokasi-kontak__nav-link is-active" href="#blok-lokasi" data-lokasi-nav>
                <i class="bi bi-geo-alt" aria-hidden="true"></i>
                <span>Lokasi</span>
            </a>
            <a class="lokasi-kontak__nav-link" href="#blok-kontak" data-lokasi-nav>
                <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                <span>Kontak</span>
            </a>
        </nav>

        <div class="lokasi-kontak__carousel lokasi-kontak__reveal" data-lokasi-reveal style="--lokasi-delay: 140ms">
            <article id="blok-lokasi" class="lokasi-kontak__kartu lokasi-kontak__kartu--lokasi is-active" aria-labelledby="judul-blok-lokasi" data-lokasi-card>
                <div class="lokasi-kontak__kartu-tag mb-2">
                    <i class="bi bi-geo-alt-fill" aria-hidden="true"></i>
                    <span>Kartu Lokasi</span>
                </div>
                <h2 id="judul-blok-lokasi" class="h4 mb-3">Lokasi</h2>
                <p class="mb-2 text-secondary">
                    Jl. Teuku Umar No.17, Karang Anyar, Kec. Sungai Kunjang, Kota Samarinda, Kalimantan Timur 75243
                </p>
                <p class="mb-3">
                    <strong>Jam operasional:</strong> Setiap hari pukul 07.00-18.00 WITA.
                </p>
                <p class="lokasi-kontak__walkin-note mb-3">
                    Big Golf melayani kunjungan secara <strong>walk-in</strong>. Silakan hubungi WhatsApp untuk pertanyaan sebelum datang.
                </p>
                <div class="lokasi-kontak__map-wrap mb-3">
                    <iframe
                        src="https://www.google.com/maps?q=-0.429733,117.171705&z=16&output=embed"
                        title="Peta lokasi Big Golf Driving Range"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen
                    ></iframe>
                </div>
                <a
                    class="btn btn-outline-success lokasi-kontak__btn-maps"
                    href="<?= htmlspecialchars(
                        $urlMaps,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    <i class="bi bi-map me-2" aria-hidden="true"></i>
                    Buka di Google Maps
                </a>
            </article>

            <article id="blok-kontak" class="lokasi-kontak__kartu lokasi-kontak__kartu--kontak" aria-labelledby="judul-blok-kontak" data-lokasi-card>
                <div class="lokasi-kontak__kartu-tag mb-2">
                    <i class="bi bi-chat-dots-fill" aria-hidden="true"></i>
                    <span>Kartu Kontak</span>
                </div>
                <h2 id="judul-blok-kontak" class="h4 mb-3">Hubungi Kami</h2>
                <p class="text-secondary small mb-2">
                    Field bertanda <span aria-hidden="true">*</span> wajib diisi. Setelah valid, Anda akan diarahkan ke WhatsApp.
                </p>
                <p class="text-secondary small mb-3">
                    Nomor tujuan: <strong>+62 821-2200-0928</strong>
                </p>
                <form method="post" action="/aksi_kirim_kontak.php" novalidate>
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(
                        $tokenCsrf,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>">
                    <div class="mb-3">
                        <label class="form-label" for="kontak-nama">Nama <span aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            class="form-control<?= isset($errorForm["nama"])
                                ? " is-invalid"
                                : "" ?>"
                            id="kontak-nama"
                            name="nama"
                            value="<?= htmlspecialchars(
                                $nilaiNama,
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?>"
                            maxlength="120"
                            required
                        >
                        <div class="form-text">Nama 2-120 karakter, tanpa emoji.</div>
                        <?php if (isset($errorForm["nama"])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars(
                                (string) $errorForm["nama"],
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="kontak-kontak">Email atau Telepon <span aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            class="form-control<?= isset($errorForm["kontak"])
                                ? " is-invalid"
                                : "" ?>"
                            id="kontak-kontak"
                            name="kontak"
                            value="<?= htmlspecialchars(
                                $nilaiKontak,
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?>"
                            maxlength="120"
                            required
                        >
                        <div class="form-text">Gunakan email aktif atau nomor telepon 8-16 digit.</div>
                        <?php if (isset($errorForm["kontak"])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars(
                                (string) $errorForm["kontak"],
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="kontak-preferensi">Preferensi Waktu Kunjungan</label>
                        <select class="form-select<?= isset(
                            $errorForm["preferensi_kunjungan"],
                        )
                            ? " is-invalid"
                            : "" ?>" id="kontak-preferensi" name="preferensi_kunjungan">
                            <?php
                            $opsiPreferensi = [
                                "" => "Pilih waktu (opsional)",
                                "Pagi" => "Pagi",
                                "Siang" => "Siang",
                                "Sore" => "Sore",
                                "Malam" => "Malam",
                            ];
                            foreach ($opsiPreferensi as $nilai => $label): ?>
                            <option value="<?= htmlspecialchars(
                                $nilai,
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?>"<?= $nilaiPreferensi === $nilai
    ? " selected"
    : "" ?>>
                                <?= htmlspecialchars(
                                    $label,
                                    ENT_QUOTES,
                                    "UTF-8",
                                ) ?>
                            </option>
                            <?php endforeach;
                            ?>
                        </select>
                        <?php if (isset($errorForm["preferensi_kunjungan"])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars(
                                (string) $errorForm["preferensi_kunjungan"],
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="kontak-pesan">Pesan <span aria-hidden="true">*</span></label>
                        <textarea
                            class="form-control<?= isset($errorForm["pesan"])
                                ? " is-invalid"
                                : "" ?>"
                            id="kontak-pesan"
                            name="pesan"
                            rows="5"
                            minlength="10"
                            maxlength="1000"
                            required
                        ><?= htmlspecialchars(
                            $nilaiPesan,
                            ENT_QUOTES,
                            "UTF-8",
                        ) ?></textarea>
                        <div class="form-text">Pesan 10-1000 karakter. Hindari karakter khusus seperti &lt; atau &gt;.</div>
                        <?php if (isset($errorForm["pesan"])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars(
                                (string) $errorForm["pesan"],
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?></div>
                        <?php endif; ?>
                    </div>
                    <button type="submit" class="btn btn-success lokasi-kontak__btn-kirim">
                        <i class="bi bi-whatsapp me-2" aria-hidden="true"></i>
                        Kirim via WhatsApp
                    </button>
                </form>
            </article>
        </div>
    </div>
</section>

<style>

#blok-lokasi,
#blok-kontak {
    scroll-margin-top: calc(var(--navbar-tinggi) + 1rem);
}
.lokasi-kontak__header {
    max-width: 760px;
}
.lokasi-kontak__eyebrow {
    letter-spacing: 0.08em;
    font-size: 0.75rem;
    color: var(--brand-primary);
}
.lokasi-kontak__reveal {
    opacity: 0;
    transform: translate3d(0, 18px, 0) scale(0.985);
    transition:
        opacity 560ms var(--ease-out),
        transform 560ms var(--ease-out);
    transition-delay: var(--lokasi-delay, 0ms);
}
.lokasi-kontak.is-inview .lokasi-kontak__reveal {
    opacity: 1;
    transform: translate3d(0, 0, 0) scale(1);
}
.lokasi-kontak__nav {
    display: inline-flex;
    justify-content: center;
    width: fit-content;
    max-width: 100%;
    margin-inline: auto;
    gap: 0.5rem;
    padding: 0.35rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.75);
    border: 1px solid rgba(20, 34, 26, 0.1);
    box-shadow: 0 8px 22px rgba(20, 34, 26, 0.08);
}
.lokasi-kontak__nav-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 0.38rem;
    min-height: 42px;
    min-width: 0;
    padding: 0.35rem 0.78rem;
    border-radius: 999px;
    font-size: 0.86rem;
    font-weight: 600;
    text-decoration: none;
    color: var(--text-secondary);
    border: 1px solid transparent;
    transition:
        color var(--dur-fast) var(--ease-out),
        background-color var(--dur-fast) var(--ease-out),
        border-color var(--dur-fast) var(--ease-out);
}
.lokasi-kontak__nav-link:hover {
    color: var(--brand-primary);
    background-color: rgba(45, 106, 79, 0.08);
}
.lokasi-kontak__nav-link.is-active {
    color: var(--text-primary);
    background-color: rgba(201, 162, 39, 0.2);
    border-color: rgba(20, 34, 26, 0.2);
}
.lokasi-kontak__nav-link:focus-visible {
    outline: 2px solid var(--accent-cta);
    outline-offset: 2px;
}
.lokasi-kontak__carousel {
    position: static;
    width: 100%;
    min-height: 0;
}
.lokasi-kontak__kartu {
    position: static;
    border-radius: 1rem;
    border: 1px solid rgba(20, 34, 26, 0.1);
    background: var(--bg-surface);
    padding: 1.15rem;
    box-shadow: 0 12px 30px rgba(20, 34, 26, 0.07);
    display: none;
}
.lokasi-kontak__kartu.is-active {
    display: block;
    animation: lokasi-kontak-card-in 340ms var(--ease-out) both;
}
@keyframes lokasi-kontak-card-in {
    from {
        opacity: 0;
        transform: translate3d(0, 14px, 0) scale(0.988);
    }
    to {
        opacity: 1;
        transform: translate3d(0, 0, 0) scale(1);
    }
}
.lokasi-kontak__kartu-tag {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--brand-primary);
}
.lokasi-kontak__walkin-note {
    border-left: 3px solid var(--accent-cta);
    background: rgba(201, 162, 39, 0.12);
    border-radius: 0.6rem;
    padding: 0.65rem 0.75rem;
    font-size: 0.9rem;
}
.lokasi-kontak__map-wrap {
    border-radius: 0.85rem;
    overflow: hidden;
    border: 1px solid rgba(20, 34, 26, 0.1);
}
.lokasi-kontak__map-wrap iframe {
    display: block;
    width: 100%;
    min-height: 320px;
    border: 0;
}
.lokasi-kontak .form-control:focus,
.lokasi-kontak .form-select:focus {
    border-color: var(--accent-cta);
    box-shadow: 0 0 0 0.2rem rgba(201, 162, 39, 0.2);
}
.lokasi-kontak__btn-kirim,
.lokasi-kontak__btn-maps {
    min-height: 44px;
}
@media (max-width: 991.98px) {
    .lokasi-kontak__carousel {
        min-height: 0;
    }
    .lokasi-kontak__map-wrap iframe {
        min-height: 280px;
    }
}
@media (max-width: 575.98px) {
    .lokasi-kontak__nav {
        gap: 0.35rem;
        padding: 0.28rem;
    }
    .lokasi-kontak__nav-link {
        font-size: 0.82rem;
        padding: 0.32rem 0.68rem;
    }
}
@media (prefers-reduced-motion: reduce) {
    .lokasi-kontak__reveal,
    .lokasi-kontak__nav-link {
        transition: none !important;
        animation: none !important;
    }
    .lokasi-kontak__reveal {
        opacity: 1;
        transform: none;
    }
    .lokasi-kontak__kartu {
        animation: none !important;
        transform: none !important;
    }
}
</style>

<script>
(function () {
    var root = document.querySelector('[data-lokasi-kontak-page]');
    if (!root) {
        return;
    }
    var revealNode = root.querySelector('[data-lokasi-reveal]');
    if (!revealNode || typeof IntersectionObserver === 'undefined') {
        root.classList.add('is-inview');
    } else {
        var observer = new IntersectionObserver(function (entries, obs) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }
                root.classList.add('is-inview');
                obs.unobserve(entry.target);
            });
        }, { threshold: 0.12 });
        observer.observe(revealNode);
    }

    var links = Array.prototype.slice.call(root.querySelectorAll('[data-lokasi-nav]'));
    var cards = Array.prototype.slice.call(root.querySelectorAll('[data-lokasi-card]'));
    if (!links.length || !cards.length) {
        return;
    }
    var aktifkanCard = function (id) {
        cards.forEach(function (card) {
            var aktif = card.id === id;
            card.classList.toggle('is-active', aktif);
            card.setAttribute('aria-hidden', aktif ? 'false' : 'true');
        });
    };
    var setActive = function (id, fromHash) {
        links.forEach(function (link) {
            var href = link.getAttribute('href') || '';
            link.classList.toggle('is-active', href === '#' + id);
        });
        aktifkanCard(id);
        if (fromHash) {
            var target = document.getElementById(id);
            if (target) {
                var reduceMotion = false;
                try {
                    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                } catch (e) {}
                target.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'start' });
            }
        }
    };

    var applyFromHash = function () {
        var hash = window.location.hash ? window.location.hash.replace('#', '') : '';
        var idValid = hash === 'blok-lokasi' || hash === 'blok-kontak';
        if (!hash || !idValid) {
            setActive('blok-lokasi', false);
            return;
        }
        setActive(hash, true);
    };
    links.forEach(function (link) {
        link.addEventListener('click', function (event) {
            var href = link.getAttribute('href') || '';
            if (href !== '#blok-lokasi' && href !== '#blok-kontak') {
                return;
            }
            event.preventDefault();
            if (window.location.hash !== href) {
                history.pushState(null, '', href);
            }
            applyFromHash();
        });
    });
    window.addEventListener('hashchange', applyFromHash);
    applyFromHash();
})();
</script>

