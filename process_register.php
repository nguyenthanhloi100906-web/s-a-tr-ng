<?php
include "db.php";

$phone = $_POST['phone'];
$name  = $_POST['name'];
$pass  = password_hash($_POST['password'], PASSWORD_BCRYPT);
$email = $_POST['email'];

// OTP DEMO
if ($_POST['otp'] != "123456") {
    die("Sai OTP!");
}

$sql = "INSERT INTO users(phone,name,password,email)
        VALUES('$phone','$name','$pass','$email')";

if ($conn->query($sql)) {
    header("Location: success.php");
} else {
    echo "Lỗi: " . $conn->error;
}
?>
