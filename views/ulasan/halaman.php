<?php
declare(strict_types=1);
$items = is_array($data["ulasan_items"] ?? null) ? $data["ulasan_items"] : [];
$ringkasan = is_array($data["ulasan_ringkasan"] ?? null)
    ? $data["ulasan_ringkasan"]
    : [];
$distribusi = is_array($data["ulasan_distribusi_bintang"] ?? null)
    ? $data["ulasan_distribusi_bintang"]
    : [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$filterAktif = is_array($data["ulasan_filter_aktif"] ?? null)
    ? $data["ulasan_filter_aktif"]
    : ["tag" => null, "sort" => "terbaru", "paket" => null];
$paginasi = is_array($data["ulasan_paginasi"] ?? null)
    ? $data["ulasan_paginasi"]
    : ["halaman" => 1, "per_halaman" => 6, "total" => 0, "total_halaman" => 1];
$voteCsrf = (string) ($data["ulasan_vote_csrf"] ?? "");
$votePilihan = is_array($data["ulasan_vote_pilihan"] ?? null)
    ? $data["ulasan_vote_pilihan"]
    : [];
$kirimCsrf = (string) ($data["ulasan_kirim_csrf"] ?? "");
$ulasanFormError = is_array($data["ulasan_form_error"] ?? null)
    ? $data["ulasan_form_error"]
    : [];
$ulasanFormInputLama = is_array($data["ulasan_form_input_lama"] ?? null)
    ? $data["ulasan_form_input_lama"]
    : [];
$ulasanBukaModal = (bool) ($data["ulasan_buka_modal"] ?? false);
$kesalahanBasisData = (bool) ($data["ulasan_kesalahan_basis_data"] ?? false);
$tagPilihan = is_string($filterAktif["tag"] ?? null)
    ? $filterAktif["tag"]
    : null;
$sortPilihan = is_string($filterAktif["sort"] ?? null)
    ? $filterAktif["sort"]
    : "terbaru";
$paketPilihan = is_string($filterAktif["paket"] ?? null)
    ? $filterAktif["paket"]
    : null;
$halamanSaatIni = max(1, (int) ($paginasi["halaman"] ?? 1));
$totalHalaman = max(1, (int) ($paginasi["total_halaman"] ?? 1));
$totalUlasan = (int) ($ringkasan["total_ulasan"] ?? 0);
$opsiTag = ["Pemula", "Rutin", "Kunjungan Pertama", "Olahraga Malam"];
$opsiSort = [
    "terbaru" => "Terbaru",
    "tertinggi" => "Tertinggi",
    "terendah" => "Terendah",
];
$opsiPaket = ["Reguler", "Kecil"];
$buatUrl = static function (array $parameter) use (
    $tagPilihan,
    $sortPilihan,
    $paketPilihan,
): string {
    $dasar = [
        "tag" => $tagPilihan,
        "sort" => $sortPilihan,
        "paket" => $paketPilihan,
    ];
    foreach ($parameter as $k => $v) {
        $dasar[$k] = $v;
    }
    $kueri = [];
    foreach ($dasar as $k => $v) {
        if ($v === null || $v === "" || $v === "semua") {
            continue;
        }
        $kueri[$k] = (string) $v;
    }
    return "/ulasan" . ($kueri !== [] ? "?" . http_build_query($kueri) : "");
};
$stars = static fn(float $v): int => max(0, min(5, (int) round($v)));
$redirectVote = $buatUrl(["page" => $halamanSaatIni]);
$maksDistribusi = max(
    1,
    max(array_map(static fn($nilai): int => (int) $nilai, $distribusi)),
);
?>
<section class="ulasan-laman py-5" aria-labelledby="judul-ulasan-laman">
  <div class="container px-3">
    <header class="ulasan-laman__header text-center mb-4 mb-lg-5" data-ulasan-animate>
      <p class="ulasan-laman__eyebrow mb-2">Big Golf Driving Range</p>
      <h1 id="judul-ulasan-laman" class="mb-3">Ulasan Pengunjung</h1>
      <p class="ulasan-laman__intro mb-0">Ulasan publik yang sudah disetujui, lengkap dengan ringkasan kualitas per aspek.</p>
    </header>

    <section class="ulasan-laman__ringkas-grid mb-4 mb-lg-5" data-ulasan-animate>
      <div class="ulasan-laman__ringkasan card shadow-sm border-0 h-100">
        <div class="card-body p-3 p-lg-4">
          <div class="ulasan-laman__agregat-head mb-3">
            <div>
              <p class="text-uppercase small fw-semibold text-secondary mb-1">Skor agregat</p>
              <p class="ulasan-laman__agregat-skor mb-1"><?= number_format(
                  (float) ($ringkasan["avg_rating_total"] ?? 0),
                  2,
                  ",",
                  ".",
              ) ?></p>
              <p class="mb-1 text-warning ulasan-laman__agregat-bintang">
                <?php for ($i = 1; $i <= 5; $i++): ?>
                  <i class="bi <?= $i <=
                  $stars((float) ($ringkasan["avg_rating_total"] ?? 0))
                      ? "bi-star-fill"
                      : "bi-star" ?>"></i>
                <?php endfor; ?>
              </p>
              <p class="mb-0 text-secondary small"><?= $totalUlasan ?> ulasan disetujui</p>
            </div>
            <span class="ulasan-laman__agregat-badge"><?= $totalUlasan ?> Ulasan</span>
          </div>
          <div class="ulasan-laman__distribusi mb-3">
            <?php for ($rating = 5; $rating >= 1; $rating--): ?>
              <?php
              $jumlah = (int) ($distribusi[$rating] ?? 0);
              $persen = (int) round(($jumlah / $maksDistribusi) * 100);
              ?>
              <div class="ulasan-laman__distribusi-item">
                <span class="ulasan-laman__distribusi-label"><?= $rating ?>★</span>
                <span class="ulasan-laman__distribusi-track">
                  <span class="ulasan-laman__distribusi-fill" style="width: <?= $persen ?>%"></span>
                </span>
                <span class="ulasan-laman__distribusi-jumlah"><?= $jumlah ?></span>
              </div>
            <?php endfor; ?>
          </div>
          <div class="row g-2">
            <div class="col-6 col-lg-3"><div class="ulasan-laman__aspek"><span class="ulasan-laman__aspek-label">Kebersihan</span><strong><?= number_format(
                (float) ($ringkasan["avg_rating_kebersihan"] ?? 0),
                2,
                ",",
                ".",
            ) ?></strong></div></div>
            <div class="col-6 col-lg-3"><div class="ulasan-laman__aspek"><span class="ulasan-laman__aspek-label">Kenyamanan Bay</span><strong><?= number_format(
                (float) ($ringkasan["avg_rating_kenyamanan_bay"] ?? 0),
                2,
                ",",
                ".",
            ) ?></strong></div></div>
            <div class="col-6 col-lg-3"><div class="ulasan-laman__aspek"><span class="ulasan-laman__aspek-label">Kualitas Caddy</span><strong><?= number_format(
                (float) ($ringkasan["avg_rating_kualitas_caddy"] ?? 0),
                2,
                ",",
                ".",
            ) ?></strong></div></div>
            <div class="col-6 col-lg-3"><div class="ulasan-laman__aspek"><span class="ulasan-laman__aspek-label">Harga</span><strong><?= number_format(
                (float) ($ringkasan["avg_rating_harga"] ?? 0),
                2,
                ",",
                ".",
            ) ?></strong></div></div>
          </div>
          <div class="ulasan-laman__agregat-ket mt-2">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span>Data dihitung dari ulasan yang lolos moderasi.</span>
          </div>
        </div>
      </div>

      <aside class="ulasan-laman__kontrol">
        <form method="get" action="/ulasan" class="row g-2 align-items-end" data-ulasan-auto-submit>
          <div class="col-12">
            <label class="form-label fw-semibold mb-1">Filter Tag</label>
            <div class="ulasan-laman__chip-wrap">
              <a href="<?= htmlspecialchars(
                  $buatUrl(["tag" => null, "page" => 1]),
                  ENT_QUOTES,
                  "UTF-8",
              ) ?>" class="ulasan-laman__chip<?= $tagPilihan === null
    ? " aktif"
    : "" ?>">Semua</a>
              <?php foreach ($opsiTag as $tag): ?>
                <a href="<?= htmlspecialchars(
                    $buatUrl(["tag" => $tag, "page" => 1]),
                    ENT_QUOTES,
                    "UTF-8",
                ) ?>" class="ulasan-laman__chip<?= $tagPilihan === $tag
    ? " aktif"
    : "" ?>"><?= htmlspecialchars($tag, ENT_QUOTES, "UTF-8") ?></a>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="col-12">
            <label for="ulasan-sort" class="form-label fw-semibold mb-1">Urutkan</label>
            <select id="ulasan-sort" name="sort" class="form-select" data-auto-submit-field>
              <?php foreach ($opsiSort as $k => $l): ?>
                <option value="<?= htmlspecialchars(
                    $k,
                    ENT_QUOTES,
                    "UTF-8",
                ) ?>"<?= $sortPilihan === $k
    ? " selected"
    : "" ?>><?= htmlspecialchars($l, ENT_QUOTES, "UTF-8") ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-12">
            <label for="ulasan-paket" class="form-label fw-semibold mb-1">Paket</label>
            <select id="ulasan-paket" name="paket" class="form-select" data-auto-submit-field>
              <option value="semua"<?= $paketPilihan === null
                  ? " selected"
                  : "" ?>>Semua Paket</option>
              <?php foreach ($opsiPaket as $paket): ?>
                <option value="<?= htmlspecialchars(
                    $paket,
                    ENT_QUOTES,
                    "UTF-8",
                ) ?>"<?= $paketPilihan === $paket
    ? " selected"
    : "" ?>><?= htmlspecialchars($paket, ENT_QUOTES, "UTF-8") ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <?php if ($tagPilihan !== null): ?>
            <input type="hidden" name="tag" value="<?= htmlspecialchars(
                $tagPilihan,
                ENT_QUOTES,
                "UTF-8",
            ) ?>">
          <?php endif; ?>
          <input type="hidden" name="page" value="1">
        </form>
      </aside>
    </section>

    <div class="ulasan-laman__aksi mb-4 mb-lg-5" data-ulasan-animate>
      <button
        type="button"
        class="ulasan-laman__btn-tulis-pill"
        data-ulasan-open-modal
        data-ulasan-modal-target="modalTulisUlasanShared"
        data-ulasan-redirect="/ulasan"
      >
        <i class="bi bi-pencil-square" aria-hidden="true"></i>
        <span>Tulis Ulasan</span>
      </button>
    </div>

    <?php if ($items === []): ?>
      <?php if ($kesalahanBasisData): ?>
        <p class="alert alert-danger mb-0" data-ulasan-animate>Koneksi basis data ulasan sedang bermasalah. Cek kembali konfigurasi host, nama basis data, pengguna, dan kata sandi pada file <code>.env</code>.</p>
      <?php else: ?>
        <p class="alert alert-warning mb-0" data-ulasan-animate>Belum ada ulasan berstatus disetujui untuk ditampilkan.</p>
      <?php endif; ?>
    <?php else: ?>
      <div class="row g-3 g-lg-3">
        <?php foreach ($items as $item): ?>
          <?php
          $id = (int) ($item["id"] ?? 0);
          $pilih = (string) ($votePilihan[(string) $id] ?? "");
          ?>
          <article class="col-12 col-lg-6" data-ulasan-animate="card">
            <div class="ulasan-laman__kartu card border-0 shadow-sm h-100">
              <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                  <h2 class="h6 mb-0"><?= htmlspecialchars(
                      (string) ($item["nama_pengulas"] ?? "Pengunjung"),
                      ENT_QUOTES,
                      "UTF-8",
                  ) ?></h2>
                  <span class="ulasan-laman__tanggal"><?= htmlspecialchars(
                      date(
                          "d M Y",
                          strtotime((string) ($item["dibuat_pada"] ?? "now")),
                      ),
                      ENT_QUOTES,
                      "UTF-8",
                  ) ?></span>
                </div>
                <div class="ulasan-laman__meta-row mb-2">
                  <span class="ulasan-laman__meta-pill"><?= htmlspecialchars(
                      (string) ($item["paket"] ?? "Reguler"),
                      ENT_QUOTES,
                      "UTF-8",
                  ) ?></span>
                  <span class="ulasan-laman__meta-pill"><?= htmlspecialchars(
                      (string) ($item["tag_kunjungan"] ?? "Umum"),
                      ENT_QUOTES,
                      "UTF-8",
                  ) ?></span>
                  <?php if ((int) ($item["terverifikasi"] ?? 0) === 1): ?>
                    <span class="ulasan-laman__meta-pill ulasan-laman__meta-pill--ok"><i class="bi bi-patch-check-fill" aria-hidden="true"></i>Terverifikasi</span>
                  <?php endif; ?>
                </div>
                <p class="mb-2 text-warning ulasan-laman__card-star">
                  <?php for ($i = 1; $i <= 5; $i++): ?>
                    <i class="bi <?= $i <=
                    $stars((float) ($item["rating_total"] ?? 0))
                        ? "bi-star-fill"
                        : "bi-star" ?>"></i>
                  <?php endfor; ?>
                </p>
                <div class="ulasan-laman__rating-aspek mb-2">
                  <span>Kebersihan <strong><?= (int) ($item[
                      "rating_kebersihan"
                  ] ?? 0) ?>/5</strong></span>
                  <span>Kenyamanan <strong><?= (int) ($item[
                      "rating_kenyamanan_bay"
                  ] ?? 0) ?>/5</strong></span>
                  <span>Caddy <strong><?= (int) ($item[
                      "rating_kualitas_caddy"
                  ] ?? 0) ?>/5</strong></span>
                  <span>Harga <strong><?= (int) ($item["rating_harga"] ??
                      0) ?>/5</strong></span>
                </div>
                <p class="ulasan-laman__isi mb-2"><?= nl2br(
                    htmlspecialchars(
                        (string) ($item["isi_ulasan"] ?? ""),
                        ENT_QUOTES,
                        "UTF-8",
                    ),
                ) ?></p>
                <div class="ulasan-laman__vote">
                  <form method="post" action="/ulasan/vote" class="d-inline">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(
                        $voteCsrf,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>">
                    <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                    <input type="hidden" name="jenis_vote" value="up">
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(
                        $redirectVote,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>">
                    <button
                      type="submit"
                      class="ulasan-laman__vote-btn<?= $pilih === "up"
                          ? " is-pressed is-up"
                          : "" ?>"
                      aria-pressed="<?= $pilih === "up" ? "true" : "false" ?>"
                    >
                      <i class="bi bi-hand-thumbs-up"></i>
                      <span><?= (int) ($item["jumlah_suka"] ?? 0) ?></span>
                    </button>
                  </form>
                  <form method="post" action="/ulasan/vote" class="d-inline">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars(
                        $voteCsrf,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>">
                    <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                    <input type="hidden" name="jenis_vote" value="down">
                    <input type="hidden" name="redirect" value="<?= htmlspecialchars(
                        $redirectVote,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>">
                    <button
                      type="submit"
                      class="ulasan-laman__vote-btn<?= $pilih === "down"
                          ? " is-pressed is-down"
                          : "" ?>"
                      aria-pressed="<?= $pilih === "down" ? "true" : "false" ?>"
                    >
                      <i class="bi bi-hand-thumbs-down"></i>
                      <span><?= (int) ($item["jumlah_tidak_suka"] ??
                          0) ?></span>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if ($totalHalaman > 1): ?>
      <nav class="ulasan-laman__paginasi mt-4" aria-label="Paginasi ulasan" data-ulasan-animate>
        <ul class="pagination justify-content-center mb-0">
          <li class="page-item<?= $halamanSaatIni <= 1 ? " disabled" : "" ?>">
            <a class="page-link" href="<?= htmlspecialchars(
                $buatUrl(["page" => max(1, $halamanSaatIni - 1)]),
                ENT_QUOTES,
                "UTF-8",
            ) ?>">Sebelumnya</a>
          </li>
          <?php for ($hal = 1; $hal <= $totalHalaman; $hal++): ?>
            <li class="page-item<?= $hal === $halamanSaatIni
                ? " active"
                : "" ?>">
              <a class="page-link" href="<?= htmlspecialchars(
                  $buatUrl(["page" => $hal]),
                  ENT_QUOTES,
                  "UTF-8",
              ) ?>"<?= $hal === $halamanSaatIni
    ? ' aria-current="page"'
    : "" ?>><?= $hal ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item<?= $halamanSaatIni >= $totalHalaman
              ? " disabled"
              : "" ?>">
            <a class="page-link" href="<?= htmlspecialchars(
                $buatUrl(["page" => min($totalHalaman, $halamanSaatIni + 1)]),
                ENT_QUOTES,
                "UTF-8",
            ) ?>">Berikutnya</a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>
  </div>
</section>

<?php
$ulasanModalId = "modalTulisUlasanShared";
$ulasanModalTitleId = "judul-modal-tulis-ulasan-shared";
$ulasanModalRedirect = "/ulasan";
$ulasanKirimCsrf = $kirimCsrf;
$ulasanFormErrorState = $ulasanFormError;
$ulasanFormInputLamaState = $ulasanFormInputLama;
$ulasanAutoOpenModal = $ulasanBukaModal;
require BASE_PATH . "/views/partials/ulasan/modal_tulis.php";
?>

<script>
(function () {
  document.querySelectorAll('[data-ulasan-auto-submit] [data-auto-submit-field]').forEach(function (field) {
    field.addEventListener('change', function () {
      field.form.submit();
    });
  });

  var animNodes = document.querySelectorAll('[data-ulasan-animate], [data-ulasan-animate="card"]');
  if (!animNodes.length) {
    return;
  }
  animNodes.forEach(function (node, index) {
    if (node.getAttribute('data-ulasan-animate') === 'card') {
      node.style.setProperty('--ulasan-stagger', String(index));
    }
  });
  if (!('IntersectionObserver' in window)) {
    animNodes.forEach(function (node) { node.classList.add('is-in'); });
    return;
  }
  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-in');
        io.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -10% 0px' });
  animNodes.forEach(function (node) { io.observe(node); });
})();
</script>

