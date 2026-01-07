<?php
include "config.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT name, email, created_at FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Thông tin tài khoản</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body class="container mt-5">

<h3>👤 Thông tin tài khoản</h3>

<table class="table">
    <tr>
        <th>Họ tên</th>
        <td><?= htmlspecialchars($user['name']) ?></td>
    </tr>
    <tr>
        <th>Email</th>
        <td><?= htmlspecialchars($user['email']) ?></td>
    </tr>
    <tr>
        <th>Ngày tạo</th>
        <td><?= $user['created_at'] ?></td>
    </tr>
</table>

<a href="edit_profile.php" class="btn btn-primary">✏️ Sửa thông tin</a>
<a href="index.php" class="btn btn-secondary">⬅️ Quay lại</a>

</body>
</html>
