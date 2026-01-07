<?php
session_start();
include "config.php";

$stmt = $conn->prepare("
    INSERT INTO transactions 
    (user_id, type, amount, description, category, trans_date, created_at)
    VALUES (?, ?, ?, ?, ?, ?, NOW())
");
$stmt->bind_param("isisss",
    $_SESSION['user_id'],
    $_POST['type'],
    $_POST['amount'],
    $_POST['description'],
    $_POST['category'],
    $_POST['trans_date']
);
$stmt->execute();
header("Location: index.php");