<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "vinamilk_user";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Lỗi kết nối DB: " . $conn->connect_error);
}
?>
