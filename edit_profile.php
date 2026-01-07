<?php
include "config.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];

    $stmt = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $name, $email, $user_id);
    $stmt->execute();

    header("Location: profile.php");
    exit;
}

$stmt = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Sửa thông tin</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body class="container mt-5">

<h3>✏️ Sửa thông tin tài khoản</h3>

<form method="post">
    <div class="mb-3">
        <label>Họ tên</label>
        <input type="text" name="name" class="form-control"
               value="<?= htmlspecialchars($user['name']) ?>" required>
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="<?= htmlspecialchars($user['email']) ?>" required>
    </div>

    <button class="btn btn-success">💾 Lưu</button>
    <a href="profile.php" class="btn btn-secondary">Hủy</a>
</form>

</body>
</html>
