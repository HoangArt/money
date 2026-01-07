<?php
include "config.php";
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false]);
    exit;
}

$stmt = $conn->prepare("
    UPDATE transactions
    SET type=?, category=?, amount=?, description=?
    WHERE id=? AND user_id=?
");

$stmt->bind_param(
    "ssdiii",
    $_POST['type'],
    $_POST['category'],
    $_POST['amount'],
    $_POST['description'],
    $_POST['id'],
    $_SESSION['user_id']
);

echo json_encode(["success" => $stmt->execute()]);