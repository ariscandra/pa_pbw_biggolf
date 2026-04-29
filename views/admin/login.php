<?php
declare(strict_types=1);
$csrf = is_string($data["admin_login_csrf"] ?? null)
    ? $data["admin_login_csrf"]
    : "";
?>
<section class="py-5" aria-labelledby="judul-login-admin">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-5">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4 p-md-5">
                        <h1 id="judul-login-admin" class="h3 mb-3">Login Admin</h1>
                        <p class="text-secondary mb-4">Masuk untuk mengakses dashboard moderasi ulasan.</p>
                        <form method="post" action="/aksi_login_admin.php" novalidate>
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(
                                $csrf,
                                ENT_QUOTES,
                                "UTF-8",
                            ) ?>">

                            <div class="mb-3">
                                <label for="username" class="form-label">Username</label>
                                <input
                                    type="text"
                                    id="username"
                                    name="username"
                                    class="form-control"
                                    autocomplete="username"
                                    minlength="3"
                                    maxlength="64"
                                    pattern="[A-Za-z0-9._-]{3,64}"
                                    required
                                >
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label">Password</label>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    class="form-control"
                                    autocomplete="current-password"
                                    maxlength="255"
                                    required
                                >
                                <div class="form-text">Masukkan password admin sesuai kredensial yang berlaku.</div>
                            </div>

                            <button type="submit" class="btn btn-success w-100">Masuk</button>
                        </form>
                        <p class="mt-3 mb-0 text-center"><a href="/">Kembali ke Beranda</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

