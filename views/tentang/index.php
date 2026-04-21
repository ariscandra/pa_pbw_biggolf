<?php
declare(strict_types=1) ?>
<section class="tentang py-5" aria-labelledby="judul-tentang">
    <div class="container px-3">
        <header class="tentang__header mx-auto mb-4 mb-md-5" data-tentang-reveal="header">
            <p class="tentang__eyebrow text-uppercase mb-2">History</p>
            <h1 id="judul-tentang" class="mb-3">Big Golf Samarinda: Dari Tonggak 1993, Tetap Relevan hingga Hari Ini</h1>
            <p class="mb-0 text-secondary">
                Sejak berdiri pada 1993, Big Golf menjadi bagian penting perjalanan golf di Samarinda sebagai driving range pertama di kota ini.
                Hingga hari ini, Big Golf tetap hadir sebagai ruang latihan yang aman, terarah, dan nyaman untuk pemain pemula maupun rutin.
            </p>
        </header>

        <div class="tentang__timeline-wrap tentang__grid">
            <nav class="tentang__timeline" aria-label="Timeline sejarah Big Golf" data-tentang-reveal="timeline">
                <button
                    type="button"
                    class="tentang__node is-aktif"
                    data-tentang-node="1993"
                    aria-pressed="true"
                    aria-controls="panel-1993"
                >
                    <span class="tentang__dot" aria-hidden="true"></span>
                    <span class="tentang__tahun">1993</span>
                    <span class="tentang__label">Peresmian</span>
                </button>
                <button
                    type="button"
                    class="tentang__node"
                    data-tentang-node="2025"
                    aria-pressed="false"
                    aria-controls="panel-2025"
                >
                    <span class="tentang__dot" aria-hidden="true"></span>
                    <span class="tentang__tahun">2025</span>
                    <span class="tentang__label">Penguatan Layanan</span>
                </button>
            </nav>

            <article class="tentang__panel is-aktif" id="panel-1993" data-tentang-panel="1993" data-tentang-reveal="panel">
                <h2 class="h4 mb-3">1993: Titik Awal Big Golf</h2>
                <p>
                    Pada 1993, Big Golf resmi berdiri dan diresmikan oleh gubernur. Momen ini menandai hadirnya
                    driving range pertama di Samarinda, sekaligus membuka akses latihan golf yang lebih dekat bagi masyarakat setempat.
                </p>
                <ul class="tentang__poin mb-3">
                    <li>Menjadi driving range pertama di Samarinda.</li>
                    <li>Menjadi tonggak awal ekosistem latihan golf lokal.</li>
                </ul>
                <figure class="tentang__gambar mb-0">
                    <img
                        src="/tentang-aset.php?f=tentang_plakat.png"
                        alt="Plakat peresmian Big Golf Driving Range"
                        width="1200"
                        height="675"
                        loading="lazy"
                        decoding="async"
                    >
                </figure>
            </article>

            <article class="tentang__panel" id="panel-2025" data-tentang-panel="2025" hidden>
                <h2 class="h4 mb-3">2025: Operasional Lebih Tertata</h2>
                <p>
                    Memasuki 2025, Big Golf beroperasi dengan 10 bay aktif dan tetap melayani hingga malam hari
                    dengan dukungan lampu penerangan. Karena berada di area pemukiman, setiap sesi wajib didampingi
                    caddy untuk menjaga arah pukulan tetap aman.
                </p>
                <ul class="tentang__poin mb-3">
                    <li>Buka hingga malam hari dengan pencahayaan yang memadai.</li>
                    <li>Berfungsi sebagai tempat latihan sebelum bermain di lapangan Tanah Merah.</li>
                </ul>
                <figure class="tentang__gambar mb-0">
                    <img
                        src="/galeri-aset.php?f=galeri-12.png"
                        alt="Area depan lokasi Big Golf terkini"
                        width="1200"
                        height="675"
                        loading="lazy"
                        decoding="async"
                    >
                </figure>
            </article>
        </div>
    </div>
</section>

<style>
.tentang__header {
    max-width: 760px;
}
.tentang__eyebrow {
    letter-spacing: 0.08em;
    font-size: 0.75rem;
    color: var(--brand-primary);
}
.tentang__timeline-wrap {
    max-width: 860px;
    margin-inline: auto;
}
.tentang__grid {
    display: grid;
    gap: 1.25rem;
}
.tentang__timeline {
    --dot-size: 12px;
    --dot-ring: 5px;
    --dot-left: 0.35rem;
    --node-pad-left: 2.1rem;
    --line-x: calc(var(--dot-left) + (var(--dot-size) / 2));
    --line-start: 0.95rem;
    --line-end: 0.95rem;
    position: relative;
    display: flex;
    gap: 0.85rem;
    margin-bottom: 0.25rem;
}
.tentang__timeline::before {
    content: "";
    position: absolute;
    left: var(--line-x);
    top: var(--line-start);
    bottom: var(--line-end);
    width: 2px;
    background: rgba(27, 67, 50, 0.2);
}
.tentang__timeline::after {
    content: "";
    position: absolute;
    left: var(--line-x);
    top: var(--line-start);
    width: 2px;
    height: calc(var(--tentang-progress, 0) * 1%);
    background: var(--brand-primary);
    transition: height 280ms cubic-bezier(0.33, 1, 0.68, 1), width 280ms cubic-bezier(0.33, 1, 0.68, 1);
}
.tentang__node {
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    border: 0;
    background: transparent;
    border-radius: 0.5rem;
    padding: 0.4rem 0.5rem 0.4rem var(--node-pad-left);
    text-align: left;
    min-height: 44px;
    transition: transform 200ms cubic-bezier(0.2, 0.8, 0.2, 1), color 200ms cubic-bezier(0.2, 0.8, 0.2, 1);
    z-index: 1;
}
.tentang__dot {
    position: absolute;
    left: var(--dot-left);
    top: 0.67rem;
    width: var(--dot-size);
    height: var(--dot-size);
    border-radius: 999px;
    background: rgba(27, 67, 50, 0.36);
    box-shadow: 0 0 0 var(--dot-ring) rgba(201, 212, 204, 0.45);
    transition: background-color 200ms cubic-bezier(0.2, 0.8, 0.2, 1), box-shadow 200ms cubic-bezier(0.2, 0.8, 0.2, 1), transform 200ms cubic-bezier(0.2, 0.8, 0.2, 1);
}
.tentang__node:hover {
    transform: translateY(-1px);
}
.tentang__node:focus-visible {
    outline: 3px solid var(--accent-cta);
    outline-offset: 3px;
}
.tentang__node.is-aktif {
    color: var(--brand-primary);
}
.tentang__node.is-aktif .tentang__dot {
    background: var(--brand-primary);
    box-shadow: 0 0 0 5px rgba(27, 67, 50, 0.18);
    transform: scale(1.05);
    animation: tentangDotPulse 420ms cubic-bezier(0.22, 1, 0.36, 1);
}
.tentang__tahun {
    display: block;
    font-weight: 700;
    font-size: 1.05rem;
    color: var(--text-primary);
}
.tentang__label {
    display: block;
    font-size: 0.85rem;
    color: var(--text-secondary);
}
.tentang__panel {
    background: var(--bg-surface);
    border: 1px solid rgba(20, 34, 26, 0.1);
    border-radius: 1rem;
    padding: 1.05rem;
    opacity: 0;
    transform: translateY(10px);
    box-shadow: 0 10px 22px rgba(20, 34, 26, 0.06);
    transition: opacity 280ms cubic-bezier(0.22, 1, 0.36, 1), transform 280ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 280ms cubic-bezier(0.22, 1, 0.36, 1);
    will-change: opacity, transform;
}
.tentang__panel.is-aktif {
    opacity: 1;
    transform: translateY(0);
    box-shadow: 0 14px 32px rgba(20, 34, 26, 0.1);
}
.tentang__panel.is-entering {
    opacity: 0;
    transform: translateY(8px);
}
.tentang__panel.is-leaving {
    transition-duration: 180ms;
    transition-timing-function: cubic-bezier(0.4, 0, 1, 1);
    opacity: 0;
    transform: translateY(6px);
}
.tentang__poin {
    margin: 0;
    padding-left: 1.15rem;
}
.tentang__gambar {
    margin-top: 0.75rem;
    overflow: hidden;
    border-radius: 0.75rem;
    border: 1px solid rgba(20, 34, 26, 0.08);
}
.tentang__gambar img {
    width: 100%;
    height: auto;
    display: block;
    transform: scale(1.02);
    transition: transform 520ms ease-out;
}
.tentang.is-ready .tentang__panel.is-aktif .tentang__gambar img {
    transform: scale(1);
}
.tentang [data-tentang-reveal] {
    opacity: 0;
    transform: translateY(14px);
}
.tentang.is-ready [data-tentang-reveal="header"] {
    opacity: 1;
    transform: translateY(0);
    transition: opacity 420ms cubic-bezier(0.22, 1, 0.36, 1) 60ms, transform 420ms cubic-bezier(0.22, 1, 0.36, 1) 60ms;
}
.tentang.is-ready [data-tentang-reveal="timeline"] {
    opacity: 1;
    transform: translateY(0);
    transition: opacity 360ms cubic-bezier(0.22, 1, 0.36, 1) 120ms, transform 360ms cubic-bezier(0.22, 1, 0.36, 1) 120ms;
}
.tentang.is-ready [data-tentang-reveal="panel"] {
    opacity: 1;
    transform: translateY(0);
    transition: opacity 460ms cubic-bezier(0.16, 1, 0.3, 1) 180ms, transform 460ms cubic-bezier(0.16, 1, 0.3, 1) 180ms;
}
.tentang.is-ready .tentang__node:nth-child(1) {
    animation: tentangNodeIn 300ms cubic-bezier(0.22, 1, 0.36, 1) 120ms both;
}
.tentang.is-ready .tentang__node:nth-child(2) {
    animation: tentangNodeIn 300ms cubic-bezier(0.22, 1, 0.36, 1) 180ms both;
}
@keyframes tentangNodeIn {
    from {
        opacity: 0;
        transform: translateY(8px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
@keyframes tentangDotPulse {
    0% { transform: scale(1); }
    60% { transform: scale(1.12); }
    100% { transform: scale(1.05); }
}
@media (max-width: 991.98px) {
    .tentang__grid {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }
    .tentang__timeline {
        --line-y: calc(0.05rem + (var(--dot-size) / 2));
        display: grid !important;
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        grid-auto-flow: column;
        align-items: start;
        gap: 0.65rem;
        padding: 1.45rem 0 0.5rem;
        overflow: visible;
        margin-bottom: 0.65rem;
    }
    .tentang__timeline::before,
    .tentang__timeline::after {
        top: var(--line-y);
        left: var(--line-start-x, 0px);
        right: auto;
        height: 2px;
        width: var(--line-full-width, 0px);
        border-radius: 999px;
    }
    .tentang__timeline::after {
        width: calc(var(--line-full-width, 0px) * (var(--tentang-progress, 0) / 100));
    }
    .tentang__node {
        min-width: 0;
        width: 100%;
        align-items: center;
        text-align: center;
        padding: 0.95rem 0.4rem 0.15rem;
    }
    .tentang__label {
        font-size: 0.8rem;
    }
    .tentang__panel,
    .tentang__panel h2,
    .tentang__panel p,
    .tentang__panel li {
        width: 100%;
        word-break: normal;
        overflow-wrap: normal;
        hyphens: none;
    }
    .tentang__dot {
        left: 50%;
        top: 0;
        transform: translateX(-50%);
        box-shadow: 0 0 0 4px rgba(201, 212, 204, 0.4);
    }
    .tentang__node.is-aktif .tentang__dot {
        transform: translateX(-50%) scale(1.05);
    }
}
@media (min-width: 992px) {
    .tentang__grid {
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 2rem;
        align-items: stretch;
    }
    .tentang__timeline {
        flex-direction: column;
        justify-content: space-between;
        height: 100%;
        align-self: stretch;
        margin: 0;
        gap: 1.25rem;
    }
    .tentang__timeline::before {
        top: calc(0.67rem + (var(--dot-size) / 2));
        bottom: calc(0.67rem + (var(--dot-size) / 2));
    }
    .tentang__timeline::after {
        top: calc(0.67rem + (var(--dot-size) / 2));
    }
}
@media (prefers-reduced-motion: reduce) {
    .tentang *,
    .tentang *::before,
    .tentang *::after {
        animation: none !important;
        transition-duration: 1ms !important;
    }
}
</style>

<script>
(function () {
  var root = document.querySelector('.tentang');
  var nodes = Array.prototype.slice.call(document.querySelectorAll('[data-tentang-node]'));
  var panels = Array.prototype.slice.call(document.querySelectorAll('[data-tentang-panel]'));
  var timeline = document.querySelector('.tentang__timeline');
  var reduceMotion = false;
  try {
    reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  } catch (e) {}

  if (!root || !nodes.length || !panels.length || !timeline) {
    return;
  }

  window.requestAnimationFrame(function () {
    root.classList.add('is-ready');
  });

  var updateProgress = function (tahun) {
    var index = nodes.findIndex(function (node) {
      return node.getAttribute('data-tentang-node') === tahun;
    });
    var pembagi = Math.max(nodes.length - 1, 1);
    var progress = index < 0 ? 0 : (index / pembagi) * 100;
    timeline.style.setProperty('--tentang-progress', String(progress));
  };

  var syncTimelineLine = function () {
    var isMobile = false;
    try {
      isMobile = window.matchMedia('(max-width: 991.98px)').matches;
    } catch (e) {}
    if (!isMobile) {
      timeline.style.removeProperty('--line-start-x');
      timeline.style.removeProperty('--line-full-width');
      timeline.style.removeProperty('--line-y');
      return;
    }
    var dots = timeline.querySelectorAll('.tentang__dot');
    if (!dots || dots.length < 2) {
      return;
    }
    var first = dots[0].getBoundingClientRect();
    var last = dots[dots.length - 1].getBoundingClientRect();
    var host = timeline.getBoundingClientRect();
    var startX = (first.left + (first.width / 2)) - host.left;
    var endX = (last.left + (last.width / 2)) - host.left;
    var width = Math.max(endX - startX, 0);
    var y = (first.top + (first.height / 2)) - host.top;
    timeline.style.setProperty('--line-start-x', startX + 'px');
    timeline.style.setProperty('--line-full-width', width + 'px');
    timeline.style.setProperty('--line-y', y + 'px');
  };

  var aktifkan = function (tahun) {
    var panelAktif = panels.find(function (panel) {
      return panel.classList.contains('is-aktif');
    });
    var panelTujuan = panels.find(function (panel) {
      return panel.getAttribute('data-tentang-panel') === tahun;
    });
    if (!panelTujuan || panelTujuan === panelAktif) {
      updateProgress(tahun);
      return;
    }

    nodes.forEach(function (node) {
      var aktif = node.getAttribute('data-tentang-node') === tahun;
      node.classList.toggle('is-aktif', aktif);
      node.setAttribute('aria-pressed', aktif ? 'true' : 'false');
    });

    updateProgress(tahun);

    if (reduceMotion || !panelAktif) {
      panels.forEach(function (panel) {
        var aktif = panel === panelTujuan;
        panel.hidden = !aktif;
        panel.classList.toggle('is-aktif', aktif);
        panel.classList.remove('is-leaving', 'is-entering');
      });
      syncTimelineLine();
      panelTujuan.scrollIntoView({
        behavior: reduceMotion ? 'auto' : 'smooth',
        block: 'nearest'
      });
      return;
    }

    panelAktif.classList.add('is-leaving');
    var swapSelesai = false;
    var selesaikanSwap = function () {
      if (swapSelesai) {
        return;
      }
      swapSelesai = true;
      panelAktif.classList.remove('is-aktif', 'is-leaving');
      panelAktif.hidden = true;
      panelTujuan.hidden = false;
      panelTujuan.classList.add('is-entering');
      window.requestAnimationFrame(function () {
        panelTujuan.classList.remove('is-entering');
        panelTujuan.classList.add('is-aktif');
      });
      syncTimelineLine();
      panelTujuan.scrollIntoView({
        behavior: 'smooth',
        block: 'nearest'
      });
    };
    panelAktif.addEventListener('transitionend', selesaikanSwap, { once: true });
    window.setTimeout(selesaikanSwap, 220);
  };

  updateProgress('1993');
  syncTimelineLine();
  window.addEventListener('resize', syncTimelineLine);
  window.addEventListener('orientationchange', syncTimelineLine);
  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(syncTimelineLine);
  }

  nodes.forEach(function (node) {
    node.addEventListener('click', function () {
      aktifkan(node.getAttribute('data-tentang-node') || '');
    });
    node.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
        event.preventDefault();
        var idx = nodes.indexOf(node);
        var next = nodes[(idx + 1) % nodes.length];
        next.focus();
        aktifkan(next.getAttribute('data-tentang-node') || '');
      }
      if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
        event.preventDefault();
        var idxPrev = nodes.indexOf(node);
        var prev = nodes[(idxPrev - 1 + nodes.length) % nodes.length];
        prev.focus();
        aktifkan(prev.getAttribute('data-tentang-node') || '');
      }
    });
  });
})();
</script>

