<?php
session_start();
include "config.php";

if ($_POST) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $_POST['email']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        header("Location: index.php");
        exit;
    }
    $error = "Sai tài khoản hoặc mật khẩu";
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Đăng nhập</title>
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
        <h4 class="mb-3 text-center">Đăng nhập</h4>

        <?php if (isset($error)) echo "<p class='text-danger'>$error</p>"; ?>

        <input name="email" class="form-control mb-2" placeholder="Email">
        <input name="password" type="password" class="form-control mb-3" placeholder="Mật khẩu">

        <button class="btn btn-primary w-100 mb-3">Đăng nhập</button>

        <div class="text-center mb-3">
            <span>Chưa có tài khoản?</span>
            <a href="register.php" class="text-decoration-none fw-semibold">
                Đăng ký
            </a>
        </div>

        <div class="text-center">
            <a href="forgot_password.php" class="btn btn-outline-warning">
                Đổi mật khẩu
            </a>
        </div>


    </form>

    <script src="assets/js/theme.js"></script>
</body>

</html>