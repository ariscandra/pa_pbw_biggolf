<?php
declare(strict_types=1);
require_once BASE_PATH . "/lib/InputValidator.php";
final class UlasanModel
{
    private const TAG_DIIZINKAN = [
        "Pemula",
        "Rutin",
        "Kunjungan Pertama",
        "Olahraga Malam",
    ];
    private const PAKET_DIIZINKAN = ["Reguler", "Kecil"];
    private const URUTAN_SQL = [
        "terbaru" => "dibuat_pada DESC",
        "tertinggi" => "rating_total DESC, dibuat_pada DESC",
        "terendah" => "rating_total ASC, dibuat_pada DESC",
    ];
    private PDO $pdo;
    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? big_golf_pdo();
    }
    public function ambil_disetujui(int $limit = 30): array
    {
        $limit_aman = max(1, min($limit, 50));
        $sql = <<<SQL
        SELECT
            id,
            nama_pengulas,
            avatar_url,
            rating_total,
            rating_kebersihan,
            rating_kenyamanan_bay,
            rating_kualitas_caddy,
            rating_harga,
            tag_kunjungan,
            paket,
            isi_ulasan,
            terverifikasi,
            jumlah_suka,
            jumlah_tidak_suka,
            tanggal_kunjungan,
            status_tampil,
            dibuat_pada
        FROM ulasan
        WHERE status_tampil = :status_tampil
        ORDER BY dibuat_pada DESC
        LIMIT :batas
        SQL;
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":status_tampil", "disetujui", PDO::PARAM_STR);
        $stmt->bindValue(":batas", $limit_aman, PDO::PARAM_INT);
        $stmt->execute();
        $hasil = $stmt->fetchAll();
        if (!is_array($hasil)) {
            return [];
        }
        return $hasil;
    }
    public function ambil_disetujui_berfilter(array $opsi): array
    {
        $tag = $this->normalisasi_filter_tag($opsi["tag"] ?? null);
        $urutan = $this->normalisasi_urutan($opsi["sort"] ?? null);
        $halaman = $this->normalisasi_halaman($opsi["halaman"] ?? null);
        $per_halaman = $this->normalisasi_per_halaman(
            $opsi["per_halaman"] ?? null,
        );
        $paket = $this->normalisasi_filter_paket($opsi["paket"] ?? null);
        $kondisi = ["status_tampil = :status_tampil"];
        $parameter = [":status_tampil" => "disetujui"];
        if ($tag !== null) {
            $kondisi[] = "tag_kunjungan = :tag_kunjungan";
            $parameter[":tag_kunjungan"] = $tag;
        }
        if ($paket !== null) {
            $kondisi[] = "paket = :paket";
            $parameter[":paket"] = $paket;
        }
        $where_sql = implode(" AND ", $kondisi);
        $sql_total = "SELECT COUNT(*) FROM ulasan WHERE " . $where_sql;
        $stmt_total = $this->pdo->prepare($sql_total);
        foreach ($parameter as $kunci => $nilai) {
            $stmt_total->bindValue($kunci, $nilai, PDO::PARAM_STR);
        }
        $stmt_total->execute();
        $total = (int) $stmt_total->fetchColumn();
        $offset = ($halaman - 1) * $per_halaman;
        $sql_items = <<<SQL
        SELECT
            id,
            nama_pengulas,
            avatar_url,
            rating_total,
            rating_kebersihan,
            rating_kenyamanan_bay,
            rating_kualitas_caddy,
            rating_harga,
            tag_kunjungan,
            paket,
            isi_ulasan,
            terverifikasi,
            jumlah_suka,
            jumlah_tidak_suka,
            tanggal_kunjungan,
            status_tampil,
            dibuat_pada
        FROM ulasan
        WHERE {$where_sql}
        ORDER BY %s
        LIMIT :batas OFFSET :offset
        SQL;
        $sql_items = sprintf($sql_items, self::URUTAN_SQL[$urutan]);
        $stmt_items = $this->pdo->prepare($sql_items);
        foreach ($parameter as $kunci => $nilai) {
            $stmt_items->bindValue($kunci, $nilai, PDO::PARAM_STR);
        }
        $stmt_items->bindValue(":batas", $per_halaman, PDO::PARAM_INT);
        $stmt_items->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt_items->execute();
        $items = $stmt_items->fetchAll();
        return [
            "items" => is_array($items) ? $items : [],
            "total" => $total,
            "halaman" => $halaman,
            "per_halaman" => $per_halaman,
        ];
    }
    public function ambil_ringkasan_disetujui(): array
    {
        $sql = <<<SQL
        SELECT
            COUNT(*) AS total_ulasan,
            COALESCE(ROUND(AVG(rating_total), 2), 0) AS avg_rating_total,
            COALESCE(ROUND(AVG(rating_kebersihan), 2), 0) AS avg_rating_kebersihan,
            COALESCE(ROUND(AVG(rating_kenyamanan_bay), 2), 0) AS avg_rating_kenyamanan_bay,
            COALESCE(ROUND(AVG(rating_kualitas_caddy), 2), 0) AS avg_rating_kualitas_caddy,
            COALESCE(ROUND(AVG(rating_harga), 2), 0) AS avg_rating_harga
        FROM ulasan
        WHERE status_tampil = :status_tampil
        SQL;
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":status_tampil", "disetujui", PDO::PARAM_STR);
        $stmt->execute();
        $baris = $stmt->fetch();
        if (!is_array($baris)) {
            return [
                "total_ulasan" => 0,
                "avg_rating_total" => 0.0,
                "avg_rating_kebersihan" => 0.0,
                "avg_rating_kenyamanan_bay" => 0.0,
                "avg_rating_kualitas_caddy" => 0.0,
                "avg_rating_harga" => 0.0,
            ];
        }
        return [
            "total_ulasan" => (int) ($baris["total_ulasan"] ?? 0),
            "avg_rating_total" => (float) ($baris["avg_rating_total"] ?? 0),
            "avg_rating_kebersihan" =>
                (float) ($baris["avg_rating_kebersihan"] ?? 0),
            "avg_rating_kenyamanan_bay" =>
                (float) ($baris["avg_rating_kenyamanan_bay"] ?? 0),
            "avg_rating_kualitas_caddy" =>
                (float) ($baris["avg_rating_kualitas_caddy"] ?? 0),
            "avg_rating_harga" => (float) ($baris["avg_rating_harga"] ?? 0),
        ];
    }
    public function ambil_distribusi_bintang_disetujui(): array
    {
        $sql = <<<SQL
        SELECT rating_total, COUNT(*) AS jumlah
        FROM ulasan
        WHERE status_tampil = :status_tampil
        GROUP BY rating_total
        SQL;
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":status_tampil", "disetujui", PDO::PARAM_STR);
        $stmt->execute();
        $baris = $stmt->fetchAll();
        $distribusi = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        if (!is_array($baris)) {
            return $distribusi;
        }
        foreach ($baris as $row) {
            $rating = (int) ($row["rating_total"] ?? 0);
            if ($rating < 1 || $rating > 5) {
                continue;
            }
            $distribusi[$rating] = (int) ($row["jumlah"] ?? 0);
        }
        return $distribusi;
    }
    public function transisi_vote(
        int $ulasan_id,
        ?string $pilihan_lama,
        string $pilihan_klik,
    ): ?array {
        if ($ulasan_id < 1) {
            throw new InvalidArgumentException("ID ulasan tidak valid.");
        }
        $pilihan_lama_norm = $this->normalisasi_pilihan_vote_nullable(
            $pilihan_lama,
        );
        $pilihan_klik_norm = $this->normalisasi_pilihan_vote_wajib(
            $pilihan_klik,
        );
        [
            $delta_suka,
            $delta_tidak_suka,
            $pilihan_akhir,
        ] = $this->hitung_delta_vote($pilihan_lama_norm, $pilihan_klik_norm);
        $sql_update = <<<SQL
        UPDATE ulasan
        SET
            jumlah_suka = GREATEST(0, jumlah_suka + :delta_suka),
            jumlah_tidak_suka = GREATEST(0, jumlah_tidak_suka + :delta_tidak_suka)
        WHERE id = :id
          AND status_tampil = :status_tampil
        SQL;
        $stmt_update = $this->pdo->prepare($sql_update);
        $stmt_update->bindValue(":delta_suka", $delta_suka, PDO::PARAM_INT);
        $stmt_update->bindValue(
            ":delta_tidak_suka",
            $delta_tidak_suka,
            PDO::PARAM_INT,
        );
        $stmt_update->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
        $stmt_update->bindValue(":status_tampil", "disetujui", PDO::PARAM_STR);
        $stmt_update->execute();
        if ($stmt_update->rowCount() !== 1) {
            return null;
        }
        $stmt_ambil = $this->pdo->prepare(
            "SELECT jumlah_suka, jumlah_tidak_suka FROM ulasan WHERE id = :id AND status_tampil = :status_tampil",
        );
        $stmt_ambil->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
        $stmt_ambil->bindValue(":status_tampil", "disetujui", PDO::PARAM_STR);
        $stmt_ambil->execute();
        $baris = $stmt_ambil->fetch();
        if (!is_array($baris)) {
            return null;
        }
        return [
            "jumlah_suka" => (int) ($baris["jumlah_suka"] ?? 0),
            "jumlah_tidak_suka" => (int) ($baris["jumlah_tidak_suka"] ?? 0),
            "pilihan_akhir" => $pilihan_akhir,
        ];
    }
    public function tambah_menunggu(array $data): int
    {
        $nama_pengulas = $this->normalisasi_teks(
            (string) ($data["nama_pengulas"] ?? "Penguji 4B"),
            120,
            "nama_pengulas",
            false,
        );
        $avatar_url = $this->normalisasi_avatar_url(
            $data["avatar_url"] ?? null,
        );
        $rating_total = $this->normalisasi_rating(
            (int) ($data["rating_total"] ?? 4),
            "rating_total",
        );
        $rating_kebersihan = $this->normalisasi_rating(
            (int) ($data["rating_kebersihan"] ?? 4),
            "rating_kebersihan",
        );
        $rating_kenyamanan_bay = $this->normalisasi_rating(
            (int) ($data["rating_kenyamanan_bay"] ?? 4),
            "rating_kenyamanan_bay",
        );
        $rating_kualitas_caddy = $this->normalisasi_rating(
            (int) ($data["rating_kualitas_caddy"] ?? 4),
            "rating_kualitas_caddy",
        );
        $rating_harga = $this->normalisasi_rating(
            (int) ($data["rating_harga"] ?? 4),
            "rating_harga",
        );
        $tag_kunjungan = $this->normalisasi_enum(
            (string) ($data["tag_kunjungan"] ?? "Pemula"),
            self::TAG_DIIZINKAN,
            "tag_kunjungan",
        );
        $paket = $this->normalisasi_enum(
            (string) ($data["paket"] ?? "Reguler"),
            self::PAKET_DIIZINKAN,
            "paket",
        );
        $isi_ulasan = $this->normalisasi_teks(
            (string) ($data["isi_ulasan"] ?? "Ulasan uji subfase 4.B"),
            4000,
            "isi_ulasan",
        );
        $terverifikasi = $this->normalisasi_boolean_biner(
            (int) ($data["terverifikasi"] ?? 0),
            "terverifikasi",
        );
        $tanggal_kunjungan = $this->normalisasi_tanggal(
            (string) ($data["tanggal_kunjungan"] ?? date("Y-m-d")),
        );
        $sql = <<<SQL
        INSERT INTO ulasan (
            nama_pengulas,
            avatar_url,
            rating_total,
            rating_kebersihan,
            rating_kenyamanan_bay,
            rating_kualitas_caddy,
            rating_harga,
            tag_kunjungan,
            paket,
            isi_ulasan,
            terverifikasi,
            status_tampil,
            jumlah_suka,
            jumlah_tidak_suka,
            tanggal_kunjungan
        ) VALUES (
            :nama_pengulas,
            :avatar_url,
            :rating_total,
            :rating_kebersihan,
            :rating_kenyamanan_bay,
            :rating_kualitas_caddy,
            :rating_harga,
            :tag_kunjungan,
            :paket,
            :isi_ulasan,
            :terverifikasi,
            'menunggu',
            0,
            0,
            :tanggal_kunjungan
        )
        SQL;
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ":nama_pengulas" => $nama_pengulas,
            ":avatar_url" => $avatar_url,
            ":rating_total" => $rating_total,
            ":rating_kebersihan" => $rating_kebersihan,
            ":rating_kenyamanan_bay" => $rating_kenyamanan_bay,
            ":rating_kualitas_caddy" => $rating_kualitas_caddy,
            ":rating_harga" => $rating_harga,
            ":tag_kunjungan" => $tag_kunjungan,
            ":paket" => $paket,
            ":isi_ulasan" => $isi_ulasan,
            ":terverifikasi" => $terverifikasi,
            ":tanggal_kunjungan" => $tanggal_kunjungan,
        ]);
        return (int) $this->pdo->lastInsertId();
    }
    public function ambil_antrian_menunggu(int $limit = 30): array
    {
        $limit_aman = max(1, min($limit, 100));
        $sql = <<<SQL
        SELECT
            id,
            nama_pengulas,
            rating_total,
            tag_kunjungan,
            paket,
            isi_ulasan,
            status_tampil,
            tanggal_kunjungan,
            dibuat_pada
        FROM ulasan
        WHERE status_tampil = :status_tampil
        ORDER BY dibuat_pada DESC
        LIMIT :batas
        SQL;
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":status_tampil", "menunggu", PDO::PARAM_STR);
        $stmt->bindValue(":batas", $limit_aman, PDO::PARAM_INT);
        $stmt->execute();
        $hasil = $stmt->fetchAll();
        return is_array($hasil) ? $hasil : [];
    }
    public function ambil_daftar_admin_terkini(int $limit = 20): array
    {
        $limit_aman = max(1, min($limit, 100));
        $sql = <<<SQL
        SELECT
            id,
            nama_pengulas,
            isi_ulasan,
            rating_total,
            tag_kunjungan,
            paket,
            status_tampil,
            dibuat_pada
        FROM ulasan
        ORDER BY dibuat_pada DESC
        LIMIT :batas
        SQL;
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(":batas", $limit_aman, PDO::PARAM_INT);
        $stmt->execute();
        $hasil = $stmt->fetchAll();
        return is_array($hasil) ? $hasil : [];
    }
    public function ringkasan_status_admin(): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT status_tampil, COUNT(*) AS jumlah FROM ulasan GROUP BY status_tampil",
        );
        $stmt->execute();
        $rows = $stmt->fetchAll();
        $ringkasan = ["menunggu" => 0, "disetujui" => 0, "disembunyikan" => 0];
        if (!is_array($rows)) {
            return $ringkasan;
        }
        foreach ($rows as $row) {
            $status = is_string($row["status_tampil"] ?? null)
                ? $row["status_tampil"]
                : "";
            if (!array_key_exists($status, $ringkasan)) {
                continue;
            }
            $ringkasan[$status] = (int) ($row["jumlah"] ?? 0);
        }
        return $ringkasan;
    }
    public function moderasi_status(
        int $ulasan_id,
        string $status_baru,
        int $admin_id,
        string $aksi_log,
        ?string $status_ekspektasi = null,
    ): string {
        if ($ulasan_id < 1) {
            throw new InvalidArgumentException("ID ulasan tidak valid.");
        }
        if ($admin_id < 1) {
            throw new InvalidArgumentException("ID admin tidak valid.");
        }
        if (
            !in_array(
                $status_baru,
                ["menunggu", "disetujui", "disembunyikan"],
                true,
            )
        ) {
            throw new InvalidArgumentException("Status moderasi tidak valid.");
        }
        if (
            $status_ekspektasi !== null &&
            !in_array(
                $status_ekspektasi,
                ["menunggu", "disetujui", "disembunyikan"],
                true,
            )
        ) {
            throw new InvalidArgumentException(
                "Status ekspektasi moderasi tidak valid.",
            );
        }
        $stmt_cek = $this->pdo->prepare(
            "SELECT status_tampil FROM ulasan WHERE id = :id LIMIT 1",
        );
        $stmt_cek->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
        $stmt_cek->execute();
        $baris = $stmt_cek->fetch();
        if (!is_array($baris)) {
            return "not_found";
        }
        $status_lama = is_string($baris["status_tampil"] ?? null)
            ? $baris["status_tampil"]
            : "";
        if ($status_lama === $status_baru) {
            return "unchanged";
        }
        if (
            $status_ekspektasi !== null &&
            $status_lama !== $status_ekspektasi
        ) {
            return "stale_conflict";
        }
        $this->pdo->beginTransaction();
        try {
            $kondisi_ekspektasi =
                $status_ekspektasi !== null
                    ? " AND status_tampil = :status_ekspektasi"
                    : "";
            $stmt_update = $this->pdo->prepare(
                sprintf(
                    "UPDATE ulasan SET status_tampil = :status_baru, diubah_pada = NOW() WHERE id = :id%s",
                    $kondisi_ekspektasi,
                ),
            );
            $stmt_update->bindValue(
                ":status_baru",
                $status_baru,
                PDO::PARAM_STR,
            );
            $stmt_update->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
            if ($status_ekspektasi !== null) {
                $stmt_update->bindValue(
                    ":status_ekspektasi",
                    $status_ekspektasi,
                    PDO::PARAM_STR,
                );
            }
            $stmt_update->execute();
            if ($stmt_update->rowCount() !== 1) {
                $this->pdo->rollBack();
                if ($status_ekspektasi !== null) {
                    $stmt_cek_ulang = $this->pdo->prepare(
                        "SELECT id FROM ulasan WHERE id = :id LIMIT 1",
                    );
                    $stmt_cek_ulang->bindValue(
                        ":id",
                        $ulasan_id,
                        PDO::PARAM_INT,
                    );
                    $stmt_cek_ulang->execute();
                    $ada = $stmt_cek_ulang->fetchColumn();
                    return $ada === false ? "not_found" : "stale_conflict";
                }
                return "not_found";
            }
            $stmt_log = $this->pdo->prepare(
                "INSERT INTO log_moderasi (ulasan_id, admin_id, aksi) VALUES (:ulasan_id, :admin_id, :aksi)",
            );
            $stmt_log->bindValue(":ulasan_id", $ulasan_id, PDO::PARAM_INT);
            $stmt_log->bindValue(":admin_id", $admin_id, PDO::PARAM_INT);
            $stmt_log->bindValue(":aksi", $aksi_log, PDO::PARAM_STR);
            $stmt_log->execute();
            $this->pdo->commit();
            return "updated";
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }
    public function edit_ulasan_admin(
        int $ulasan_id,
        int $admin_id,
        array $payload,
        ?string $status_ekspektasi = null,
    ): string {
        if ($ulasan_id < 1) {
            throw new InvalidArgumentException("ID ulasan tidak valid.");
        }
        if ($admin_id < 1) {
            throw new InvalidArgumentException("ID admin tidak valid.");
        }
        if (
            $status_ekspektasi !== null &&
            !in_array(
                $status_ekspektasi,
                ["menunggu", "disetujui", "disembunyikan"],
                true,
            )
        ) {
            throw new InvalidArgumentException(
                "Status ekspektasi moderasi tidak valid.",
            );
        }
        $isiBaru = $this->normalisasi_teks(
            (string) ($payload["isi_ulasan"] ?? ""),
            4000,
            "isi_ulasan",
        );
        $ratingBaru = $this->normalisasi_rating(
            (int) ($payload["rating_total"] ?? 0),
            "rating_total",
        );
        $stmtCek = $this->pdo->prepare(
            "SELECT status_tampil, isi_ulasan, rating_total FROM ulasan WHERE id = :id LIMIT 1",
        );
        $stmtCek->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
        $stmtCek->execute();
        $baris = $stmtCek->fetch();
        if (!is_array($baris)) {
            return "not_found";
        }
        $statusLama = is_string($baris["status_tampil"] ?? null)
            ? $baris["status_tampil"]
            : "";
        if ($status_ekspektasi !== null && $statusLama !== $status_ekspektasi) {
            return "stale_conflict";
        }
        $catatanAuditHapus = sprintf(
            "ulasan_id=%d admin_id=%d status_sebelum=%s waktu=%s",
            $ulasan_id,
            $admin_id,
            $statusLama,
            date("c"),
        );
        $isiLama = is_string($baris["isi_ulasan"] ?? null)
            ? trim((string) $baris["isi_ulasan"])
            : "";
        $ratingLama = (int) ($baris["rating_total"] ?? 0);
        if ($isiLama === $isiBaru && $ratingLama === $ratingBaru) {
            return "unchanged";
        }
        $this->pdo->beginTransaction();
        try {
            $kondisiEkspektasi =
                $status_ekspektasi !== null
                    ? " AND status_tampil = :status_ekspektasi"
                    : "";
            $stmtUpdate = $this->pdo->prepare(
                sprintf(
                    "UPDATE ulasan SET isi_ulasan = :isi_ulasan, rating_total = :rating_total, diubah_pada = NOW() WHERE id = :id%s",
                    $kondisiEkspektasi,
                ),
            );
            $stmtUpdate->bindValue(":isi_ulasan", $isiBaru, PDO::PARAM_STR);
            $stmtUpdate->bindValue(
                ":rating_total",
                $ratingBaru,
                PDO::PARAM_INT,
            );
            $stmtUpdate->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
            if ($status_ekspektasi !== null) {
                $stmtUpdate->bindValue(
                    ":status_ekspektasi",
                    $status_ekspektasi,
                    PDO::PARAM_STR,
                );
            }
            $stmtUpdate->execute();
            if ($stmtUpdate->rowCount() !== 1) {
                $this->pdo->rollBack();
                if ($status_ekspektasi !== null) {
                    $stmtCekUlang = $this->pdo->prepare(
                        "SELECT id FROM ulasan WHERE id = :id LIMIT 1",
                    );
                    $stmtCekUlang->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
                    $stmtCekUlang->execute();
                    return $stmtCekUlang->fetchColumn() === false
                        ? "not_found"
                        : "stale_conflict";
                }
                return "not_found";
            }
            $stmtLog = $this->pdo->prepare(
                "INSERT INTO log_moderasi (ulasan_id, admin_id, aksi, catatan) VALUES (:ulasan_id, :admin_id, :aksi, :catatan)",
            );
            $stmtLog->bindValue(":ulasan_id", $ulasan_id, PDO::PARAM_INT);
            $stmtLog->bindValue(":admin_id", $admin_id, PDO::PARAM_INT);
            $stmtLog->bindValue(":aksi", "edit", PDO::PARAM_STR);
            $stmtLog->bindValue(
                ":catatan",
                "Edit isi/rating dari dashboard admin",
                PDO::PARAM_STR,
            );
            $stmtLog->execute();
            $this->pdo->commit();
            return "updated";
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }
    public function hapus_ulasan_admin(
        int $ulasan_id,
        int $admin_id,
        ?string $status_ekspektasi = null,
    ): string {
        if ($ulasan_id < 1) {
            throw new InvalidArgumentException("ID ulasan tidak valid.");
        }
        if ($admin_id < 1) {
            throw new InvalidArgumentException("ID admin tidak valid.");
        }
        if (
            $status_ekspektasi !== null &&
            !in_array(
                $status_ekspektasi,
                ["menunggu", "disetujui", "disembunyikan"],
                true,
            )
        ) {
            throw new InvalidArgumentException(
                "Status ekspektasi moderasi tidak valid.",
            );
        }
        $stmtCek = $this->pdo->prepare(
            "SELECT status_tampil FROM ulasan WHERE id = :id LIMIT 1",
        );
        $stmtCek->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
        $stmtCek->execute();
        $baris = $stmtCek->fetch();
        if (!is_array($baris)) {
            return "not_found";
        }
        $statusLama = is_string($baris["status_tampil"] ?? null)
            ? $baris["status_tampil"]
            : "";
        if ($status_ekspektasi !== null && $statusLama !== $status_ekspektasi) {
            return "stale_conflict";
        }
        $this->pdo->beginTransaction();
        try {
            $stmtLog = $this->pdo->prepare(
                "INSERT INTO log_moderasi (ulasan_id, admin_id, aksi, catatan) VALUES (:ulasan_id, :admin_id, :aksi, :catatan)",
            );
            $stmtLog->bindValue(":ulasan_id", $ulasan_id, PDO::PARAM_INT);
            $stmtLog->bindValue(":admin_id", $admin_id, PDO::PARAM_INT);
            $stmtLog->bindValue(":aksi", "hapus", PDO::PARAM_STR);
            $stmtLog->bindValue(
                ":catatan",
                "Hapus ulasan dari dashboard admin",
                PDO::PARAM_STR,
            );
            $stmtLog->execute();
            $kondisiEkspektasi =
                $status_ekspektasi !== null
                    ? " AND status_tampil = :status_ekspektasi"
                    : "";
            $stmtDelete = $this->pdo->prepare(
                sprintf(
                    "DELETE FROM ulasan WHERE id = :id%s",
                    $kondisiEkspektasi,
                ),
            );
            $stmtDelete->bindValue(":id", $ulasan_id, PDO::PARAM_INT);
            if ($status_ekspektasi !== null) {
                $stmtDelete->bindValue(
                    ":status_ekspektasi",
                    $status_ekspektasi,
                    PDO::PARAM_STR,
                );
            }
            $stmtDelete->execute();
            if ($stmtDelete->rowCount() !== 1) {
                $this->pdo->rollBack();
                return "stale_conflict";
            }
            $this->pdo->commit();
            error_log("[AUDIT_HAPUS_ULASAN] " . $catatanAuditHapus);
            return "deleted";
        } catch (Throwable $error) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $error;
        }
    }
    private function normalisasi_rating(int $rating, string $field): int
    {
        if ($rating < 1 || $rating > 5) {
            throw new InvalidArgumentException($field . " harus 1 sampai 5.");
        }
        return $rating;
    }
    private function normalisasi_enum(
        string $nilai,
        array $diizinkan,
        string $field,
    ): string {
        $nilai_bersih = trim($nilai);
        if (!in_array($nilai_bersih, $diizinkan, true)) {
            throw new InvalidArgumentException($field . " tidak valid.");
        }
        return $nilai_bersih;
    }
    private function normalisasi_boolean_biner(int $nilai, string $field): int
    {
        if ($nilai !== 0 && $nilai !== 1) {
            throw new InvalidArgumentException($field . " harus 0 atau 1.");
        }
        return $nilai;
    }
    private function normalisasi_tanggal(string $nilai): string
    {
        $nilai_bersih = trim($nilai);
        $tanggal = DateTime::createFromFormat("Y-m-d", $nilai_bersih);
        $error = DateTime::getLastErrors();
        $ada_error =
            is_array($error) &&
            (($error["warning_count"] ?? 0) > 0 ||
                ($error["error_count"] ?? 0) > 0);
        if (
            !($tanggal instanceof DateTime) ||
            $ada_error ||
            $tanggal->format("Y-m-d") !== $nilai_bersih
        ) {
            throw new InvalidArgumentException(
                "tanggal_kunjungan harus format Y-m-d yang valid.",
            );
        }
        return $nilai_bersih;
    }
    private function normalisasi_teks(
        string $nilai,
        int $maks,
        string $field,
        bool $emojiDiizinkan = true,
    ): string {
        $nilai_bersih = InputValidator::normalizeText($nilai);
        if ($nilai_bersih === "") {
            throw new InvalidArgumentException($field . " wajib diisi.");
        }
        if (InputValidator::length($nilai_bersih) > $maks) {
            throw new InvalidArgumentException(
                $field . " melebihi batas panjang.",
            );
        }
        if (
            !$emojiDiizinkan &&
            InputValidator::containsEmoji($nilai_bersih)
        ) {
            throw new InvalidArgumentException(
                $field . " tidak boleh mengandung emoji.",
            );
        }
        return $nilai_bersih;
    }
    private function normalisasi_avatar_url(mixed $nilai): ?string
    {
        if ($nilai === null) {
            return null;
        }
        $nilai_bersih = trim((string) $nilai);
        if ($nilai_bersih === "") {
            return null;
        }
        if (strlen($nilai_bersih) > 512) {
            throw new InvalidArgumentException(
                "avatar_url melebihi batas panjang.",
            );
        }
        return $nilai_bersih;
    }
    private function normalisasi_urutan(mixed $nilai): string
    {
        $kandidat = is_string($nilai) ? trim($nilai) : "";
        if (
            $kandidat === "" ||
            !array_key_exists($kandidat, self::URUTAN_SQL)
        ) {
            return "terbaru";
        }
        return $kandidat;
    }
    private function normalisasi_filter_tag(mixed $nilai): ?string
    {
        if (!is_string($nilai)) {
            return null;
        }
        $nilai_bersih = trim($nilai);
        if ($nilai_bersih === "" || $nilai_bersih === "semua") {
            return null;
        }
        if (!in_array($nilai_bersih, self::TAG_DIIZINKAN, true)) {
            return null;
        }
        return $nilai_bersih;
    }
    private function normalisasi_filter_paket(mixed $nilai): ?string
    {
        if (!is_string($nilai)) {
            return null;
        }
        $nilai_bersih = trim($nilai);
        if ($nilai_bersih === "" || $nilai_bersih === "semua") {
            return null;
        }
        if (!in_array($nilai_bersih, self::PAKET_DIIZINKAN, true)) {
            return null;
        }
        return $nilai_bersih;
    }
    private function normalisasi_halaman(mixed $nilai): int
    {
        $halaman = is_numeric($nilai) ? (int) $nilai : 1;
        return max(1, $halaman);
    }
    private function normalisasi_per_halaman(mixed $nilai): int
    {
        $per_halaman = is_numeric($nilai) ? (int) $nilai : 6;
        if ($per_halaman < 1) {
            return 6;
        }
        return min($per_halaman, 18);
    }
    private function normalisasi_jenis_vote(string $jenis): string
    {
        if ($jenis === "up") {
            return "jumlah_suka";
        }
        if ($jenis === "down") {
            return "jumlah_tidak_suka";
        }
        throw new InvalidArgumentException("Jenis vote tidak valid.");
    }
    private function normalisasi_pilihan_vote_nullable(
        ?string $pilihan,
    ): ?string {
        if ($pilihan === null || $pilihan === "") {
            return null;
        }
        if ($pilihan === "up" || $pilihan === "down") {
            return $pilihan;
        }
        return null;
    }
    private function normalisasi_pilihan_vote_wajib(string $pilihan): string
    {
        if ($pilihan === "up" || $pilihan === "down") {
            return $pilihan;
        }
        throw new InvalidArgumentException("Jenis vote tidak valid.");
    }
    private function hitung_delta_vote(
        ?string $pilihan_lama,
        string $pilihan_klik,
    ): array {
        if ($pilihan_lama === null) {
            return $pilihan_klik === "up" ? [1, 0, "up"] : [0, 1, "down"];
        }
        if ($pilihan_lama === $pilihan_klik) {
            return $pilihan_klik === "up" ? [-1, 0, null] : [0, -1, null];
        }
        return $pilihan_klik === "up" ? [1, -1, "up"] : [-1, 1, "down"];
    }
}
