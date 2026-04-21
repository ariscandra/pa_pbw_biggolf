<?php
declare(strict_types=1);
final class AdminPenggunaModel
{
    public function cari_berdasarkan_username(string $username): ?array
    {
        $sql = 'SELECT id, username, nama_tampil, password_hash
                FROM admin_pengguna
                WHERE username = :username
                LIMIT 1';
        $stmt = big_golf_pdo()->prepare($sql);
        $stmt->execute(["username" => $username]);
        $baris = $stmt->fetch();
        if (!is_array($baris)) {
            return null;
        }
        return $baris;
    }
}
