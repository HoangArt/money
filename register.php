<?php
include "config.php";
if ($_POST) {
    $stmt = $conn->prepare("
        INSERT INTO users (name,email,password) VALUES (?,?,?)
    ");
    $stmt->bind_param(
        "sss",
        $_POST['name'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT)
    );
    $stmt->execute();
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Đăng ký</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/theme.css">
</head>

<body class="d-flex justify-content-center align-items-center vh-100">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

    <div class="position-absolute top-0 end-0 p-3">
        <button id="themeToggle" class="btn btn-sm btn-outline-secondary">
            <i class="bi bi-moon"></i>
        </button>
    </div>

    <form class="card p-4" method="POST" style="min-width:360px">
        <h4 class="mb-3 text-center">Đăng ký</h4>

        <input name="name" class="form-control mb-2" placeholder="Họ tên" required>
        <input name="email" type="email" class="form-control mb-2" placeholder="Email" required>
        <input name="password" type="password" class="form-control mb-3" placeholder="Mật khẩu" required>

        <button class="btn btn-primary w-100 mb-3">Đăng ký</button>

        <div class="text-center">
            <span>Đã có tài khoản?</span>
            <a href="login.php" class="text-decoration-none fw-semibold">
                Đăng nhập
            </a>
        </div>
    </form>

    <script src="assets/js/theme.js"></script>
</body>

</html>