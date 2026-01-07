<?php
include "config.php";
session_start();

if (!isset($_SESSION['user_id'], $_GET['id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("DELETE FROM transactions WHERE id=? AND user_id=?");
$stmt->bind_param("ii", $_GET['id'], $_SESSION['user_id']);
$stmt->execute();

header("Location: index.php");