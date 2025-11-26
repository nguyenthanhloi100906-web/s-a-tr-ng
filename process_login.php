<?php
include "db.php";

$phone = $_POST['phone'];
$pass  = $_POST['password'];

$sql = "SELECT * FROM users WHERE phone='$phone'";
$res = $conn->query($sql);

if ($res->num_rows == 0) {
    die("Số điện thoại không tồn tại!");
}

$user = $res->fetch_assoc();

if (!password_verify($pass, $user['password'])) {
    die("Sai mật khẩu!");
}

session_start();
$_SESSION['user'] = $user;

header("Location: success.php");
?>
