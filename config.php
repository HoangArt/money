<?php
$conn = new mysqli("localhost", "root", "", "smartmoney");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}