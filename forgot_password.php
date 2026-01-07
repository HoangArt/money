<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="container mt-5">

    <h3>Quên mật khẩu</h3>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= $_GET['error'] ?></div>
    <?php endif; ?>

    <form method="post" action="forgot_password_process.php">
        <div class="mb-3">
            <label>Email đã đăng ký</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <button class="btn btn-primary">Tiếp tục</button>
        <a href="login.php" class="btn btn-secondary">Quay lại đăng nhập</a>
    </form>

</body>
</html>
