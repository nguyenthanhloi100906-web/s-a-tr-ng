<?php /* optimum-gold.php – trang chi tiết sản phẩm */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Optimum Gold (trên 1 tuổi) – Vinamilk</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, sans-serif;
        }
        body{
            background:#FFFDF5;
            color:#002B8E;
        }
        a{text-decoration:none;color:inherit;}
        ul{list-style:none;}

        /* ================= TOPBAR ================= */
        .topbar{
            background:#0028D3;
            color:#fff;
            font-size:14px;
            text-align:center;
            padding:6px 0;
        }

        /* ================= HEADER ================= */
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
        .nav a:hover{opacity:.8;}
        .icons{
            display:flex;
            gap:18px;
            align-items:center;
        }
        .icons img{
            width:20px;height:20px;object-fit:contain;cursor:pointer;
        }

        /* ================= PAGE WRAPPER ================= */
        .page-wrapper{
            max-width:1280px;
            margin:32px auto 80px auto;
        }

        .breadcrumb{
            font-size:13px;
            color:#6070a1;
            margin-bottom:12px;
        }
        .breadcrumb span{cursor:pointer;}
        .breadcrumb span:hover{text-decoration:underline;}

        .product-title{
            font-size:40px;
            font-weight:700;
            margin-bottom:6px;
        }
        .product-sub{
            font-size:16px;
            margin-bottom:24px;
        }

        /* ================= TOP PRODUCT AREA ================= */
        .product-top{
            display:flex;
            gap:48px;
            align-items:flex-start;
        }

        /* LEFT GALLERY */
        .gallery{
            width:280px;
        }
        .main-img{
            border:1px solid #E3E6EF;
            background:#fff;
            padding:12px;
            width:100%;
            height:360px;
            display:flex;
            align-items:center;
            justify-content:center;
        }
        .main-img img{
            max-width:100%;
            max-height:100%;
            object-fit:contain;
        }
        .thumbs{
            margin-top:12px;
            display:flex;
            flex-direction:column;
            gap:8px;
        }
        .thumb{
            width:52px;
            height:70px;
            border:1px solid #E3E6EF;
            background:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            cursor:pointer;
        }
        .thumb img{
            max-width:90%;
            max-height:90%;
        }

        /* RIGHT INFO */
        .info{
            flex:1;
        }
        .short-desc{
            font-size:14px;
            color:#4a5c8c;
            line-height:1.5;
            margin-bottom:18px;
        }

        .sku-line{
            font-size:13px;
            color:#7b88aa;
            margin-bottom:6px;
        }

        .weight-table{
            width:100%;
            border-collapse:collapse;
            margin:12px 0 4px 0;
            font-size:13px;
        }
        .weight-table th,
        .weight-table td{
            border:1px solid #D5DBEA;
            padding:8px 10px;
            text-align:left;
        }
        .weight-table th{
            background:#EEF3FF;
            font-weight:600;
        }
        .weight-table td.price{
            text-align:right;
            font-weight:600;
        }

        .note-line{
            font-size:12px;
            color:#7b88aa;
            margin-bottom:12px;
        }

        .buy-row{
            display:flex;
            align-items:center;
            gap:16px;
            margin:10px 0 18px 0;
        }
        .qty-box{
            display:flex;
            border:1px solid #D5DBEA;
            width:120px;
            height:40px;
        }
        .qty-box button{
            width:32px;
            border:none;
            background:#EEF3FF;
            cursor:pointer;
            font-size:18px;
            color:#002B8E;
        }
        .qty-box input{
            flex:1;
            border:none;
            outline:none;
            text-align:center;
        }

        .btn-add{
            background:#0028D3;
            color:#fff;
            border:none;
            padding:10px 32px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
        }
        .btn-add:hover{opacity:.9;}

        .policy-list{
            font-size:12px;
            color:#7b88aa;
            margin-top:8px;
        }

        /* ================= “CÓ GÌ ĐẶC SẮC” ================= */
        .feature-section{
            margin-top:60px;
            padding:40px 48px;
            background:#F3F7FF;
            text-align:center;
        }
        .award-logo{
            font-size:11px;
            text-transform:uppercase;
            color:#7b88aa;
            margin-bottom:8px;
        }
        .award-logo img{
            height:48px;
            margin-bottom:6px;
        }
        .feature-title{
            font-size:22px;
            font-weight:700;
            margin:18px 0 24px 0;
        }
        .feature-grid{
            display:flex;
            justify-content:center;
            gap:40px;
            margin-bottom:24px;
        }
        .feature-item{
            width:210px;
        }
        .feature-circle{
            width:80px;
            height:80px;
            border-radius:50%;
            border:2px solid #0028D3;
            margin:0 auto 10px auto;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:32px;
        }
        .feature-item h4{
            font-size:14px;
            margin-bottom:6px;
        }
        .feature-item p{
            font-size:13px;
            color:#4a5c8c;
            line-height:1.5;
        }
        .feature-text{
            max-width:680px;
            margin:0 auto;
            font-size:13px;
            color:#4a5c8c;
            text-align:left;
            line-height:1.5;
        }

        /* ================= HMO HERO ================= */
        .hmo-section{
            margin-top:60px;
            background:#FFE7A9 url('img/optimum-hmo-bg.png') center top/cover no-repeat;
            padding:40px 0 20px 0;
        }
        .hmo-inner{
            max-width:820px;
            margin:0 auto;
            display:flex;
            gap:32px;
            align-items:center;
        }
        .hmo-left{
            flex:1;
            font-size:13px;
            color:#4a4120;
        }
        .hmo-left h3{
            font-size:20px;
            margin-bottom:10px;
        }
        .hmo-left ul{
            list-style:disc;
            margin-left:18px;
            line-height:1.6;
        }
        .hmo-product{
            width:200px;
            text-align:center;
        }
        .hmo-product img{
            max-width:100%;
        }

        /* ================= COMPARISON ================= */
        .compare-section{
            margin-top:60px;
            text-align:center;
        }
        .compare-section h3{
            font-size:20px;
            margin-bottom:4px;
        }
        .compare-section p{
            font-size:13px;
            color:#4a5c8c;
            margin-bottom:18px;
        }
        .compare-table{
            width:100%;
            max-width:780px;
            margin:0 auto 32px auto;
            border-collapse:collapse;
            font-size:12px;
        }
        .compare-table th,
        .compare-table td{
            border:1px solid #D5DBEA;
            padding:8px 8px;
        }
        .compare-table th{
            background:#EEF3FF;
        }
        .compare-dot{
            width:8px;height:8px;border-radius:50%;margin:0 auto;background:#0028D3;
        }

        /* ================= RECOMMEND ================= */
        .recommend-section{
            margin-top:40px;
        }
        .recommend-section h3{
            text-align:center;
            font-size:20px;
            margin-bottom:24px;
        }
        .recommend-grid{
            display:flex;
            justify-content:center;
            gap:32px;
        }
        .rec-card{
            width:180px;
            text-align:center;
            font-size:12px;
        }
        .rec-img{
            height:160px;
            border:1px solid #D5DBEA;
            background:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            margin-bottom:8px;
        }
        .rec-img img{
            max-width:100%;max-height:100%;object-fit:contain;
        }
        .rec-name{
            font-weight:600;
            line-height:1.3;
            margin-bottom:4px;
        }
        .rec-desc{
            color:#4a5c8c;
            line-height:1.4;
        }

        /* ================= FOOTER (RÚT GỌN) ================= */
        .footer{
            margin-top:60px;
            padding:40px 0 60px 0;
            background:#FFFDF5;
            border-top:1px solid #E3E6EF;
        }
        .footer-inner{
            max-width:1280px;
            margin:0 auto;
            display:flex;
            gap:40px;
            font-size:12px;
            color:#4a5c8c;
        }
        .footer-col h4{
            font-size:12px;
            font-weight:700;
            margin-bottom:6px;
        }
        .footer-col a{
            display:block;
            margin:2px 0;
        }
        .footer-logo{
            margin-top:32px;
            text-align:center;
            font-size:42px;
            font-weight:700;
        }
        .footer-logo span{
            display:block;
            font-size:14px;
            letter-spacing:4px;
        }

        @media (max-width:992px){
            .product-top{flex-direction:column;}
            .gallery{width:220px;}
            .hmo-inner{flex-direction:column;align-items:flex-start;padding:0 20px;}
            .recommend-grid{flex-wrap:wrap;}
            .footer-inner{flex-wrap:wrap;padding:0 20px;}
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

<!-- ============== PAGE CONTENT ============== -->
<div class="page-wrapper">

    <div class="breadcrumb">
        <span>Sản phẩm</span> &gt;
        <span>Sữa Bột Trẻ Em</span> &gt;
        <span>Optimum Gold (trên 1 tuổi)</span>
    </div>

    <h1 class="product-title">Optimum Gold (trên 1 tuổi)</h1>
    <p class="product-sub">Công thức chứa 6 HMO – hỗ trợ miễn dịch & tiêu hoá cho trẻ trên 1 tuổi</p>

    <!-- TOP -->
    <div class="product-top">

        <!-- GALLERY -->
        <div class="gallery">
            <div class="main-img">
                <img src="img/optimum-main.png" alt="Optimum Gold (trên 1 tuổi)">
            </div>
            <div class="thumbs">
                <div class="thumb"><img src="img/optimum-main.png" alt=""></div>
                <div class="thumb"><img src="img/optimum-side1.png" alt=""></div>
                <div class="thumb"><img src="img/optimum-side2.png" alt=""></div>
                <div class="thumb"><img src="img/optimum-main.png" alt=""></div>
            </div>
        </div>

        <!-- INFO -->
        <div class="info">
            <div class="short-desc">
                Sữa bột dinh dưỡng Optimum Gold (trên 1 tuổi) với công thức chứa 6 HMO kết hợp hệ men vi sinh
                và chất xơ hoà tan, hỗ trợ miễn dịch, tiêu hoá và phát triển trí não cho trẻ nhỏ.
            </div>

            <div class="sku-line">Mã sản phẩm: 451234 &nbsp;|&nbsp; Thương hiệu: Vinamilk</div>

            <table class="weight-table">
                <tr>
                    <th>Quy cách</th>
                    <th>Phù hợp</th>
                    <th class="price">Giá</th>
                </tr>
                <tr>
                    <td>Hộp 400 g</td>
                    <td>Thử lần đầu</td>
                    <td class="price">145.000 đ</td>
                </tr>
                <tr>
                    <td>Hộp 800 g</td>
                    <td>Dùng thường xuyên</td>
                    <td class="price">275.000 đ</td>
                </tr>
                <tr>
                    <td>Hộp 1.5 kg</td>
                    <td>Tiết kiệm</td>
                    <td class="price">475.000 đ</td>
                </tr>
            </table>

            <div class="note-line">Giá đã bao gồm VAT. Có thể thay đổi theo từng thời điểm khuyến mãi.</div>

            <div class="buy-row">
                <div class="qty-box">
                    <button type="button">-</button>
                    <input type="text" value="1">
                    <button type="button">+</button>
                </div>

                <button class="btn-add">Thêm vào giỏ hàng</button>
            </div>

            <div class="policy-list">
                Giao hàng tiêu chuẩn trên toàn quốc – Miễn phí đơn từ 299.000 đ.  
                Đổi trả trong vòng 7 ngày nếu sản phẩm lỗi do nhà sản xuất.
            </div>
        </div>
    </div>

    <!-- ========== FEATURE SECTION ========== -->
    <section class="feature-section">
        <div class="award-logo">
            <img src="img/award.png" alt="Award">
            Clean Label Project – Purity Award
        </div>

        <h2 class="feature-title">Có gì đặc sắc</h2>

        <div class="feature-grid">
            <div class="feature-item">
                <div class="feature-circle">↑</div>
                <h4>Cải thiện miễn dịch</h4>
                <p>6 HMO kết hợp lợi khuẩn và chất xơ hoà tan FOS giúp hỗ trợ hệ miễn dịch & giảm nguy cơ nhiễm khuẩn đường ruột.</p>
            </div>
            <div class="feature-item">
                <div class="feature-circle">🧠</div>
                <h4>Phát triển trí não</h4>
                <p>DHA, Lutein, Choline và Taurine hỗ trợ phát triển não bộ, tăng khả năng ghi nhớ và học hỏi của trẻ.</p>
            </div>
            <div class="feature-item">
                <div class="feature-circle">⚖</div>
                <h4>Tăng trưởng toàn diện</h4>
                <p>Đạm whey, Canxi, Vitamin D & K2 giúp trẻ tăng cân, tăng chiều cao, xương chắc khoẻ.</p>
            </div>
        </div>

        <div class="feature-text">
            Công thức Optimum Gold được nghiên cứu phù hợp với thể trạng trẻ em Việt Nam, bổ sung thêm 26
            vitamin và khoáng chất thiết yếu. Sản phẩm không sử dụng chất bảo quản, đạt chứng nhận Purity Award
            uy tín của Clean Label Project (USA).
        </div>
    </section>

    <!-- ========== HMO HERO BANNER ========== -->
    <section class="hmo-section">
        <div class="hmo-inner">
            <div class="hmo-left">
                <h3>Công thức chứa 6 HMO đầu tiên tại Việt Nam</h3>
                <ul>
                    <li>6 HMO với cấu trúc tương tự HMO tự nhiên trong sữa mẹ, giúp hỗ trợ miễn dịch đường ruột.</li>
                    <li>Đạm whey giàu α-lactalbumin dễ tiêu hoá, giúp trẻ hấp thu tốt hơn.</li>
                    <li>Kết hợp chất xơ hoà tan FOS & Inulin giúp phân mềm, giảm táo bón.</li>
                    <li>DHA, Choline, Taurine, Lutein hỗ trợ phát triển thị giác và trí não.</li>
                </ul>
            </div>
            <div class="hmo-product">
                <img src="img/optimum-banner-can.png" alt="">
            </div>
        </div>
    </section>

    <!-- ========== COMPARISON ========== -->
    <section class="compare-section">
        <h3>Không phải sữa bột trẻ em nào cũng như nhau</h3>
        <p>So sánh nhanh Optimum Gold với các lựa chọn phổ biến khác</p>

        <table class="compare-table">
            <tr>
                <th></th>
                <th>Optimum Gold</th>
                <th>Sữa phổ thông</th>
                <th>Sữa bột cao năng lượng</th>
            </tr>
            <tr>
                <td>Có chứa 6 HMO</td>
                <td><div class="compare-dot"></div></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td>Bổ sung DHA, Lutein, Choline</td>
                <td><div class="compare-dot"></div></td>
                <td><div class="compare-dot"></div></td>
                <td></td>
            </tr>
            <tr>
                <td>Hỗ trợ tiêu hoá & giảm táo bón</td>
                <td><div class="compare-dot"></div></td>
                <td></td>
                <td><div class="compare-dot"></div></td>
            </tr>
            <tr>
                <td>Thích hợp dùng lâu dài</td>
                <td><div class="compare-dot"></div></td>
                <td><div class="compare-dot"></div></td>
                <td><div class="compare-dot"></div></td>
            </tr>
        </table>
    </section>

    <!-- ========== RECOMMEND ========== -->
    <section class="recommend-section">
        <h3>Dành riêng cho bạn</h3>

        <div class="recommend-grid">
            <article class="rec-card">
                <div class="rec-img"><img src="img/rec1.png" alt=""></div>
                <div class="rec-name">Dielac Grow Plus 1+ (trên 1 tuổi)</div>
                <div class="rec-desc">Dành cho trẻ thấp còi, suy dinh dưỡng; giàu năng lượng và đạm.</div>
            </article>

            <article class="rec-card">
                <div class="rec-img"><img src="img/rec2.png" alt=""></div>
                <div class="rec-name">YokoGold 3 (2–6 tuổi)</div>
                <div class="rec-desc">Hỗ trợ tăng chiều cao, cân nặng và sức đề kháng.</div>
            </article>

            <article class="rec-card">
                <div class="rec-img"><img src="img/rec3.png" alt=""></div>
                <div class="rec-name">Optimum Colos Gold (trên 1 tuổi)</div>
                <div class="rec-desc">Bổ sung kháng thể IgG từ sữa non, tăng cường miễn dịch cho bé hay ốm.</div>
            </article>
        </div>
    </section>

</div> <!-- /page-wrapper -->

<!-- ========== FOOTER ========== -->
<footer class="footer">
    <div class="footer-inner">
        <div class="footer-col" style="flex:2;">
            <h4>CÔNG TY CỔ PHẦN SỮA VIỆT NAM</h4>
            <p>Địa chỉ: 10 Tân Trào, P. Tân Phú, Q.7, TP. Hồ Chí Minh</p>
            <p>Điện thoại: 1900 636 979</p>
            <p>Email: vinamilk@vinamilk.com.vn</p>
            <p>MST: 0300588569</p>
        </div>

        <div class="footer-col">
            <h4>SẮM SỮA</h4>
            <a>Bán chạy</a>
            <a>Ưu đãi</a>
            <a>Cửa hàng</a>
            <a>Công bố</a>
        </div>

        <div class="footer-col">
            <h4>LUÔN ĐỂ TÂM</h4>
            <a>Bền vững</a>
            <a>Công nghệ</a>
            <a>Nghiên cứu</a>
        </div>

        <div class="footer-col">
            <h4>LUÔN LÀ VINAMILK</h4>
            <a>Từ 1976</a>
            <a>Nguồn dinh dưỡng</a>
            <a>Cùng một nhà</a>
            <a>Chất Vinamilk</a>
        </div>
    </div>

    <div class="footer-logo">
        Vinamilk
        <span>EST 1976</span>
    </div>
</footer>

</body>
</html>
