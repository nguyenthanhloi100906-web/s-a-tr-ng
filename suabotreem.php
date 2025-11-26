<?php /* sua-bot-tre-em.php */ ?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sữa bột trẻ em – Vinamilk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }

        body{
            background:#FCFCF6;
            color:#002B8E;
        }

        a{
            text-decoration:none;
            color:inherit;
        }

        /* ========= TOPBAR ========= */
        .topbar{
            background:#0028D3;
            color:#fff;
            font-size:14px;
            text-align:center;
            padding:6px 0;
        }

        /* ========= HEADER ========= */
        .header{
            width:100%;
            background:#fff;
            border-bottom:1px solid #D0D7E1;
        }

        .header-inner{
            max-width:1280px;
            margin:auto;
            padding:12px 0;
            display:flex;
            align-items:center;
            justify-content:space-between;
        }

        .logo{
            font-size:34px;
            font-weight:700;
            color:#002B8E;
        }

        .nav{
            display:flex;
            gap:32px;
        }

        .nav a{
            font-size:15px;
            color:#002B8E;
            display:flex;
            align-items:center;
            gap:4px;
            cursor:pointer;
        }

        .nav a:hover{
            opacity:0.8;
        }

        .icons{
            display:flex;
            gap:18px;
            align-items:center;
        }

        .icons img{
            width:20px;
            height:20px;
            object-fit:contain;
            cursor:pointer;
        }

        /* ========= PAGE WRAPPER ========= */
        .page-wrapper{
            max-width:1280px;
            margin:32px auto 60px auto;
        }

        /* ========= BREADCRUMB ========= */
        .breadcrumb{
            font-size:13px;
            color:#5b6f9c;
            margin-bottom:8px;
        }
        .breadcrumb span{
            cursor:pointer;
        }
        .breadcrumb span:hover{
            text-decoration:underline;
        }

        /* ========= PAGE TITLE ========= */
        .page-title{
            display:flex;
            align-items:baseline;
            gap:6px;
            margin-bottom:18px;
        }

        .page-title h1{
            font-size:40px;
            font-weight:700;
        }

        .page-title .count{
            font-size:14px;
            color:#394e87;
        }

        /* ========= MAIN LAYOUT ========= */
        .main-layout{
            display:flex;
            align-items:flex-start;
            margin-top:16px;
        }

        /* ---- Sidebar filter ---- */
        .sidebar{
            width:220px;
            padding-right:26px;
            border-right:1px solid #E3E6EF;
            font-size:13px;
        }

        .filter-block{
            margin-bottom:14px;
        }

        .filter-title{
            font-weight:600;
            margin-bottom:4px;
        }

        .filter-item{
            font-size:13px;
            padding:2px 0;
        }

        .filter-divider{
            height:1px;
            background:#E3E6EF;
            margin:8px 0;
        }

        .filter-title span.arrow{
            float:right;
            font-size:10px;
        }

        /* ---- Product grid ---- */
        .product-area{
            flex:1;
            padding-left:26px;
        }

        .product-grid{
            display:grid;
            grid-template-columns:repeat(4, minmax(0, 1fr));
            gap:48px 28px; /* row / col */
        }

        .product-card{
            text-align:center;
            font-size:13px;
        }

        .badge{
            display:inline-block;
            font-size:9px;
            padding:2px 6px;
            border-radius:20px;
            border:1px solid #e0a04b;
            color:#e08b00;
            margin-bottom:6px;
        }

        .product-img{
            width:120px;
            height:180px;
            margin:0 auto 8px auto;
            background:#fff;
            border:1px solid #E3E6EF;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .product-img img{
            max-width:100%;
            max-height:100%;
            object-fit:contain;
        }

        .product-name{
            font-weight:600;
            line-height:1.3;
            margin-bottom:4px;
        }

        .product-desc{
            color:#4c5b88;
            line-height:1.35;
            min-height:40px;
        }

        .product-meta{
            margin-top:6px;
            font-size:12px;
            color:#7c88ad;
        }

        /* ========= PAGINATION ========= */
        .pagination{
            margin-top:28px;
            text-align:center;
            font-size:13px;
        }
        .pagination span,
        .pagination a{
            display:inline-block;
            min-width:24px;
            padding:4px 6px;
            margin:0 3px;
            border-radius:50%;
            border:1px solid transparent;
            cursor:pointer;
        }
        .pagination .active{
            border-color:#002B8E;
            color:#002B8E;
            font-weight:600;
        }
        .pagination a:hover{
            border-color:#8aa3ff;
        }

        /* nhỏ hơn 1024: 3 cột */
        @media (max-width:1024px){
            .product-grid{
                grid-template-columns:repeat(3, minmax(0,1fr));
            }
            .sidebar{
                display:none; /* cho nhanh, nếu cần có thể làm responsive sau */
            }
            .product-area{
                padding-left:0;
            }
        }

        @media (max-width:768px){
            .header-inner{
                padding:10px 16px;
            }
            .nav{
                display:none; /* mobile ẩn menu ngang, sau có thể làm menu icon */
            }
            .product-grid{
                grid-template-columns:repeat(2, minmax(0,1fr));
            }
        }

        /* ========= FOOTER ========= */
        .footer{
            background:#fff;
            border-top:1px solid #D0D7E1;
            padding:32px 0 40px 0;
        }
        .footer-inner{
            max-width:1280px;
            margin:0 auto;
            display:flex;
            flex-wrap:wrap;
            gap:32px;
            font-size:13px;
            color:#002B8E;
        }
        .footer-company{
            flex:0 0 280px;
        }
        .footer-company h3{
            font-size:14px;
            margin-bottom:8px;
        }
        .footer-company p{
            margin-bottom:4px;
            line-height:1.35;
        }
        .footer-social{
            margin-top:8px;
            display:flex;
            gap:8px;
        }
        .footer-social img{
            width:20px;
            height:20px;
        }

        .footer-col{
            flex:0 0 150px;
        }
        .footer-col h4{
            font-size:13px;
            margin-bottom:8px;
            font-weight:700;
        }
        .footer-col a{
            display:block;
            margin-bottom:4px;
            font-size:13px;
            color:#003a8c;
        }
        .footer-col a:hover{
            text-decoration:underline;
        }

        .footer-side{
            margin-left:auto;
            display:flex;
            flex-direction:column;
            gap:12px;
            align-items:flex-end;
        }
        .lang-btn{
            padding:4px 10px;
            border-radius:20px;
            border:1px solid #D0D7E1;
            background:#fff;
            font-size:13px;
            cursor:pointer;
        }
        .cert-box{
            display:flex;
            gap:10px;
        }
        .cert-box img{
            height:40px;
        }

        .footer-legal{
            max-width:1280px;
            margin:8px auto 0 auto;
            font-size:11px;
            color:#4c5b88;
            line-height:1.4;
        }

        .footer-big-logo{
            max-width:1280px;
            margin:32px auto 0 auto;
            text-align:center;
            color:#002B8E;
        }
        .footer-logo{
            font-size:48px;
            font-weight:700;
        }
        .footer-est-row{
            display:flex;
            justify-content:center;
            gap:8px;
            margin-top:4px;
            font-size:16px;
            letter-spacing:2px;
        }
    </style>
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    Miễn phí vận chuyển cho đơn từ 300K
</div>

<!-- HEADER -->
<header class="header">
    <div class="header-inner">
        <div class="logo">Vinamilk</div>

        <nav class="nav">
            <a>Sản phẩm ⌄</a>
            <a>Trẻ nhỏ ⌄</a>
            <a>Thiếu niên ⌄</a>
            <a>Người lớn ⌄</a>
            <a>Thương hiệu ⌄</a>
            <a>Luôn vui khoẻ</a>
            <a>Nhận quà</a>
        </nav>

        <div class="icons">
            <img src="img/user.png" alt="">
            <img src="img/search.png" alt="">
            <img src="img/cart.png" alt="">
        </div>
    </div>
</header>

<!-- PAGE CONTENT -->
<div class="page-wrapper">

    <!-- breadcrumb -->
    <div class="breadcrumb">
        <span>Sản phẩm</span> &gt;
        <span>Sữa Bột Trẻ Em</span>
    </div>

    <!-- title -->
    <div class="page-title">
        <h1>Sữa Bột Trẻ Em</h1>
        <span class="count">51</span>
    </div>

    <div class="main-layout">

        <!-- SIDEBAR -->
        <aside class="sidebar">
            <div class="filter-block">
                <div class="filter-title">Danh mục<span class="arrow">⌄</span></div>
                <div class="filter-item">Sữa Bột Trẻ Em</div>
                <div class="filter-item">Sữa Bột Người Lớn</div>
            </div>

            <div class="filter-divider"></div>

            <div class="filter-block">
                <div class="filter-title">Dòng sản phẩm<span class="arrow">⌄</span></div>
                <div class="filter-item">Optimum Gold</div>
                <div class="filter-item">Yokogold</div>
                <div class="filter-item">Dielac</div>
            </div>

            <div class="filter-divider"></div>

            <div class="filter-block">
                <div class="filter-title">Thương hiệu<span class="arrow">⌄</span></div>
                <div class="filter-item">Vinamilk</div>
                <div class="filter-item">ColosGold</div>
            </div>

            <div class="filter-divider"></div>

            <div class="filter-block">
                <div class="filter-title">Thể tích / Khối lượng<span class="arrow">⌄</span></div>
                <div class="filter-item">400 g</div>
                <div class="filter-item">800 g</div>
                <div class="filter-item">1.5 kg</div>
            </div>

            <div class="filter-divider"></div>

            <div class="filter-block">
                <div class="filter-title">Nhu cầu dinh dưỡng<span class="arrow">⌄</span></div>
                <div class="filter-item">Tăng cân</div>
                <div class="filter-item">Phát triển trí não</div>
            </div>

            <div class="filter-divider"></div>

            <div class="filter-block">
                <div class="filter-title">Phương thức giao hàng<span class="arrow">⌄</span></div>
                <div class="filter-item">Giao nhanh 2h</div>
                <div class="filter-item">Giao tiêu chuẩn</div>
            </div>
        </aside>

        <!-- PRODUCT AREA -->
        <section class="product-area">

            <div class="product-grid">
                <!-- CARD 1 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp1.png" alt="Optimum Gold 1+">
                    </div>
                    <div class="product-name">
                     <a href="optimumgold.php">
                  Sữa bột dinh dưỡng Optimum Gold 1+ (trên 1 tuổi)
                     </a>
                        </div>

                    <div class="product-desc">
                        Công thức bổ sung HMO, DHA, Lutein hỗ trợ phát triển trí não và miễn dịch cho trẻ trên 1 tuổi.
                    </div>
                    <div class="product-meta">
                        Hộp 400 g – Mã: 451234
                    </div>
                </article>

                <!-- CARD 2 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp2.png" alt="">
                    </div>
                    <div class="product-name">
                        Optimum Gold 2 (6–12 tháng)
                    </div>
                    <div class="product-desc">
                        Tăng cường đề kháng, hỗ trợ tiêu hoá với lợi khuẩn Probiotics và chất xơ hoà tan FOS.
                    </div>
                    <div class="product-meta">
                        Hộp 800 g – Mã: 451235
                    </div>
                </article>

                <!-- CARD 3 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp3.png" alt="">
                    </div>
                    <div class="product-name">
                        YokoGold 3 (2–6 tuổi)
                    </div>
                    <div class="product-desc">
                        Sữa bột cao cấp giúp trẻ tăng chiều cao, cân nặng và phát triển toàn diện.
                    </div>
                    <div class="product-meta">
                        Hộp 900 g – Mã: 461201
                    </div>
                </article>

                <!-- CARD 4 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp4.png" alt="">
                    </div>
                    <div class="product-name">
                        YokoGold 4 (trên 6 tuổi)
                    </div>
                    <div class="product-desc">
                        Bổ sung Canxi, Vitamin D và K2 cho hệ xương chắc khoẻ, chiều cao vượt trội.
                    </div>
                    <div class="product-meta">
                        Hộp 1.2 kg – Mã: 471305
                    </div>
                </article>

                <!-- CARD 5 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp5.png" alt="">
                    </div>
                    <div class="product-name">
                        Optimum Gold 3 (1–2 tuổi)
                    </div>
                    <div class="product-desc">
                        Hỗ trợ hệ miễn dịch và tiêu hoá khỏe mạnh, giúp trẻ ăn ngon và ngủ sâu giấc.
                    </div>
                    <div class="product-meta">
                        Hộp 800 g – Mã: 451240
                    </div>
                </article>

                <!-- CARD 6 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp6.png" alt="">
                    </div>
                    <div class="product-name">
                        Dielac Alpha Gold 1
                    </div>
                    <div class="product-desc">
                        Công thức cải tiến với DHA, ARA, Choline giúp trẻ phát triển trí não trong giai đoạn đầu đời.
                    </div>
                    <div class="product-meta">
                        Hộp 400 g – Mã: 441122
                    </div>
                </article>

                <!-- CARD 7 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp7.png" alt="">
                    </div>
                    <div class="product-name">
                        Dielac Grow Plus Xanh
                    </div>
                    <div class="product-desc">
                        Dành cho trẻ thấp còi, suy dinh dưỡng, bổ sung năng lượng cao và đạm chất lượng.
                    </div>
                    <div class="product-meta">
                        Hộp 900 g – Mã: 441321
                    </div>
                </article>

                <!-- CARD 8 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp8.png" alt="">
                    </div>
                    <div class="product-name">
                        ColosGold 1+ (trên 1 tuổi)
                    </div>
                    <div class="product-desc">
                        Bổ sung kháng thể tự nhiên IgG từ sữa non, hỗ trợ miễn dịch khoẻ mạnh cho trẻ nhỏ.
                    </div>
                    <div class="product-meta">
                        Hộp 800 g – Mã: 481001
                    </div>
                </article>

                <!-- CARD 9 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp9.png" alt="">
                    </div>
                    <div class="product-name">
                        Optimum Gold 4 (trên 2 tuổi)
                    </div>
                    <div class="product-desc">
                        Hàm lượng DHA cao, kết hợp Vitamin và khoáng chất giúp trẻ học hỏi và vận động tốt.
                    </div>
                    <div class="product-meta">
                        Hộp 900 g – Mã: 451260
                    </div>
                </article>

                <!-- CARD 10 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp10.png" alt="">
                    </div>
                    <div class="product-name">
                        Dielac Alpha Gold 2 (6–12 tháng)
                    </div>
                    <div class="product-desc">
                        Bổ sung lợi khuẩn và chất xơ hoà tan hỗ trợ tiêu hoá, giảm táo bón cho bé.
                    </div>
                    <div class="product-meta">
                        Hộp 800 g – Mã: 441212
                    </div>
                </article>

                <!-- CARD 11 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp11.png" alt="">
                    </div>
                    <div class="product-name">
                        Dielac Grow Plus Đỏ
                    </div>
                    <div class="product-desc">
                        Công thức năng lượng cao, giàu Protein, giúp trẻ bắt kịp và tiếp tục đà tăng trưởng.
                    </div>
                    <div class="product-meta">
                        Hộp 900 g – Mã: 441335
                    </div>
                </article>

                <!-- CARD 12 -->
                <article class="product-card">
                    <div class="badge">Purity Award</div>
                    <div class="product-img">
                        <img src="img/sp12.png" alt="">
                    </div>
                    <div class="product-name">
                        ColosGold 3+ (trên 3 tuổi)
                    </div>
                    <div class="product-desc">
                        Kết hợp sữa non và dưỡng chất thiết yếu giúp bé phát triển thể chất và đề kháng.
                    </div>
                    <div class="product-meta">
                        Hộp 800 g – Mã: 481020
                    </div>
                </article>

            </div>

            <!-- PAGINATION (giống figma có số trang) -->
            <div class="pagination">
                <span class="active">1</span>
                <a>2</a>
                <a>3</a>
                <a>...</a>
                <a>5</a>
            </div>

        </section>
    </div>
</div>

<!-- =============== FOOTER =============== -->
<footer class="footer">
    <div class="footer-inner">

        <!-- COMPANY INFO -->
        <div class="footer-company">
            <h3>CÔNG TY CỔ PHẦN SỮA VIỆT NAM</h3>
            <p>Địa chỉ trụ sở: 10 Tân Trào, Phường Tân Phú, Quận 7, Thành phố Hồ Chí Minh</p>
            <p>Đại diện pháp luật: Mai Kiều Liên</p>
            <p>Điện thoại: 1900 636 979</p>
            <p>Fax: (028) 5416 1226</p>
            <p>Email: vinamilk@vinamilk.com.vn</p>
            <p>MST: 0300588569</p>

            <div class="footer-social">
                <img src="img/fb.png" alt="">
                <img src="img/yt.png" alt="">
                <img src="img/insta.png" alt="">
                <img src="img/tiktok.png" alt="">
            </div>
        </div>

        <!-- COLS -->
        <div class="footer-col">
            <h4>SẮM SỮA</h4>
            <a href="#">Bán chạy</a>
            <a href="#">Ưu đãi</a>
            <a href="#">Cửa hàng</a>
            <a href="#">Công bố</a>
        </div>

        <div class="footer-col">
            <h4>LUÔN ĐỂ TÂM</h4>
            <a href="#">Bền vững</a>
            <a href="#">Công nghệ</a>
            <a href="#">Nghiên cứu</a>
        </div>

        <div class="footer-col">
            <h4>LUÔN LÀ VINAMILK</h4>
            <a href="#">Từ 1976</a>
            <a href="#">Nguồn dinh dưỡng</a>
            <a href="#">Cùng một nhà</a>
            <a href="#">Chất Vinamilk</a>
        </div>

        <div class="footer-col">
            <h4>LUÔN VUI KHOẺ</h4>
            <a href="#">Đẹp da – Đẹp dáng</a>
            <a href="#">Thông tin dinh dưỡng</a>
            <a href="#">Góc chuyên gia</a>
            <a href="#">Công thức món ngon</a>
        </div>

        <div class="footer-col">
            <h4>LUÔN CÙNG BẠN</h4>
            <a href="#">Truyền thông</a>
            <a href="#">Tin tức & Sự kiện</a>
            <a href="#">Nhà đầu tư</a>
            <a href="#">Mời vào đội</a>
            <a href="#">Liên hệ</a>
        </div>

        <div class="footer-col">
            <h4>LUÔN HỖ TRỢ</h4>
            <a href="#">Đổi trả</a>
            <a href="#">Thanh toán</a>
            <a href="#">Giao hàng</a>
            <a href="#">Nhận quà</a>
            <a href="#">Tra cứu hóa đơn</a>
        </div>

        <!-- SIDE -->
        <div class="footer-side">
            <button class="lang-btn">Tiếng Việt ⌄</button>
            <div class="cert-box">
                <img src="img/logoCCDV.png" alt="">
                <img src="img/boct.png" alt="">
            </div>
        </div>

    </div>

    <div class="footer-legal">
        Bản quyền thuộc về Vinamilk © 2025 – Điều khoản sử dụng | Chính sách bảo mật | Quy chế hoạt động<br>
        Số giấy chứng nhận đăng ký doanh nghiệp: 0300588569. Cấp lần đầu ngày: 20/11/2003. Nơi cấp: Sở Tài chính Thành phố Hồ Chí Minh.<br>
        Giấy phép kinh doanh dịch vụ thương mại điện tử số: 0300588569/KD-0596. Cấp lần đầu ngày 25/06/2024. Nơi cấp: Sở Công thương TP. Hồ Chí Minh.
    </div>

    <div class="footer-big-logo">
        <h1 class="footer-logo">Vinamilk</h1>
        <div class="footer-est-row">
            <span class="footer-est">EST</span>
            <span class="footer-year">1976</span>
        </div>
    </div>
</footer>

</body>
</html>
