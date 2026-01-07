<?php
include "config.php";

$userId = $_POST['user_id'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];

if ($new !== $confirm) {
    header("Location: reset_password.php?user_id=$userId&error=Mật khẩu không khớp");
    exit;
}

if (strlen($new) < 6) {
    header("Location: reset_password.php?user_id=$userId&error=Mật khẩu tối thiểu 6 ký tự");
    exit;
}

$hash = password_hash($new, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
$stmt->bind_param("si", $hash, $userId);
$stmt->execute();

header("Location: login.php?success=Đặt lại mật khẩu thành công");
