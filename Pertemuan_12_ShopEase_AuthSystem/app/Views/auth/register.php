<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ShopEase - Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
    <div class="card shadow-sm border-0 rounded-4 p-4" style="max-width: 460px; width: 100%;">
        <h4 class="fw-bold text-center mb-1">Create Account</h4>
        <p class="text-muted text-center small mb-4">Register to ShopEase</p>
        <form action="/register" method="post">
            <?= csrf_field() ?>
            <div class="mb-2">
                <label class="form-label small fw-semibold">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold">Password (min 8 karakter)</label>
                <input type="password" name="password" class="form-control" minlength="8" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold">Konfirmasi Password</label>
                <input type="password" name="confirm_password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-success w-100 fw-semibold">Register</button>
        </form>
        <p class="text-center small mt-3 mb-0">Already have an account? <a href="/login">Sign In</a></p>
    </div>
</body>
</html>
