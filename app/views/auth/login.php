<?php
$page_title = "Login - Perpustakaan";
require_once __DIR__ . '/../layout/header.php';
?><div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center"><i class="fas fa-sign-in-alt"></i> Login</h4>
                </div>
                <div class="card-body"><?php if (isset($_SESSION['error'])): ?><div class="alert alert-danger"><?php echo $_SESSION['error'];
                                                                                                                unset($_SESSION['error']); ?></div><?php endif; ?>

                    <?php if (isset($_SESSION['success'])): ?><div class="alert alert-success"><?php echo $_SESSION['success'];
                                                                                                unset($_SESSION['success']); ?></div><?php endif; ?><form method="POST" action="auth_process.php?action=login">
                        <div class="mb-3"><label for="email" class="form-label">Email</label><input type="email" class="form-control" id="email" name="email" required></div>
                        <div class="mb-3"><label for="password" class="form-label">Password</label><input type="password" class="form-control" id="password" name="password" required></div><button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>

                    <div class="text-center mt-3"><a href="register.php">Belum punya akun? Daftar disini</a></div>
                </div>
            </div>
        </div>
    </div>
</div><?php require_once __DIR__ . '/../layout/footer.php'; ?>