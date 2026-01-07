<?php
if (!isset($_GET['user_id'])) {
    header("Location: login.php");
    exit;
}
$userId = $_GET['user_id'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="container mt-5">

<h3>Đặt lại mật khẩu</h3>

<?php if (isset($_GET['error'])): ?>
    <div class="alert alert-danger"><?= $_GET['error'] ?></div>
<?php endif; ?>

<form method="post" action="reset_password_process.php">
    <input type="hidden" name="user_id" value="<?= $userId ?>">

    <div class="mb-3">
        <label>Mật khẩu mới</label>
        <input type="password" name="new_password" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Xác nhận mật khẩu</label>
        <input type="password" name="confirm_password" class="form-control" required>
    </div>

    <button class="btn btn-success">Cập nhật mật khẩu</button>
</form>

</body>
</html>
