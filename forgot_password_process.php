<?php
include "config.php";

$email = $_POST['email'];

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: forgot_password.php?error=Email không tồn tại");
    exit;
}

$user = $result->fetch_assoc();
header("Location: reset_password.php?user_id=" . $user['id']);
