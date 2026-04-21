<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    return;
}
if (empty($_SESSION["flash_pesan"]) || !is_string($_SESSION["flash_pesan"])) {
    return;
}
$pesan_flash = htmlspecialchars($_SESSION["flash_pesan"], ENT_QUOTES, "UTF-8");
$jenis = ($_SESSION["flash_jenis"] ?? "") === "error" ? "danger" : "success";
unset($_SESSION["flash_pesan"], $_SESSION["flash_jenis"]);
?>
<?php if ($jenis === "success"): ?>
<div class="flash-snackbar-wrap" aria-live="polite" aria-atomic="true">
    <div class="flash-snackbar flash-snackbar--success" role="status" data-flash-snackbar>
        <div class="flash-snackbar__content">
            <i class="bi bi-check-circle-fill" aria-hidden="true"></i>
            <span><?= $pesan_flash ?></span>
        </div>
        <button type="button" class="flash-snackbar__close" data-flash-snackbar-close aria-label="Tutup notifikasi">
            <i class="bi bi-x-lg" aria-hidden="true"></i>
        </button>
    </div>
</div>
<script>
(function () {
  var snackbar = document.querySelector('[data-flash-snackbar]');
  if (!snackbar) {
    return;
  }
  window.setTimeout(function () {
    snackbar.classList.add('is-show');
  }, 40);
  var closeBtn = snackbar.querySelector('[data-flash-snackbar-close]');
  var dismiss = function () {
    snackbar.classList.remove('is-show');
    window.setTimeout(function () {
      if (snackbar.parentNode) {
        snackbar.parentNode.removeChild(snackbar);
      }
    }, 260);
  };
  if (closeBtn) {
    closeBtn.addEventListener('click', dismiss);
  }
  window.setTimeout(dismiss, 3600);
})();
</script>
<?php else: ?>
<div class="container mt-2" role="alert">
    <div class="alert alert-<?= $jenis ?> alert-dismissible fade show mb-0" tabindex="0">
        <?= $pesan_flash ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
</div>
<?php endif; ?>

