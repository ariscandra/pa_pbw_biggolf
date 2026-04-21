<?php
declare(strict_types=1);
$ulasanModalId =
    isset($ulasanModalId) && is_string($ulasanModalId) && $ulasanModalId !== ""
        ? $ulasanModalId
        : "modalTulisUlasanShared";
$ulasanModalTitleId =
    isset($ulasanModalTitleId) &&
    is_string($ulasanModalTitleId) &&
    $ulasanModalTitleId !== ""
        ? $ulasanModalTitleId
        : "judul-modal-ulasan-shared";
$ulasanModalRedirect =
    isset($ulasanModalRedirect) &&
    is_string($ulasanModalRedirect) &&
    $ulasanModalRedirect !== ""
        ? $ulasanModalRedirect
        : "/ulasan";
$ulasanKirimCsrf =
    isset($ulasanKirimCsrf) && is_string($ulasanKirimCsrf)
        ? $ulasanKirimCsrf
        : "";
?>
<div class="modal fade ulasan-modal-tema" id="<?= htmlspecialchars(
    $ulasanModalId,
    ENT_QUOTES,
    "UTF-8",
) ?>" tabindex="-1" aria-labelledby="<?= htmlspecialchars(
    $ulasanModalTitleId,
    ENT_QUOTES,
    "UTF-8",
) ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered ulasan-modal-tema__dialog">
    <div class="modal-content">
      <div class="modal-header">
        <div class="ulasan-modal-tema__kepala">
          <h2 class="modal-title h5 mb-1" id="<?= htmlspecialchars(
              $ulasanModalTitleId,
              ENT_QUOTES,
              "UTF-8",
          ) ?>">Tulis Ulasan</h2>
          <p class="ulasan-modal-tema__lead mb-0">Bagikan pengalaman Anda di Big Golf. Ulasan akan ditinjau sebelum tampil publik.</p>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <form method="post" action="/aksi_kirim_ulasan.php" data-ulasan-modal-form class="ulasan-modal-tema__form">
        <div class="modal-body ulasan-modal-tema__body">
          <input type="hidden" name="_csrf" value="<?= htmlspecialchars(
              $ulasanKirimCsrf,
              ENT_QUOTES,
              "UTF-8",
          ) ?>">
          <input type="hidden" name="redirect" value="<?= htmlspecialchars(
              $ulasanModalRedirect,
              ENT_QUOTES,
              "UTF-8",
          ) ?>" data-ulasan-modal-redirect-input>
          <div class="mb-3">
            <label for="<?= htmlspecialchars(
                $ulasanModalId,
                ENT_QUOTES,
                "UTF-8",
            ) ?>-nama" class="form-label fw-semibold">Nama</label>
            <input type="text" class="form-control" id="<?= htmlspecialchars(
                $ulasanModalId,
                ENT_QUOTES,
                "UTF-8",
            ) ?>-nama" name="nama_pengulas" maxlength="120" autocomplete="name" required>
          </div>
          <fieldset class="mb-3">
            <legend class="form-label fw-semibold mb-2">Rating per Aspek</legend>
            <p class="ulasan-modal-tema__hint mb-2">Klik bintang 1-5 untuk setiap aspek.</p>
            <div class="ulasan-modal-tema__aspek-list">
              <?php foreach (
                  [
                      "rating_kebersihan" => "Kebersihan",
                      "rating_kenyamanan_bay" => "Kenyamanan Bay",
                      "rating_kualitas_caddy" => "Kualitas Caddy",
                      "rating_harga" => "Harga",
                  ]
                  as $name => $label
              ): ?>
                <div class="ulasan-modal-tema__aspek-item">
                  <div class="ulasan-modal-tema__aspek-main">
                    <label class="ulasan-modal-tema__aspek-label mb-0"><?= htmlspecialchars(
                        $label,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?></label>
                    <div class="ulasan-modal-tema__bintang" data-bintang-group data-target="<?= htmlspecialchars(
                        $name,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>" role="group" aria-label="<?= htmlspecialchars(
    "Pilih rating " . $label,
    ENT_QUOTES,
    "UTF-8",
) ?>">
                      <?php for ($n = 1; $n <= 5; $n++): ?>
                        <button type="button" class="ulasan-modal-tema__bintang-btn" data-value="<?= $n ?>" aria-label="<?= htmlspecialchars(
    $label . " " . $n . " bintang",
    ENT_QUOTES,
    "UTF-8",
) ?>">
                          <i class="bi bi-star" aria-hidden="true"></i>
                        </button>
                      <?php endfor; ?>
                    </div>
                  </div>
                  <p class="ulasan-modal-tema__nilai mb-0" data-bintang-nilai data-target="<?= htmlspecialchars(
                      $name,
                      ENT_QUOTES,
                      "UTF-8",
                  ) ?>">Belum dipilih</p>
                  <p class="ulasan-modal-tema__error mb-0" data-bintang-error hidden>Pilih rating <?= htmlspecialchars(
                      $label,
                      ENT_QUOTES,
                      "UTF-8",
                  ) ?> sebelum kirim ulasan.</p>
                  <input type="hidden" name="<?= htmlspecialchars(
                      $name,
                      ENT_QUOTES,
                      "UTF-8",
                  ) ?>" value="">
                </div>
              <?php endforeach; ?>
            </div>
          </fieldset>
          <div class="mb-0">
            <label for="<?= htmlspecialchars(
                $ulasanModalId,
                ENT_QUOTES,
                "UTF-8",
            ) ?>-isi" class="form-label fw-semibold">Isi Ulasan</label>
            <textarea class="form-control" id="<?= htmlspecialchars(
                $ulasanModalId,
                ENT_QUOTES,
                "UTF-8",
            ) ?>-isi" name="isi_ulasan" rows="4" maxlength="2000" required></textarea>
          </div>
        </div>
        <div class="modal-footer ulasan-modal-tema__footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
            <i class="bi bi-x-circle me-1" aria-hidden="true"></i>Batal
          </button>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-send-fill me-1" aria-hidden="true"></i>Kirim Ulasan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

