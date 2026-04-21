<?php
declare(strict_types=1);
$username = is_string($data["admin_username"] ?? null)
    ? $data["admin_username"]
    : "admin";
$tokenCsrf = is_string($data["admin_moderasi_csrf"] ?? null)
    ? $data["admin_moderasi_csrf"]
    : "";
$tokenLogout = is_string($data["admin_logout_csrf"] ?? null)
    ? $data["admin_logout_csrf"]
    : "";
$antrianMenunggu = is_array($data["admin_antrian_menunggu"] ?? null)
    ? $data["admin_antrian_menunggu"]
    : [];
$daftarTerkini = is_array($data["admin_daftar_terkini"] ?? null)
    ? $data["admin_daftar_terkini"]
    : [];
$ringkasanStatus = is_array($data["admin_ringkasan_status"] ?? null)
    ? $data["admin_ringkasan_status"]
    : ["menunggu" => 0, "disetujui" => 0, "disembunyikan" => 0];
$badgeStatus = static function (string $status): string {
    return match ($status) {
        "disetujui" => "success",
        "disembunyikan" => "secondary",
        default => "warning text-dark",
    };
};
$labelStatus = static function (string $status): string {
    return match ($status) {
        "disetujui" => "Disetujui",
        "disembunyikan" => "Disembunyikan",
        default => "Menunggu",
    };
};
$potongTeks = static function (string $teks, int $maks = 110): string {
    $teksBersih = trim(preg_replace("/\s+/u", " ", $teks) ?? "");
    if ($teksBersih === "") {
        return "-";
    }
    if (mb_strlen($teksBersih) <= $maks) {
        return $teksBersih;
    }
    return mb_substr($teksBersih, 0, $maks - 1) . "...";
};
?>
<section class="py-4 py-md-5" aria-labelledby="judul-dashboard-admin">
    <div class="container py-2 py-md-3">
        <header class="mb-4">
            <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">
                <div>
                    <h1 id="judul-dashboard-admin" class="h3 mb-1">Dashboard Admin</h1>
                    <p class="text-secondary small mb-0">
                        Halo, <strong><?= htmlspecialchars(
                            $username,
                            ENT_QUOTES,
                            "UTF-8",
                        ) ?></strong>. Fokus utama: moderasi antrian terbaru.
                    </p>
                </div>
                <form method="post" action="/aksi_logout_admin.php" class="m-0">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                        $tokenLogout,
                        ENT_QUOTES,
                        "UTF-8",
                    ) ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                </form>
            </div>
        </header>

        <div class="row g-2 mb-3" aria-label="Ringkasan status ulasan">
            <div class="col-4">
                <div class="border rounded-3 p-2 p-md-3 bg-warning-subtle border-warning-subtle text-center">
                    <p class="text-uppercase small fw-semibold mb-1">Menunggu</p>
                    <p class="h5 mb-0"><?= (int) ($ringkasanStatus[
                        "menunggu"
                    ] ?? 0) ?></p>
                </div>
            </div>
            <div class="col-4">
                <div class="border rounded-3 p-2 p-md-3 bg-success-subtle border-success-subtle text-center">
                    <p class="text-uppercase small fw-semibold mb-1">Disetujui</p>
                    <p class="h5 mb-0"><?= (int) ($ringkasanStatus[
                        "disetujui"
                    ] ?? 0) ?></p>
                </div>
            </div>
            <div class="col-4">
                <div class="border rounded-3 p-2 p-md-3 bg-secondary-subtle border-secondary-subtle text-center">
                    <p class="text-uppercase small fw-semibold mb-1">Disembunyikan</p>
                    <p class="h5 mb-0"><?= (int) ($ringkasanStatus[
                        "disembunyikan"
                    ] ?? 0) ?></p>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h6 mb-0">Antrian Menunggu</h2>
                    <span class="badge text-bg-warning"><?= count(
                        $antrianMenunggu,
                    ) ?> item</span>
                </div>
                <?php if ($antrianMenunggu === []): ?>
                    <p class="alert alert-success mb-0 py-2">Tidak ada ulasan berstatus menunggu saat ini.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead>
                                <tr>
                                    <th scope="col" class="d-none d-md-table-cell">ID</th>
                                    <th scope="col">Pengulas</th>
                                    <th scope="col">Ringkasan</th>
                                    <th scope="col" class="text-end">Rating</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($antrianMenunggu as $item): ?>
                                <?php
                                $id = (int) ($item["id"] ?? 0);
                                $nama = is_string(
                                    $item["nama_pengulas"] ?? null,
                                )
                                    ? $item["nama_pengulas"]
                                    : "Pengunjung";
                                $isi = is_string($item["isi_ulasan"] ?? null)
                                    ? $item["isi_ulasan"]
                                    : "";
                                $rating = (int) ($item["rating_total"] ?? 0);
                                ?>
                                <tr>
                                    <td class="d-none d-md-table-cell text-secondary">
                                    <td>
                                        <strong><?= htmlspecialchars(
                                            $nama,
                                            ENT_QUOTES,
                                            "UTF-8",
                                        ) ?></strong>
                                        <div class="small text-secondary d-none d-lg-block">
                                            <?= htmlspecialchars(
                                                (string) ($item[
                                                    "tag_kunjungan"
                                                ] ?? "-"),
                                                ENT_QUOTES,
                                                "UTF-8",
                                            ) ?>
                                            | <?= htmlspecialchars(
                                                (string) ($item["paket"] ??
                                                    "-"),
                                                ENT_QUOTES,
                                                "UTF-8",
                                            ) ?>
                                        </div>
                                    </td>
                                    <td class="small"><?= htmlspecialchars(
                                        $potongTeks($isi),
                                        ENT_QUOTES,
                                        "UTF-8",
                                    ) ?></td>
                                    <td class="text-end"><span class="badge bg-dark-subtle text-dark"><?= max(
                                        0,
                                        min(5, $rating),
                                    ) ?>/5</span></td>
                                    <td class="text-end">
                                        <details class="d-inline-block text-start">
                                            <summary class="btn btn-sm btn-outline-primary py-0 px-2">Aksi</summary>
                                            <div class="mt-2 p-2 border rounded-2 bg-light-subtle" style="min-width: 13rem;">
                                                <form method="post" action="/aksi_setujui_ulasan.php" class="mb-1">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                                                        $tokenCsrf,
                                                        ENT_QUOTES,
                                                        "UTF-8",
                                                    ) ?>">
                                                    <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                                                    <input type="hidden" name="expected_status" value="menunggu">
                                                    <button type="submit" class="btn btn-success btn-sm w-100">Setujui</button>
                                                </form>
                                                <form method="post" action="/aksi_sembunyikan_ulasan.php">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                                                        $tokenCsrf,
                                                        ENT_QUOTES,
                                                        "UTF-8",
                                                    ) ?>">
                                                    <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                                                    <input type="hidden" name="expected_status" value="menunggu">
                                                    <button type="submit" class="btn btn-outline-secondary btn-sm w-100">Sembunyikan</button>
                                                </form>
                                            </div>
                                        </details>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-3 p-md-4">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                    <h2 class="h6 mb-0">Daftar Ulasan Terkini (Reversible)</h2>
                    <span class="text-secondary small">8 item</span>
                </div>
                <?php if ($daftarTerkini === []): ?>
                    <p class="text-secondary mb-0">Belum ada data ulasan.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead>
                                <tr>
                                    <th scope="col" class="d-none d-md-table-cell">ID</th>
                                    <th scope="col">Pengulas</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="text-end">Rating</th>
                                    <th scope="col" class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($daftarTerkini as $item): ?>
                                <?php
                                $status = is_string(
                                    $item["status_tampil"] ?? null,
                                )
                                    ? $item["status_tampil"]
                                    : "menunggu";
                                $id = (int) ($item["id"] ?? 0);
                                $isiUlasan = is_string(
                                    $item["isi_ulasan"] ?? null,
                                )
                                    ? $item["isi_ulasan"]
                                    : "";
                                $aksiUtama = match ($status) {
                                    "disetujui" => [
                                        "url" => "/aksi_sembunyikan_ulasan.php",
                                        "label" => "Sembunyikan",
                                        "class" => "btn-outline-secondary",
                                    ],
                                    "disembunyikan" => [
                                        "url" => "/aksi_setujui_ulasan.php",
                                        "label" => "Setujui",
                                        "class" => "btn-success",
                                    ],
                                    default => [
                                        "url" => "/aksi_setujui_ulasan.php",
                                        "label" => "Setujui",
                                        "class" => "btn-success",
                                    ],
                                };
                                ?>
                                <tr>
                                    <td class="d-none d-md-table-cell text-secondary">
                                    <td><?= htmlspecialchars(
                                        (string) ($item["nama_pengulas"] ??
                                            "Pengunjung"),
                                        ENT_QUOTES,
                                        "UTF-8",
                                    ) ?></td>
                                    <td><span class="badge bg-<?= $badgeStatus(
                                        $status,
                                    ) ?>"><?= htmlspecialchars(
    $labelStatus($status),
    ENT_QUOTES,
    "UTF-8",
) ?></span></td>
                                    <td class="text-end"><?= max(
                                        0,
                                        min(
                                            5,
                                            (int) ($item["rating_total"] ?? 0),
                                        ),
                                    ) ?>/5</td>
                                    <td class="text-end">
                                        <form method="post" action="<?= htmlspecialchars(
                                            $aksiUtama["url"],
                                            ENT_QUOTES,
                                            "UTF-8",
                                        ) ?>" class="d-inline">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                                                $tokenCsrf,
                                                ENT_QUOTES,
                                                "UTF-8",
                                            ) ?>">
                                            <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                                            <input type="hidden" name="expected_status" value="<?= htmlspecialchars(
                                                $status,
                                                ENT_QUOTES,
                                                "UTF-8",
                                            ) ?>">
                                            <button type="submit" class="btn btn-sm <?= htmlspecialchars(
                                                $aksiUtama["class"],
                                                ENT_QUOTES,
                                                "UTF-8",
                                            ) ?> py-0 px-2"><?= htmlspecialchars(
     $aksiUtama["label"],
     ENT_QUOTES,
     "UTF-8",
 ) ?></button>
                                        </form>
                                        <details class="d-inline-block ms-1 text-start">
                                            <summary class="btn btn-sm btn-outline-primary py-0 px-2" role="button">Lainnya</summary>
                                            <div class="mt-2 p-2 border rounded-2 bg-light-subtle" style="min-width: 15rem;">
                                                <form method="post" action="/aksi_kembalikan_menunggu_ulasan.php" class="mb-1">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                                                        $tokenCsrf,
                                                        ENT_QUOTES,
                                                        "UTF-8",
                                                    ) ?>">
                                                    <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                                                    <input type="hidden" name="expected_status" value="<?= htmlspecialchars(
                                                        $status,
                                                        ENT_QUOTES,
                                                        "UTF-8",
                                                    ) ?>">
                                                    <button type="submit" class="btn btn-outline-warning btn-sm w-100">Kembalikan ke Menunggu</button>
                                                </form>
                                            <form method="post" action="/aksi_edit_ulasan.php" class="mt-2 p-2 border rounded-2 bg-white">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                                                    $tokenCsrf,
                                                    ENT_QUOTES,
                                                    "UTF-8",
                                                ) ?>">
                                                <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                                                <input type="hidden" name="expected_status" value="<?= htmlspecialchars(
                                                    $status,
                                                    ENT_QUOTES,
                                                    "UTF-8",
                                                ) ?>">
                                                <div class="mb-2">
                                                    <label class="form-label small mb-1">Rating</label>
                                                    <select name="rating_total" class="form-select form-select-sm">
                                                        <?php for (
                                                            $r = 5;
                                                            $r >= 1;
                                                            $r--
                                                        ): ?>
                                                            <option value="<?= $r ?>"<?= ((int) ($item[
    "rating_total"
] ?? 0)) === $r
    ? " selected"
    : "" ?>><?= $r ?>/5</option>
                                                        <?php endfor; ?>
                                                    </select>
                                                </div>
                                                <div class="mb-2">
                                                    <label class="form-label small mb-1">Isi Ulasan</label>
                                                    <textarea name="isi_ulasan" rows="2" class="form-control form-control-sm" maxlength="4000" required><?= htmlspecialchars(
                                                        $isiUlasan,
                                                        ENT_QUOTES,
                                                        "UTF-8",
                                                    ) ?></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary btn-sm w-100">Simpan Edit</button>
                                            </form>
                                                <form method="post" action="/aksi_hapus_ulasan.php" class="mt-1" onsubmit="return confirm('Hapus ulasan ini secara permanen?');">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                                                        $tokenCsrf,
                                                        ENT_QUOTES,
                                                        "UTF-8",
                                                    ) ?>">
                                                    <input type="hidden" name="ulasan_id" value="<?= $id ?>">
                                                    <input type="hidden" name="expected_status" value="<?= htmlspecialchars(
                                                        $status,
                                                        ENT_QUOTES,
                                                        "UTF-8",
                                                    ) ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">Hapus Permanen</button>
                                                </form>
                                            </div>
                                        </details>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

