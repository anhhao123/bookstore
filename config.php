<?php
$host = "sql308.infinityfree.com";       // Thay bằng MySQL Hostname của hosting (vd: sql123.infinityfree.com)
$user = "if0_43509788";            // Thay bằng MySQL Username của hosting
$pass = "Anhhaodeptrai1";                // Thay bằng MySQL Password của hosting
$dbname = "if0_43509788_bookstore";  // Thay bằng tên Database trên hosting

$conn = new mysqli($host, $user, $pass, $dbname);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Ket noi database that bai: " . $conn->connect_error);
}
?>