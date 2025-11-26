<?php include "db.php"; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Đăng ký – Vinamilk</title>

    <!-- CSS riêng của trang -->
    <link rel="stylesheet" href="style.css">

    <!-- CSS cho header Figma -->
    <style>
        /* ================= TOP BAR ================= */
        .topbar {
            background: #0028D3;
            color: white;
            padding: 6px 0;
            text-align: center;
            font-size: 14px;
        }

        /* ================= HEADER ================= */
        .header {
            background: #ffffff;
            border-bottom: 1px solid #D0D7E1;
            width: 100%;
        }

        .header-inner {
            max-width: 1280px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
        }

        .logo {
            font-size: 34px;
            font-weight: 700;
            color: #002B8E;
        }

        .nav {
            display: flex;
            gap: 36px;
        }

        .nav a {
            font-size: 15px;
            cursor: pointer;
            color: #002B8E;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .nav a:hover {
            opacity: 0.8;
        }

        .icons {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .icons img {
            width: 22px;
            cursor: pointer;
        }

        /* ============ CONTENT WRAPPER ================= */
        body {
            margin: 0;
            background: #FCFCF6;
            font-family: Arial, sans-serif;
            color: #002B8E;
        }

        .container {
            max-width: 650px;
            margin: 70px auto;
        }

        .title {
            font-size: 42px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .sub {
            font-size: 15px;
            margin-bottom: 30px;
        }

        /* giữ nguyên form của Lão Sư */
    </style>
</head>

<body>

<!-- ================= TOP BAR ================= -->
<div class="topbar">
    Miễn phí vận chuyển cho đơn từ 300K
</div>

<!-- ================= HEADER ================= -->
<header class="header">
    <div class="header-inner">

        <div class="logo">Vinamilk</div>

        <nav class="nav">
            <a>Sản phẩm ⌄</a>
            <a>Trẻ nhỏ ⌄</a>
            <a>Thiếu niên ⌄</a>
            <a>Người lớn ⌄</a>
            <a>Thương hiệu ⌄</a>
            <a>Luôn vui khỏe</a>
            <a>Nhận quà</a>
        </nav>

        <div class="icons">
            <img src="img/user.png">
            <img src="img/search.png">
            <img src="img/cart.png">
        </div>

    </div>
</header>

<!-- ================= FORM ĐĂNG KÝ ================= -->
<div class="container">

    <div class="title">Đăng Ký</div>
    <div class="sub">Tạo tài khoản Vinamilk để tham gia chương trình thành viên</div>

    <div class="form-box">

        <form action="process_register.php" method="POST">

            <label>Số điện thoại *</label>
            <input type="text" name="phone" required>

            <button type="button" onclick="sendOTP()">Gửi OTP</button>

            <label>Mã OTP *</label>
            <input type="text" name="otp" required>

            <label>Tên *</label>
            <input type="text" name="name" required>

            <label>Mật khẩu *</label>
            <input type="password" name="password" required>

            <label>Email</label>
            <input type="email" name="email">

            <button type="submit">Đăng ký</button>
        </form>

        <div class="center">
            Bạn đã có tài khoản?
            <a href="login.php" class="link">Đăng nhập</a>
        </div>

    </div>
</div>

</body>
</html>
