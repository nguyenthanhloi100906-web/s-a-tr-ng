<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập – Vinamilk</title>
    <link rel="stylesheet" href="login.css">
</head>

<body>

<!-- ======================= TOP BAR ======================= -->
<div class="topbar">
    Miễn phí vận chuyển cho đơn từ 300K
</div>

<!-- ======================= HEADER ======================= -->
<header class="header">
    <div class="header-inner">

        <div class="logo">Vinamilk</div>

        <nav class="nav">
            <a>Sản phẩm</a>
            <a>Trẻ nhỏ</a>
            <a>Thiếu niên</a>
            <a>Người lớn</a>
            <a>Thương hiệu</a>
            <a>Luôn vui khỏe</a>
            <a>Nhận quà</a>
        </nav>

        <div class="icons">
            <img src="img/user.png" />
            <img src="img/search.png" />
            <img src="img/cart.png" />
        </div>

    </div>
</header>

<!-- ======================= LOGIN CONTENT ======================= -->

<section class="login-section">

    <h1 class="title">Đăng nhập</h1>
    <p class="subtitle">Đăng nhập vào tài khoản thành viên của bạn</p>

    <form class="login-box">

        <label>Số điện thoại *</label>
        <input type="text" placeholder="Nhập số điện thoại">

        <label>Mật khẩu *</label>
        <div class="password-wrapper">
            <input type="password" placeholder="Nhập mật khẩu">
            <span class="eye">👁</span>
        </div>

        <div class="row">
            <label class="remember">
                <input type="checkbox">
                Ghi nhớ đăng nhập
            </label>

            <a class="forgot">Quên mật khẩu?</a>
        </div>

        <button class="btn-login">Đăng nhập</button>

        <div class="register-line">
            Bạn chưa có tài khoản?
            <a href="register.php">Đăng ký</a>
        </div>

        <div class="bottom-decor"></div>

    </form>
</section>

</body>
</html>
