<!DOCTYPE html>

<html lang="vi">

<meta http-equiv="content-type" content="text/html;charset=UTF-8" />

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta content="document" name="resource-type" />
  <meta name="google-site-verification" content="xJRACUwSEGRHqPYp2JS3dKTp-1cW2bi05jBq-Nowix8" />
  <meta name="robots" content="index, follow" />
  <meta name="author" content="Điện Máy Phan Hòa">
  <meta name="publisher" content="Điện Máy Phan Hòa">
  <meta name="keywords" content="Điện Máy Phan Hòa, Mua hàng tại kho, siêu thị điện máy, điện máy Phan Hòa" />
  <link rel="shortcut icon" href="{{ asset('user/media/banner/logo_dienmayphanhoa_1.png') }}" type="image/x-icon" />
  <title>@stack('title')</title>
  @stack('schema')

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">

  <meta name="description" content="@yield('meta_description', 'Điện Máy Phan Hòa Cam Kết Tất Cả Sản Phẩm Chính Hãng, Nguyên Thùng Nguyên Kiện Hàng Mới 100%. Các Sản Phẩm Điện Máy Như Máy Lạnh, Máy Giặt Và Nhiều Thiết Bị Gia Dụng Khác. Bảo Hànnh Chính Hãng.')" />

  @php
    $canonical = url()->current();
    $canonical = rtrim($canonical, '/');
    if ($canonical === url('')) {
      $canonical = url('/');
    }
  @endphp
  <link rel="canonical" href="{{ $canonical }}" />

  <link rel="stylesheet" href="{{ asset('user/css/script/smain_css.css') }}" />
  <link rel="stylesheet" href="{{ asset('user/css/script/home_bn.css') }}" />
  <link rel="stylesheet" href="{{ asset('user/css/script/slide.css') }}" />
  <link rel="stylesheet" href="{{ asset('user/css/icon_contact.css') }}" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <!-- bxSlider CSS & JS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.css">
  <script src="https://cdn.jsdelivr.net/bxslider/4.2.12/jquery.bxslider.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=AW-17791103619"></script>
  <script>
    (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-M2DF27GB');
  </script>

  <style>
    .pagination { display: flex; justify-content: center; padding: 10px 0; }
    .pagination li { list-style: none; margin: 0 5px; }
    .pagination li a, .pagination li span { padding: 8px 12px; text-decoration: none; background-color: #f4f4f4; border: 1px solid #ddd; border-radius: 4px; color: #333; }
    .pagination li.active span { background-color: #007bff; color: white; border-color: #007bff; }
    .search-result-item { display: flex; align-items: flex-start; padding: 10px; border-bottom: 1px solid #eee; }
    .search-result-item a { display: flex; text-decoration: none; color: inherit; }
    .product-image { width: 100px; height: 100px; object-fit: cover; margin-right: 15px; }
    .product-details { display: flex; flex-direction: column; justify-content: center; }
    .product-name { font-size: 16px; font-weight: bold; margin: 0; }
    .product-price-sale { color: #ff5733; margin-top: 5px; }
    .product .img img { width: 100%; height: 100%; object-fit: contain; }

    /* Mobile Menu Styles */
    .menu-link-wrapper { display: flex; justify-content: space-between; align-items: center; }
    .menu-link-wrapper .menu-link { flex-grow: 1; padding: 12px 15px; }
    .menu-link-wrapper .submenu-toggle { background: none; border: none; cursor: pointer; padding: 12px 15px; flex-shrink: 0; color: #333; }
    button[data-toggle].is-open>.toggle-icon { transform: rotate(90deg); }
    .toggle-icon { transition: transform 0.2s ease-in-out; }
    .header-mb {}
    .header-content { display: flex; justify-content: space-between; align-items: center; max-width: 400px; margin: 0 auto; }
    .menu-toggle { background: none; border: none; color: #e80e0e; font-size: 25px; padding-left: 0.5rem; transition: background-color 0.3s; }
    .menu-toggle:hover { background-color: rgba(255, 255, 255, 0.1); }
    .menu-overlay { position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.5); z-index: 1500; opacity: 0; visibility: hidden; transition: all 0.3s ease; }
    .menu-overlay.active { opacity: 1; visibility: visible; }
    .mobile-menu { position: fixed; top: 0; left: -320px; width: 320px; height: 100%; background-color: white; z-index: 2000; transition: left 0.3s ease; box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1); display: flex; flex-direction: column; }
    .mobile-menu.active { left: 0; }
    .menu-header { background: linear-gradient(135deg, #fe0000, #00bafe8c); color: white; padding: 1.5rem; display: flex; justify-content: space-between; align-items: center; }
    .menu-title { display: flex; align-items: center; gap: 0.5rem; font-weight: 600; }
    .menu-close { background: none; border: none; color: white; font-size: 1.2rem; cursor: pointer; padding: 0.5rem; border-radius: 4px; transition: background-color 0.3s; }
    .menu-close:hover { background-color: rgba(255, 255, 255, 0.1); }
    .menu-content { flex: 1; overflow-y: auto; display: flex; flex-direction: column; }
    .menu-list { list-style: none; }
    .menu-item { border-bottom: 1px solid #f1f5f9; }
    .menu-link { display: flex; align-items: center; justify-content: space-between; width: 100%; padding: 1rem; text-decoration: none; color: #374151; background: none; border: none; cursor: pointer; transition: all 0.3s ease; }
    .menu-link:hover { background-color: #f8fafc; color: #2563eb; }
    .menu-link-content { display: flex; align-items: center; gap: 0.75rem; }
    .menu-link i { width: 20px; text-align: center; }
    .level-1>.menu-item>.menu-link { font-weight: 600; padding-left: 1rem; }
    .level-1>.menu-item>.menu-link i { color: #2563eb; }
    .level-2>.menu-item>.menu-link { padding-left: 2rem; font-weight: 500; font-size: 0.9rem; }
    .level-2>.menu-item>.menu-link i { color: #2563eb; }
    .level-3>.menu-item>.menu-link { padding-left: 0.5rem; font-size: 0.85rem; color: #6b7280; }
    .level-3>.menu-item>.menu-link:hover { color: #2563eb; }
    .toggle-icon { font-size: 0.8rem; color: #9ca3af; transition: transform 0.3s ease; }
    .menu-item.active>.menu-link .toggle-icon { transform: rotate(90deg); }
    .submenu { display: none; max-height: 0; overflow: hidden; transition: max-height 0.3s ease; background-color: #fafbfc; }
    .submenu.active { max-height: 1000px; }
    .level-2.active { border-left: 3px solid #e5e7eb; margin-left: 1rem; }
    .level-3.active { border-left: 2px solid #f3f4f6; margin-left: 2rem; }
    .menu-footer { border-top: 1px solid #e5e7eb; background-color: #f8fafc; padding: 1rem; }
    .contact-info { display: flex; flex-direction: column; gap: 0.5rem; }
    .contact-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: #6b7280; }
    .contact-item i { width: 16px; color: #2563eb; }
    .main-content { margin-top: 80px; padding: 2rem 1rem; max-width: 400px; margin-left: auto; margin-right: auto; }
    .welcome-section { text-align: center; padding: 2rem 0; background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); margin-bottom: 2rem; }
    .welcome-icon { font-size: 4rem; color: #2563eb; margin-bottom: 1rem; }
    .welcome-section h2 { font-size: 1.5rem; font-weight: 700; color: #1f2937; margin-bottom: 0.5rem; }
    .welcome-section p { color: #6b7280; margin-bottom: 1.5rem; }
    .cta-button { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; border: none; padding: 0.75rem 2rem; border-radius: 8px; font-weight: 600; cursor: pointer; transition: transform 0.2s; }
    .cta-button:hover { transform: translateY(-2px); }
    .stats-section { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .stat-item { background: white; padding: 1.5rem; border-radius: 12px; text-align: center; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05); }
    .stat-item:first-child { background: linear-gradient(135deg, #dbeafe, #bfdbfe); }
    .stat-item:first-child i { color: #2563eb; }
    .stat-item:last-child { background: linear-gradient(135deg, #dcfce7, #bbf7d0); }
    .stat-item:last-child i { color: #16a34a; }
    .stat-item i { font-size: 2rem; margin-bottom: 0.5rem; }
    .stat-number { font-size: 2rem; font-weight: 700; margin-bottom: 0.25rem; }
    .stat-item:first-child .stat-number { color: #2563eb; }
    .stat-item:last-child .stat-number { color: #16a34a; }
    .stat-label { font-size: 0.85rem; color: #6b7280; }
    @media (max-width: 500px) {
      .mobile-menu { width: 65%; }
      .mobile-menu.active { left: 0; }
    }
    @keyframes slideIn {
      from { opacity: 0; transform: translateX(-20px); }
      to { opacity: 1; transform: translateX(0); }
    }
    .submenu.active .menu-item { animation: slideIn 0.3s ease forwards; }
    /* Quick Add Cart Styles */
    .product { position: relative; }
    .quick-add-cart {
      position: absolute;
      top: 10px;
      right: 10px;
      width: 35px;
      height: 35px;
      background: rgba(255, 255, 255, 0.9);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fe0000;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      cursor: pointer;
      transition: all 0.3s ease;
      z-index: 10;
      border: 1px solid #eee;
    }
    .quick-add-cart:hover {
      background: #fe0000;
      color: #fff;
      transform: scale(1.1);
      box-shadow: 0 4px 15px rgba(254, 0, 0, 0.3);
    }
    .quick-add-cart i { font-size: 16px; }

    /* Mini Cart Modal Styles */
    .mini-cart-modal {
      display: none;
      position: fixed;
      z-index: 9999;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      backdrop-filter: blur(3px);
    }
    .mini-cart-content {
      background-color: #fefefe;
      margin: 10% auto;
      width: 90%;
      max-width: 500px;
      border-radius: 12px;
      box-shadow: 0 5px 30px rgba(0,0,0,0.3);
      animation: modalSlideDown 0.3s ease-out;
      overflow: hidden;
      position: relative;
    }
    @keyframes modalSlideDown {
      from { transform: translateY(-50px); opacity: 0; }
      to { transform: translateY(0); opacity: 1; }
    }
    .mini-cart-header {
      padding: 15px 20px;
      background: #fe0000;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .mini-cart-header h3 { margin: 0; font-size: 18px; }
    .close-mini-cart { font-size: 28px; font-weight: bold; cursor: pointer; line-height: 1; }
    .mini-cart-body { padding: 0; max-height: 400px; overflow-y: auto; }
    .mini-cart-items { padding: 10px 0; }
    .mini-cart-item {
      display: flex;
      padding: 15px 20px;
      border-bottom: 1px solid #eee;
      align-items: center;
    }
    .item-img { width: 60px; height: 60px; flex-shrink: 0; border: 1px solid #eee; border-radius: 4px; overflow: hidden; }
    .item-img img { width: 100%; height: 100%; object-fit: contain; }
    .item-info { flex-grow: 1; padding: 0 15px; }
    .item-name { margin: 0 0 5px; font-weight: bold; font-size: 14px; color: #333; }
    .item-price { margin: 0; color: #fe0000; font-weight: 600; font-size: 14px; }
    .item-remove { color: #999; cursor: pointer; transition: color 0.2s; }
    .item-remove:hover { color: #fe0000; }
    .mini-cart-total {
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      font-weight: bold;
      font-size: 16px;
      border-top: 2px solid #eee;
      background: #f9f9f9;
    }
    .total-price { color: #fe0000; }
    .mini-cart-footer { padding: 20px; display: flex; flex-direction: column; gap: 10px; }
    .btn-go-to-cart {
      display: block;
      width: 100%;
      padding: 12px;
      text-align: center;
      background: #fe0000;
      color: white;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      transition: background 0.2s;
    }
    .btn-go-to-cart:hover { background: #cc0000; color: white; }
    .empty-mini-cart { padding: 40px 20px; text-align: center; color: #999; }
    .empty-mini-cart i { font-size: 48px; margin-bottom: 15px; display: block; }
  </style>
</head>

<body class="module-home view-homepage" style="height: 100%;">

  <div class="wrapper">

    <div class="header">
      @if(session('success'))
        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 15px; text-align: center; border-bottom: 1px solid #c3e6cb;">
          {{ session('success') }}
        </div>
      @endif
      @if(session('error'))
        <div class="alert alert-danger" style="background: #f8d7da; color: #721c24; padding: 15px; text-align: center; border-bottom: 1px solid #f5c6cb;">
          {{ session('error') }}
        </div>
      @endif

      <div class="wrap">

        <a class="logo" href="/">

          @if(Request::is('/'))

          <!-- Only show the h1 tag on the homepage -->

          <h1 class="format" style="margin: 0px">

            <img src="{{ asset('user/media/banner/logo_dienmayphanhoa_.png') }}" alt="Dien May Phan Hoa" />

          </h1>

          @else

          <img src="{{ asset('user/media/banner/logo_dienmayphanhoa_.png') }}" alt="Dien May Phan Hoa" />

          @endif

        </a>

        <div class="box-search search">

          <form method="get" action="{{ route('search') }}" enctype="multipart/form-data" name="searchForm">

            <input name="q" id="input-search" class="ip1"
              placeholder="Tìm sản phẩm, danh mục hay thương hiệu mong muốn..." autocomplete="off"
              value="{{ request('q') }}" />

            <input class="btn" value="Tìm kiếm" type="submit" />

          </form>

          <div class="search-results" style="display: block; position: relative;">

            <div id="search-results-list" class="search-results-list" style="background: white; position: absolute; top: 100%; left: 0; width: 100%; z-index: 9999; box-shadow: 0 4px 6px rgba(0,0,0,0.1);"></div>

          </div>

        </div>
        <div class="cart">

          <a href="/gio-hang" rel="nofollow">

            <i class="fa fa-shopping-cart"></i>

            <span id="count_shopping_cart_store">{{ session('cart') ? count(session('cart')) : 0 }}</span>

          </a>

        </div>

        <div class="hotline">

          Liên Hệ:

          <span><a href="tel:0583593999" style="color: white;">0583 593 999</a></span>

        </div>

        <div class="account">

          <i class="fa fa-user"></i>

          <span><a rel="nofollow" href="">Đăng nhập</a></span>

          <a rel="nofollow" href="" class="tk-dn">

            Tài khoản và đơn hàng

          </a>

        </div>

        <div class="clear"></div>

      </div>

    </div>

    <section class="search_mb" style="padding-top: 5px;">

      <div class="box-search search-mobile">

        <header class="header-mb">

          <div class="header-content">

            <button class="menu-toggle" id="menuToggle">

              <i class="fas fa-bars"></i>

            </button>

          </div>

        </header>

        <div class="menu-overlay" id="menuOverlay"></div>



        <!-- Mobile Menu -->

        <nav class="mobile-menu" id="mobileMenu">

          <div class="menu-header">
            <div class="menu-title">
              <i class="fas fa-snowflake"></i>
              <span>Điện Máy Phan Hòa</span>
            </div>
            <button class="menu-close" id="menuClose">
              <i class="fas fa-times"></i>
            </button>
          </div>

          <div class="menu-content">
            <ul class="menu-list level-1">

              <li class="menu-item">
                <a href="{{ url('/') }}" class="menu-link">
                  <i class="fas fa-home"></i>
                  <span>Trang chủ</span>
                </a>
              </li>

              @foreach($headerCate as $cate)
              <li class="menu-item has-children">
                <div class="menu-link-wrapper">
                  <a href="{{ route('danh-muc', ['slug' => $cate->slug]) }}" class="menu-link">
                    <div class="menu-link-content">
                      <span style="font-weight: bold;">{{ $cate->name }}</span>
                    </div>
                  </a>
                  <button class="submenu-toggle" data-toggle="cate-{{ $cate->id }}">
                    <i class="fas fa-chevron-right toggle-icon"></i>
                  </button>
                </div>

                <ul class="submenu level-2" id="cate-{{ $cate->id }}">
                  @foreach($cate->brands as $brand)
                  <li class="menu-item has-children">
                    <div class="menu-link-wrapper">
                      <a href="{{ route('danh-muc-hang', ['slug' => $cate->slug, 'brandSlug' => $brand->slug]) }}"
                        class="menu-link">
                        <span style="font-weight: 000;">{{ $brand->name }}</span>
                      </a>
                      <button class="submenu-toggle" data-toggle="brand-{{ $brand->id }}">
                        <i class="fas fa-chevron-right toggle-icon"></i>
                      </button>
                    </div>

                    <ul class="submenu level-3" id="brand-{{ $brand->id }}">
                      @foreach($brand->products as $product)
                      <li class="menu-item has-children">
                        <a target="_blank" href="{{ route('product.details', $product->slug) }}" class="menu-link"
                          style="font-weight: 500;">
                          {{ $product->name }}
                        </a>
                      </li>
                      @endforeach
                    </ul>
                  </li>
                  @endforeach
                </ul>
              </li>
              @endforeach
              <li class="menu-item has-children">
                <button class="menu-link" data-toggle="services">
                  <div class="menu-link-content">
                    <i class="fas fa-wrench"></i>
                    <span>Dịch vụ</span>
                  </div>
                  <i class="fas fa-chevron-right toggle-icon"></i>
                </button>
                <ul class="submenu level-2" id="services">
                  <li class="menu-item has-children">
                    <button class="menu-link" data-toggle="installation">
                      <span>Lắp đặt</span>
                      <i class="fas fa-chevron-right toggle-icon"></i>
                    </button>
                    <ul class="submenu level-3" id="installation">
                      <li class="menu-item">
                        <a href="#" class="menu-link">Lắp đặt gia đình</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Lắp đặt văn phòng</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Lắp đặt nhà xưởng</a>
                      </li>
                    </ul>
                  </li>
                  <li class="menu-item has-children">
                    <button class="menu-link" data-toggle="maintenance">
                      <span>Bảo trì & Sửa chữa</span>
                      <i class="fas fa-chevron-right toggle-icon"></i>
                    </button>
                    <ul class="submenu level-3" id="maintenance">
                      <li class="menu-item">
                        <a href="#" class="menu-link">Vệ sinh máy lạnh</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Sửa chữa máy lạnh</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Nạp gas máy lạnh</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Hợp đồng bảo trì</a>
                      </li>
                    </ul>
                  </li>
                  <li class="menu-item has-children">
                    <button class="menu-link" data-toggle="warranty">
                      <span>Bảo hành</span>
                      <i class="fas fa-chevron-right toggle-icon"></i>
                    </button>
                    <ul class="submenu level-3" id="warranty">
                      <li class="menu-item">
                        <a href="#" class="menu-link">Chính sách bảo hành</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Tra cứu bảo hành</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Yêu cầu bảo hành</a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>

              <li class="menu-item has-children">
                <button class="menu-link" data-toggle="about">
                  <div class="menu-link-content">
                    <i class="fas fa-info-circle"></i>
                    <span>Về chúng tôi</span>
                  </div>
                  <i class="fas fa-chevron-right toggle-icon"></i>
                </button>
                <ul class="submenu level-2" id="about">
                  <li class="menu-item has-children">
                    <button class="menu-link" data-toggle="company">
                      <span>Công ty</span>
                      <i class="fas fa-chevron-right toggle-icon"></i>
                    </button>
                    <ul class="submenu level-3" id="company">
                      <li class="menu-item">
                        <a href="#" class="menu-link">Lịch sử phát triển</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Đội ngũ nhân viên</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Chứng nhận & Giải thưởng</a>
                      </li>
                    </ul>
                  </li>
                  <li class="menu-item has-children">
                    <button class="menu-link" data-toggle="locations">
                      <span>Hệ thống cửa hàng</span>
                      <i class="fas fa-chevron-right toggle-icon"></i>
                    </button>
                    <ul class="submenu level-3" id="locations">
                      <li class="menu-item">
                        <a href="#" class="menu-link">Hà Nội</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">TP. Hồ Chí Minh</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Đà Nẵng</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Các tỉnh khác</a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>

              <li class="menu-item has-children">
                <button class="menu-link" data-toggle="contact">
                  <div class="menu-link-content">
                    <i class="fas fa-phone"></i>
                    <span>Liên hệ</span>
                  </div>
                  <i class="fas fa-chevron-right toggle-icon"></i>
                </button>
                <ul class="submenu level-2" id="contact">
                  <li class="menu-item has-children">
                    <button class="menu-link" data-toggle="hotline">
                      <span>Hotline</span>
                      <i class="fas fa-chevron-right toggle-icon"></i>
                    </button>
                    <ul class="submenu level-3" id="hotline">
                      <li class="menu-item">
                        <a href="#" class="menu-link">Tư vấn bán hàng</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Hỗ trợ kỹ thuật</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Khiếu nại</a>
                      </li>
                    </ul>
                  </li>
                  <li class="menu-item has-children">
                    <button class="menu-link" data-toggle="online">
                      <span>Liên hệ trực tuyến</span>
                      <i class="fas fa-chevron-right toggle-icon"></i>
                    </button>
                    <ul class="submenu level-3" id="online">
                      <li class="menu-item">
                        <a href="#" class="menu-link">Chat trực tuyến</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Email</a>
                      </li>
                      <li class="menu-item">
                        <a href="#" class="menu-link">Form liên hệ</a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
            </ul>

            <div class="menu-footer">
              <div class="contact-info">
                <div class="contact-item">
                  <i class="fas fa-phone"></i>
                  <span>Hotline: <a href="tel:0583593999">0583 593 999</a></span>
                </div>
                <div class="contact-item">
                  <i class="fas fa-clock"></i>
                  <span>8:00 - 22:00 hàng ngày</span>
                </div>
                <div class="contact-item">
                  <i class="fas fa-map-marker-alt"></i>
                  <span>582 An Dương Vương, Phường 11, Quận 6, TP.Hồ Chí Minh</span>
                </div>
              </div>
            </div>
          </div>
        </nav>
        <form method="get" action="{{ route('search-mobile') }}" style="text-align: center;"
          enctype="multipart/form-data" name="searchForm">

          <input name="query_mb" id="input-search-mobile" class="ip1"
            placeholder="Tìm sản phẩm, danh mục hay thương hiệu mong muốn..." autocomplete="off"
            value="{{ request('query_mb') }}" style="width: 60%; height: 25px;" />

          <input class="btn" value="Tìm kiếm" type="submit" style="border-radius: 20px; background: #fe0000;" />

        </form>

        <div class="search-results-mobile">

          <div id="search-results-list-mobile" class="search-results-list-mobile" style="background: white;"></div>

        </div>

      </div>

    </section>

    {{-- @if(Request::is('/')) --}}

    <div class="navigation">

      <div class="wrap menu-top">

        <ul>

          @foreach ($headerCate as $category)

          <li class="js-menu-cat-item" data-id="{{ $category->id }}"
            data-url="{{ route('danh-muc', ['slug' => $category->slug]) }}">

            <a href="{{ route('danh-muc', ['slug' => $category->slug]) }}">

              <div>{{ $category->name }}</div>

              <!--<h2>{{ $category->name }}</h2>-->

            </a>

            <ul class="child">

              <li>

                <ul class="group">

                  <div class="grid-container">

                    @if ($category->slug === 'may-lanh')

                    <!-- Cột 1: Thương hiệu -->
                    <div class="column">

                      <span>Thương hiệu</span>
                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{
                          $brand->name }}</a></p>
                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <!-- Cột 2: Công suất -->

                    <div class="column">

                      <span>Công suất</span>

                      @php

                      $powerAttributes = collect();

                      $hasPower = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Công suất')

                      @php

                      $powerAttributes->push($attribute->attribute_value);

                      $hasPower = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasPower)

                      @php

                      $uniquePowerValues = $powerAttributes->unique();

                      @endphp

                      @foreach ($uniquePowerValues as $value)

                      <p>

                        <a href="{{ route('filter-products', ['slug' => $category->slug, 'capacity' => $value]) }}">

                          {{ $value }}

                        </a>

                      </p>

                      @endforeach

                      @endif

                    </div>

                    <!-- Cột 3: Xuất xứ -->

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php $originAttributes = collect();

                      $hasOrigin = false; @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php $originAttributes->push($attribute->attribute_value);

                      $hasOrigin = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasOrigin)

                      @php $uniqueOriginValues = $originAttributes->unique(); @endphp



                      @foreach ($uniqueOriginValues as $value)

                      <p>

                        <a href="{{ route('filter-products', ['slug' => $category->slug, 'origin' => $value]) }}">

                          {{ $value }}

                        </a>

                      </p>

                      @endforeach

                      @endif

                    </div>

                    <!-- Cột 4: Loại máy -->

                    <div class="column">

                      <span>Loại máy</span>

                      @php

                      $typeAttributes = collect();

                      $hasType = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Loại máy')

                      @php

                      $typeAttributes->push($attribute->attribute_value);

                      $hasType = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasType)

                      @php

                      $uniqueTypeValues = $typeAttributes->unique();

                      @endphp

                      @foreach ($uniqueTypeValues as $value)

                      <p>

                        <a href="{{ route('filter-products', ['slug' => $category->slug, 'loaimay' => $value]) }}">

                          {{ $value }}

                        </a>

                      </p>

                      @endforeach

                      @endif

                    </div>

                    @elseif ($category->slug ==='ti-vi')

                    <div class="column">

                      <span>Thương hiệu</span>

                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{

                          $brand->name }}</a></p>

                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <div class="column">

                      <span>Kích cỡ màn hình</span>

                      @php

                      $typeAttributes = collect();

                      $hasType = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Kích cỡ màn hình')

                      @php

                      $typeAttributes->push($attribute->attribute_value);

                      $hasType = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasType)

                      @php

                      $uniqueTypeValues = $typeAttributes->unique();

                      @endphp

                      @foreach ($uniqueTypeValues as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'inch' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Loại Tivi</span>

                      @php

                      $loaiAttributes = collect();

                      $hasLoai = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Loại Tivi')

                      @php

                      $loaiAttributes->push($attribute->attribute_value);

                      $hasLoai = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasLoai)

                      @php

                      $unLoai = $loaiAttributes->unique();

                      @endphp

                      @foreach ($unLoai as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Loai_tv' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Độ phân giải</span>

                      @php

                      $Do_pgAttributes = collect();

                      $hasDo_pg = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Độ phân giải')

                      @php

                      $Do_pgAttributes->push($attribute->attribute_value);

                      $hasDo_pg = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasDo_pg)

                      @php

                      $unDo_pg = $Do_pgAttributes->unique();

                      @endphp

                      @foreach ($unDo_pg as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Do_pg' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php

                      $Xuatxu_tvAttributes = collect();

                      $hasXuatxu_tv = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php

                      $Xuatxu_tvAttributes->push($attribute->attribute_value);

                      $hasXuatxu_tv = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasXuatxu_tv)

                      @php

                      $unDo_pg = $Xuatxu_tvAttributes->unique();

                      @endphp

                      @foreach ($unDo_pg as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Xuatxu_tv' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    @elseif ($category->slug ==='tu-lanh')

                    <!-- Cột 1: Thương hiệu -->

                    <div class="column">

                      <span>Thương hiệu</span>

                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{

                          $brand->name }}</a></p>

                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <div class="column">

                      <span>Số cánh</span>

                      @php

                      $socanhAttributes = collect();

                      $hassocanh = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Số cánh')

                      @php

                      $socanhAttributes->push($attribute->attribute_value);

                      $hassocanh = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hassocanh)

                      @php

                      $unSocanh = $socanhAttributes->unique();

                      @endphp

                      @foreach ($unSocanh as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'socanh' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Kiểu tủ</span>

                      @php

                      $kieu_tlAttributes = collect();

                      $hasKieutu = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Kiểu tủ')

                      @php

                      $kieu_tlAttributes->push($attribute->attribute_value);

                      $hasKieutu = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasKieutu)

                      @php

                      $unKieutu = $kieu_tlAttributes->unique();

                      @endphp

                      @foreach ($unKieutu as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'kieu_tl' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Tính năng</span>

                      @php

                      $tinhNangAttributes = collect();

                      $hastinhNang = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Tính năng')

                      @php

                      $tinhNangAttributes->push($attribute->attribute_value);

                      $hastinhNang = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hastinhNang)

                      @php

                      $untinhNang = $tinhNangAttributes->unique();

                      @endphp

                      @foreach ($untinhNang as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'tinhNang' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php

                      $Xuatxu_tlAttributes = collect();

                      $hasXuatxu_tl = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php

                      $Xuatxu_tlAttributes->push($attribute->attribute_value);

                      $hasXuatxu_tl = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasXuatxu_tl)

                      @php

                      $unXx = $Xuatxu_tlAttributes->unique();

                      @endphp

                      @foreach ($unXx as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Xuatxu_tl' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    @elseif ($category->slug ==='may-giat')

                    <!-- Cột 1: Thương hiệu -->

                    <div class="column">

                      <span>Thương hiệu</span>

                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{

                          $brand->name }}</a></p>

                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <div class="column">

                      <span>Khối lượng giặt</span>

                      @php

                      $khoiluong_mgAttributes = collect();

                      $hasKl = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Khối lượng giặt')

                      @php

                      $khoiluong_mgAttributes->push($attribute->attribute_value);

                      $hasKl = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasKl)

                      @php

                      $unKl = $khoiluong_mgAttributes->unique();

                      @endphp

                      @foreach ($unKl as $value)

                      <p><a
                          href="{{ route('filter-products', ['slug' => $category->slug, 'khoiluong_mg' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Loại máy</span>

                      @php

                      $loai_mgAttributes = collect();

                      $hasloai_mg = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Loại máy')

                      @php

                      $loai_mgAttributes->push($attribute->attribute_value);

                      $hasloai_mg = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasloai_mg)

                      @php

                      $unloai_mg = $loai_mgAttributes->unique();

                      @endphp

                      @foreach ($unloai_mg as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'loai_mg' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Tính năng</span>

                      @php

                      $tinhnang_mgAttributes = collect();

                      $hastinhnang_mg = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Tính năng')

                      @php

                      $tinhnang_mgAttributes->push($attribute->attribute_value);

                      $hastinhnang_mg = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hastinhnang_mg)

                      @php

                      $untinhnang_mg = $tinhnang_mgAttributes->unique();

                      @endphp

                      @foreach ($untinhnang_mg as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'tinhnang_mg' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Công nghệ</span>

                      @php

                      $congnghe_mgAttributes = collect();

                      $hascongnghe_mg = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Công nghệ')

                      @php

                      $congnghe_mgAttributes->push($attribute->attribute_value);

                      $hascongnghe_mg = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hascongnghe_mg)

                      @php

                      $uncongnghe_mg = $congnghe_mgAttributes->unique();

                      @endphp

                      @foreach ($uncongnghe_mg as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'congnghe_mg' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php

                      $Xuatxu_tlAttributes = collect();

                      $hasXuatxu_tl = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php

                      $Xuatxu_tlAttributes->push($attribute->attribute_value);

                      $hasXuatxu_tl = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasXuatxu_tl)

                      @php

                      $unXx = $Xuatxu_tlAttributes->unique();

                      @endphp

                      @foreach ($unXx as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Xuatxu_mg' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    @elseif ($category->slug ==='may-say')

                    <!-- Cột 1: Thương hiệu -->

                    <div class="column">

                      <span>Thương hiệu</span>

                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{

                          $brand->name }}</a></p>

                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <div class="column">

                      <span>Khối lượng sấy</span>

                      @php

                      $khoiluong_msAttributes = collect();

                      $hasKl = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Khối lượng sấy')

                      @php

                      $khoiluong_msAttributes->push($attribute->attribute_value);

                      $hasKl = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasKl)

                      @php

                      $unKl = $khoiluong_msAttributes->unique();

                      @endphp

                      @foreach ($unKl as $value)

                      <p><a
                          href="{{ route('filter-products', ['slug' => $category->slug, 'khoiluong_ms' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Loại máy</span>

                      @php

                      $loai_msAttributes = collect();

                      $hasloai_ms = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Loại máy')

                      @php

                      $loai_msAttributes->push($attribute->attribute_value);

                      $hasloai_ms = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasloai_ms)

                      @php

                      $unloai_ms = $loai_msAttributes->unique();

                      @endphp

                      @foreach ($unloai_ms as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'loai_ms' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Công nghệ sấy</span>

                      @php

                      $congnghe_msAttributes = collect();

                      $hascongnghe_ms = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Công nghệ sấy')

                      @php

                      $congnghe_msAttributes->push($attribute->attribute_value);

                      $hascongnghe_ms = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hascongnghe_ms)

                      @php

                      $uncongnghe_ms = $congnghe_msAttributes->unique();

                      @endphp

                      @foreach ($uncongnghe_ms as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'congnghe_ms' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php

                      $Xuatxu_msAttributes = collect();

                      $hasXuatxu_ms = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php

                      $Xuatxu_msAttributes->push($attribute->attribute_value);

                      $hasXuatxu_ms = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasXuatxu_ms)

                      @php

                      $unXx = $Xuatxu_msAttributes->unique();

                      @endphp

                      @foreach ($unXx as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Xuatxu_ms' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    @elseif ($category->slug ==='tu-dong')

                    <!-- Cột 1: Thương hiệu -->

                    <div class="column">

                      <span>Thương hiệu</span>

                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{

                          $brand->name }}</a></p>

                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <div class="column">

                      <span>Dung tích</span>

                      @php

                      $dungtich_td_mgAttributes = collect();

                      $hasDt_td = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Dung tích')

                      @php

                      $dungtich_td_mgAttributes->push($attribute->attribute_value);

                      $hasDt_td = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasDt_td)

                      @php

                      $untd = $dungtich_td_mgAttributes->unique();

                      @endphp

                      @foreach ($untd as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'dungtich_td' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Kiểu tủ</span>

                      @php

                      $kieu_tdAttributes = collect();

                      $haskieu_td = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Kiểu tủ')

                      @php

                      $kieu_tdAttributes->push($attribute->attribute_value);

                      $haskieu_td = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($haskieu_td)

                      @php

                      $unkieu_td = $kieu_tdAttributes->unique();

                      @endphp

                      @foreach ($unkieu_td as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'kieu_td' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Loại tủ</span>

                      @php

                      $loai_tdAttributes = collect();

                      $hasloai_td = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Loại tủ')

                      @php

                      $loai_tdAttributes->push($attribute->attribute_value);

                      $hasloai_td = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasloai_td)

                      @php

                      $unloai_td = $loai_tdAttributes->unique();

                      @endphp

                      @foreach ($unloai_td as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'loai_td' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Dàn lạnh</span>

                      @php

                      $danlanh_tdAttributes = collect();

                      $hasdanlanh_td = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Dàn lạnh')

                      @php

                      $danlanh_tdAttributes->push($attribute->attribute_value);

                      $hasdanlanh_td = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasdanlanh_td)

                      @php

                      $undanlanh_td = $danlanh_tdAttributes->unique();

                      @endphp

                      @foreach ($undanlanh_td as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'danlanh_td' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Số ngăn</span>

                      @php

                      $songan_tdAttributes = collect();

                      $hassongan_td = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Số ngăn')

                      @php

                      $songan_tdAttributes->push($attribute->attribute_value);

                      $hassongan_td = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hassongan_td)

                      @php

                      $unsongan_td = $songan_tdAttributes->unique();

                      @endphp

                      @foreach ($unsongan_td as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'songan_td' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php

                      $Xuatxu_tdAttributes = collect();

                      $hasXuatxu_td = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php

                      $Xuatxu_tdAttributes->push($attribute->attribute_value);

                      $hasXuatxu_td = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasXuatxu_td)

                      @php

                      $unXx = $Xuatxu_tdAttributes->unique();

                      @endphp

                      @foreach ($unXx as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Xuatxu_td' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    @elseif ($category->slug ==='tu-mat')

                    <!-- Cột 1: Thương hiệu -->

                    <div class="column">

                      <span>Thương hiệu</span>

                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{

                          $brand->name }}</a></p>

                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <div class="column">

                      <span>Dung tích</span>

                      @php

                      $dungtich_tm_mgAttributes = collect();

                      $hasDt_tm = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Dung tích')

                      @php

                      $dungtich_tm_mgAttributes->push($attribute->attribute_value);

                      $hasDt_tm = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasDt_tm)

                      @php

                      $untm = $dungtich_tm_mgAttributes->unique();

                      @endphp

                      @foreach ($untm as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'dungtich_tm' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Kiểu tủ</span>

                      @php

                      $kieu_tmAttributes = collect();

                      $haskieu_tm = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Kiểu tủ')

                      @php

                      $kieu_tmAttributes->push($attribute->attribute_value);

                      $haskieu_tm = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($haskieu_tm)

                      @php

                      $unkieu_tm = $kieu_tmAttributes->unique();

                      @endphp

                      @foreach ($unkieu_tm as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'kieu_tm' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Loại tủ</span>

                      @php

                      $loai_tmAttributes = collect();

                      $hasloai_tm = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Loại tủ')

                      @php

                      $loai_tmAttributes->push($attribute->attribute_value);

                      $hasloai_tm = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasloai_tm)

                      @php

                      $unloai_tm = $loai_tmAttributes->unique();

                      @endphp

                      @foreach ($unloai_tm as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'loai_tm' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Dàn lạnh</span>

                      @php

                      $danlanh_tmAttributes = collect();

                      $hasdanlanh_tm = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Dàn lạnh')

                      @php

                      $danlanh_tmAttributes->push($attribute->attribute_value);

                      $hasdanlanh_tm = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasdanlanh_tm)

                      @php

                      $undanlanh_tm = $danlanh_tmAttributes->unique();

                      @endphp

                      @foreach ($undanlanh_tm as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'danlanh_tm' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Số ngăn</span>

                      @php

                      $songan_tmAttributes = collect();

                      $hassongan_tm = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Số ngăn')

                      @php

                      $songan_tmAttributes->push($attribute->attribute_value);

                      $hassongan_tm = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hassongan_tm)

                      @php

                      $unsongan_tm = $songan_tmAttributes->unique();

                      @endphp

                      @foreach ($unsongan_tm as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'songan_tm' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php

                      $Xuatxu_tmAttributes = collect();

                      $hasXuatxu_tm = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php

                      $Xuatxu_tmAttributes->push($attribute->attribute_value);

                      $hasXuatxu_tm = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasXuatxu_tm)

                      @php

                      $unXx = $Xuatxu_tmAttributes->unique();

                      @endphp

                      @foreach ($unXx as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Xuatxu_tm' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    @elseif ($category->slug ==='loa')

                    <!-- Cột 1: Thương hiệu -->

                    <div class="column">

                      <span>Thương hiệu</span>

                      @php

                      $brandsDisplayed = [];

                      @endphp

                      @foreach ($category->brands as $brand)

                      @if (!in_array($brand->id, $brandsDisplayed))

                      <p><a
                          href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">{{

                          $brand->name }}</a></p>

                      @php

                      $brandsDisplayed[] = $brand->id;

                      @endphp

                      @endif

                      @endforeach

                    </div>

                    <div class="column">

                      <span>Hệ thống loa</span>

                      @php

                      $hethong_lAttributes = collect();

                      $hashethong_l = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Hệ thống loa')

                      @php

                      $hethong_lAttributes->push($attribute->attribute_value);

                      $hashethong_l = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hashethong_l)

                      @php

                      $unhtl = $hethong_lAttributes->unique();

                      @endphp

                      @foreach ($unhtl as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'hethong_l' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Loại loa</span>

                      @php

                      $loai_lAttributes = collect();

                      $hasloai_l = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Loại loa')

                      @php

                      $loai_lAttributes->push($attribute->attribute_value);

                      $hasloai_l = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasloai_l)

                      @php

                      $unloai_l = $loai_lAttributes->unique();

                      @endphp

                      @foreach ($unloai_l as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'loai_l' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Công suất loa</span>

                      @php

                      $congsuat_lAttributes = collect();

                      $hascongsuat_l = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Công suất loa')

                      @php

                      $congsuat_lAttributes->push($attribute->attribute_value);

                      $hascongsuat_l = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hascongsuat_l)

                      @php

                      $uncongsuat_l = $congsuat_lAttributes->unique();

                      @endphp

                      @foreach ($uncongsuat_l as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'congsuat_l' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    <div class="column">

                      <span>Xuất xứ</span>

                      @php

                      $Xuatxu_lAttributes = collect();

                      $hasXuatxu_l = false;

                      @endphp

                      @foreach ($category->products as $product)

                      @foreach ($product->attributes as $attribute)

                      @if ($attribute->attribute_name == 'Xuất xứ')

                      @php

                      $Xuatxu_lAttributes->push($attribute->attribute_value);

                      $hasXuatxu_l = true;

                      @endphp

                      @endif

                      @endforeach

                      @endforeach



                      @if ($hasXuatxu_l)

                      @php

                      $unXx = $Xuatxu_lAttributes->unique();

                      @endphp

                      @foreach ($unXx as $value)

                      <p><a href="{{ route('filter-products', ['slug' => $category->slug, 'Xuatxu_tm' => $value]) }}">

                          {{ $value }}

                        </a></p>

                      @endforeach

                      @endif

                    </div>

                    @endif

                  </div>

                </ul>

              </li>

            </ul>

          </li>

          @endforeach

          <li><a href="/tin-tuc">Tin tức</a></li>

        </ul>

        <div class="clear"></div>

      </div>

    </div>

    <!--BREADCRUMB-->

    @yield('content')

    <div class="footer">

      <div class="wrap">

        <div class="infor">

          <p class="name txt_b">Mua Hàng Tại Điện Máy Phan Hòa</p>

          <div class="" style="display: flex; justify-content: center; flex-wrap: nowrap;">

            <div class="img">

              <img src="{{ asset('user/media/banner/logo_mini.png') }}" style="width:100%; height:auto;"
                alt="Logo" class="lazy" />

            </div>

            <div class="cont txt_555 line_h22">

              Khi thị trường ngày càng mở rộng, nhu cầu mua sắm của khách hàng cũng không ngừng gia tăng. Chính lúc này,

              câu nói "uy tín quý hơn vàng" trở nên rõ ràng và quan trọng hơn bao giờ hết. Điện Máy Phan Hòa thấu hiểu

              điều đó, luôn lắng nghe tiếng nói của khách hàng, coi đó là kim chỉ nam để mang đến những sản phẩm chất

              lượng, phù hợp với nhu cầu cùng mức giá hợp lý nhất. Sự hài lòng của khách hàng chính là động lực để chúng

              tôi không ngừng nâng cao uy tín và chất lượng dịch vụ.

            </div>

          </div>

          <div class="clear"></div>

        </div>

        <div class="clear"></div>

      </div>

      <div class="ft-column">

        <div class="wrap">

          <ul class="ft-group">

            <li class="name one">Về Điện máy Phan Hòa</li>

            <li><a href="">Giới thiệu Điện máy Phan Hòa</a></li>

            <li><a href="/chinh-sach-tuyen-dung">Tuyển dụng</a></li>

            <li><a href="">Liên hệ góp ý</a></li>

          </ul>

          <ul class="ft-group">

            <li class="name">Danh mục hàng đầu</li>

            <li><a href="{{ route('danh-muc', ['slug' => 'may-lanh']) }}">Máy Lạnh</a></li>

            <li><a href="{{ route('danh-muc', ['slug' => 'may-giat']) }}">Máy Giặt</a></li>

            <li><a href="{{ route('danh-muc', ['slug' => 'tu-lanh']) }}">Tủ Lạnh</a></li>

            <li><a href="{{ route('danh-muc', ['slug' => 'ti-vi']) }}">Ti Vi</a></li>

          </ul>

          <ul class="ft-group">

            <li class="name">Chính sách và quy định</li>

            <li><a href="/chinh-sach-van-chuyen">Chính sách vận chuyển</a></li>

            <li><a href="">Chính sách kiểm hàng</a></li>

            <li><a href="/chinh-sach-doi-tra">Chính sách đổi hàng</a></li>

            <li><a href="/chinh-sach-bao-hanh">Chính sách bảo hành</a></li>

            <li><a href="/chinh-sach-bao-mat">Chính sách bảo mật</a></li>

          </ul>

          <ul class="ft-group">

            <li class="name">Hotline</li>

            <li class="phone ico txt_777">

              <p class="format txt_red txt_18" style="margin: 0;"><a href="tel:0583593999" style="color:#2563eb">0583
                  593 999</a></p> (Tất cả

              các ngày trong tuần)

            </li>

            <li class="email ico">

              <span style="color:#2563eb"> phanvanhoa231102@gmail.com</span>

              <br>

              CSKH: <span class="txt_b txt_13"><a href="tel:0583593999" style="color:#2563eb">0583 593 999</a></span>

            </li>

          </ul>

          {{-- <ul class="ft-group five">

            <li class="name">Kết nối với chúng tôi</li>

            <span class="txt_b txt_13">0583 593 999</span>

          </ul> --}}

          <div class="clear"></div>

        </div>

        {{-- <div class="space5px"></div> --}}



        <div class="txt_center line_h22">

          <p class="format txt_b">Điện Máy Phan Hòa</p>

          <p class="format">582 An Dương Vương, Phường 11, Quận 6, Thành Phố Hồ Chí Minh</p>

          <p>

            <a href="/">

              <img src="{{ asset('user/media/banner/logo_dienmayphanhoa_.png') }}" alt="ErrErr" width="98"
                height="30" class="lazy" />

            </a>

          </p>

        </div>

        <div class="clear"></div>

        <p style="text-align: center;margin-top: 0;padding-top: 1em;border-top: 1px solid #dedede;">Điện Máy Phan Hòa

        </p>

      </div>

    </div>

    <div id="button-contact-vr" class="">

      <div id="gom-all-in-one">

        <div id="zalo-vr" class="button-contact">

          <div class="phone-vr">

            <div class="phone-vr-circle-fill"></div>

            <div class="phone-vr-img-circle">

              <a target="_blank" href="https://zalo.me/0583593999">

                <img src="{{ asset('user/icon_contact/zalo.png') }}">

              </a>

            </div>

          </div>

        </div>

        <div id="whatsapp-vr" class="button-contact">

          <div class="phone-vr">

            <div class="phone-vr-circle-fill"></div>

            <div class="phone-vr-img-circle">

              <a href="tel:0583593999">

                <img src="{{ asset('user/icon_contact/whatsapp.png') }}">

              </a>

            </div>

          </div>

        </div>

      </div>

    </div>

  </div>



  <style>
    /* 1. CSS cho layout 2 phần (Link + Nút) */
    .menu-link-wrapper {
      display: flex;
      justify-content: space-between;
      align-items: center;
      /* Tùy chỉnh đường viền nếu bạn dùng */
      /* border-bottom: 1px solid #eee; */
    }

    /* 2. Style cho phần Link (thẻ <a>) bên trong wrapper */
    .menu-link-wrapper .menu-link {
      flex-grow: 1;
      /* Cho phép link chiếm hết không gian thừa */
      padding: 12px 15px;
      /* Điều chỉnh padding cho phù hợp */
    }

    /* 3. Style cho phần Nút (thẻ <button>) bên trong wrapper */
    .menu-link-wrapper .submenu-toggle {
      background: none;
      border: none;
      cursor: pointer;
      padding: 12px 15px;
      flex-shrink: 0;
      /* Không cho nút bị co lại */
      color: #333;
      /* Màu mũi tên */
    }

    /* * 4. CSS ĐỂ XOAY MŨI TÊN (Quan trọng!)
 * Áp dụng cho TẤT CẢ CÁC NÚT (cả tĩnh và động) 
 */
    button[data-toggle].is-open>.toggle-icon {
      transform: rotate(90deg);
    }

    /* Thêm hiệu ứng mượt */
    .toggle-icon {
      transition: transform 0.2s ease-in-out;
    }

    * {

      margin: 0;

      padding: 0;

      box-sizing: border-box;

    }



    /* Header */

    .header-mb {}



    .header-content {

      display: flex;

      justify-content: space-between;

      align-items: center;

      max-width: 400px;

      margin: 0 auto;

    }



    .menu-toggle {

      background: none;

      border: none;

      color: #e80e0e;

      font-size: 25px;

      padding-left: 0.5rem;

      transition: background-color 0.3s;

    }



    .menu-toggle:hover {

      background-color: rgba(255, 255, 255, 0.1);

    }



    /* Menu Overlay */

    .menu-overlay {

      position: fixed;

      top: 0;

      left: 0;

      right: 0;

      bottom: 0;

      background-color: rgba(0, 0, 0, 0.5);

      z-index: 1500;

      opacity: 0;

      visibility: hidden;

      transition: all 0.3s ease;

    }



    .menu-overlay.active {

      opacity: 1;

      visibility: visible;

    }



    /* Mobile Menu */

    .mobile-menu {

      position: fixed;

      top: 0;

      left: -320px;

      width: 320px;

      /*height: 100vh;*/

      height: 100%;

      background-color: white;

      z-index: 2000;

      transition: left 0.3s ease;

      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);

      display: flex;

      flex-direction: column;

    }



    .mobile-menu.active {

      left: 0;

    }



    .menu-header {

      background: linear-gradient(135deg, #fe0000, #00bafe8c);

      color: white;

      padding: 1.5rem;

      display: flex;

      justify-content: space-between;

      align-items: center;

    }



    .menu-title {

      display: flex;

      align-items: center;

      gap: 0.5rem;

      font-weight: 600;

    }



    .menu-close {

      background: none;

      border: none;

      color: white;

      font-size: 1.2rem;

      cursor: pointer;

      padding: 0.5rem;

      border-radius: 4px;

      transition: background-color 0.3s;

    }



    .menu-close:hover {

      background-color: rgba(255, 255, 255, 0.1);

    }



    .menu-content {

      flex: 1;

      overflow-y: auto;

      display: flex;

      flex-direction: column;

    }



    /* Menu Lists */

    .menu-list {

      list-style: none;

    }



    .menu-item {

      border-bottom: 1px solid #f1f5f9;

    }



    .menu-link {

      display: flex;

      align-items: center;

      justify-content: space-between;

      width: 100%;

      padding: 1rem;

      text-decoration: none;

      color: #374151;

      background: none;

      border: none;

      cursor: pointer;

      transition: all 0.3s ease;

    }



    .menu-link:hover {

      background-color: #f8fafc;

      color: #2563eb;

    }



    .menu-link-content {

      display: flex;

      align-items: center;

      gap: 0.75rem;

    }



    .menu-link i {

      width: 20px;

      text-align: center;

    }



    /* Level styling */

    .level-1>.menu-item>.menu-link {

      font-weight: 600;

      padding-left: 1rem;

    }



    .level-1>.menu-item>.menu-link i {

      color: #2563eb;

    }



    .level-2>.menu-item>.menu-link {

      padding-left: 2rem;

      font-weight: 500;

      font-size: 0.9rem;

    }

    .level-2>.menu-item>.menu-link i {

      color: #2563eb;

    }



    .level-3>.menu-item>.menu-link {

      padding-left: 0.5rem;

      font-size: 0.85rem;

      color: #6b7280;

    }



    .level-3>.menu-item>.menu-link:hover {
      color: #2563eb;
    }



    /* Toggle Icons */

    .toggle-icon {

      font-size: 0.8rem;

      color: #9ca3af;

      transition: transform 0.3s ease;

    }



    .menu-item.active>.menu-link .toggle-icon {

      transform: rotate(90deg);

    }



    /* Submenu */

    .submenu {
      display: none;
      max-height: 0;

      overflow: hidden;

      transition: max-height 0.3s ease;

      background-color: #fafbfc;

    }



    .submenu.active {

      max-height: 1000px;

    }



    .level-2.active {

      border-left: 3px solid #e5e7eb;

      margin-left: 1rem;

    }



    .level-3.active {

      border-left: 2px solid #f3f4f6;

      margin-left: 2rem;

    }



    /* Menu Footer */

    .menu-footer {

      /*margin-top: auto;*/

      border-top: 1px solid #e5e7eb;

      background-color: #f8fafc;

      padding: 1rem;

    }



    .contact-info {

      display: flex;

      flex-direction: column;

      gap: 0.5rem;

    }



    .contact-item {

      display: flex;

      align-items: center;

      gap: 0.5rem;

      font-size: 0.85rem;

      color: #6b7280;

    }



    .contact-item i {

      width: 16px;

      color: #2563eb;

    }



    /* Main Content */

    .main-content {

      margin-top: 80px;

      padding: 2rem 1rem;

      max-width: 400px;

      margin-left: auto;

      margin-right: auto;

    }



    .welcome-section {

      text-align: center;

      padding: 2rem 0;

      background: white;

      border-radius: 12px;

      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);

      margin-bottom: 2rem;

    }



    .welcome-icon {

      font-size: 4rem;

      color: #2563eb;

      margin-bottom: 1rem;

    }



    .welcome-section h2 {

      font-size: 1.5rem;

      font-weight: 700;

      color: #1f2937;

      margin-bottom: 0.5rem;

    }



    .welcome-section p {

      color: #6b7280;

      margin-bottom: 1.5rem;

    }



    .cta-button {

      background: linear-gradient(135deg, #2563eb, #1d4ed8);

      color: white;

      border: none;

      padding: 0.75rem 2rem;

      border-radius: 8px;

      font-weight: 600;

      cursor: pointer;

      transition: transform 0.2s;

    }



    .cta-button:hover {

      transform: translateY(-2px);

    }



    /* Stats Section */

    .stats-section {

      display: grid;

      grid-template-columns: 1fr 1fr;

      gap: 1rem;

    }



    .stat-item {

      background: white;

      padding: 1.5rem;

      border-radius: 12px;

      text-align: center;

      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);

    }



    .stat-item:first-child {

      background: linear-gradient(135deg, #dbeafe, #bfdbfe);

    }



    .stat-item:first-child i {

      color: #2563eb;

    }



    .stat-item:last-child {

      background: linear-gradient(135deg, #dcfce7, #bbf7d0);

    }



    .stat-item:last-child i {

      color: #16a34a;

    }



    .stat-item i {

      font-size: 2rem;

      margin-bottom: 0.5rem;

    }



    .stat-number {

      font-size: 2rem;

      font-weight: 700;

      margin-bottom: 0.25rem;

    }



    .stat-item:first-child .stat-number {

      color: #2563eb;

    }



    .stat-item:last-child .stat-number {

      color: #16a34a;

    }



    .stat-label {

      font-size: 0.85rem;

      color: #6b7280;

    }



    /* Responsive */

    @media (max-width: 500px) {

      .mobile-menu {

        width: 65%;

      }



      .mobile-menu.active {

        left: 0;

      }

    }



    /* Animation for smooth transitions */

    @keyframes slideIn {

      from {

        opacity: 0;

        transform: translateX(-20px);

      }

      to {

        opacity: 1;

        transform: translateX(0);

      }

    }

    .submenu.active .menu-item {
      animation: slideIn 0.3s ease forwards;

    }
  .product .img img {
      width: 100%;
      height: 100%;
      object-fit: contain;
    }
  </style>    
  <div id="toTop" title="Lên đầu trang" class="transition" style="right: 16px;">  </div>

  <!-- Mini Cart Modal -->
  <div id="miniCartModal" class="mini-cart-modal">
    <div class="mini-cart-content">
      <div id="miniCartContent">
        <!-- Content will be loaded via AJAX -->
      </div>
    </div>
  </div>
  <script>
    $(document).ready(function(){

    $('.bxhome').bxSlider({

      auto: true,

      autoControls: false,

      onSliderLoad: onSliderLoad(".ul.bxslider.bxhome.fomart a")

    });
    lazy_load_group.push(
      {
        id: "js-homepage-pro-hot-container",
        target: "#js-homepage-pro-hot-container",
        loadFn: function () {
          getProTypeHotHomepage();
        },
      },
      {
        id: "js-art-home-container",

        target: "#js-art-home-container",

        loadFn: function () {

          getArticleFeaturedHomepage();

        },

      },

    );
    });
  </script>
  <script>
    function onSliderLoad(target) {
    $(target).show();
    }
    function getProTypeHotHomepage() {

      const params = {

        action_type: "product-list",

        hotType: "hot",

        sort: "order",

        show: 50

      };
      Hura.Ajax.get("product", params).then(function (data) {

        if (data.list.length === 0) {

          $("#js-homepage-pro-hot-container").hide();

          return;

        }
        let html = Hura.Template.parse(product_tpl, data.list) + '<div class="clear"></div>';

        Hura.Template.render("#js-homepage-pro-hot-list", html);
        compareProSetup();
      });

    }
    function getArticleFeaturedHomepage() {

      const params = {

        action_type: "list",

        featured: 1,

        sort: "order",

        show: 10,

      };
      Hura.Ajax.get("article", params).then(function (data) {

        if (data.list.length === 0) return;
      const newData = data.list.slice(0, 3).map((item, index) => { return {...item, index: index + 1} });

        let html = Hura.Template.parse(article_homepage_tpl, newData) + '<div class="clear"></div>';

        Hura.Template.render("#js-art-home-list", html);
      });
    }
  </script>
  <script>
    $(document).ready(function() {

        $('#input-search').on('input', function() {
        var query = $(this).val(); // Get the query
        if (query.length > 0) { 

        $.ajax({
        url: "{{ route('search') }}",
        method: "GET",
        data: { q: query },
        success: function(response) {
        $('#search-results-list').html(response);
        },
        error: function(xhr) {
        console.log('Error:', xhr);
        }
        });
        } else {
        $('#search-results-list').empty();
        }
        });
    });
  </script>
  <script>
    $(document).ready(function() {

        $('#input-search-mobile').on('input', function() {
            var queryMb = $(this).val(); 
            if (queryMb.length > 0) {
                $.ajax({
                    url: "{{ route('search-mobile') }}",
                    method: "GET",
                    data: { query_mb: queryMb }, 
                    success: function(response) {
                        $('#search-results-list-mobile').html(response);
                    },
                    error: function(xhr) {
                        console.log('Error:', xhr);
                    }
                });

            } else {

                $('#search-results-list-mobile').empty();

            }

        });

    });
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", () => {

        const menuToggle = document.getElementById("menuToggle")

        const menuClose = document.getElementById("menuClose")

        const mobileMenu = document.getElementById("mobileMenu")

        const menuOverlay = document.getElementById("menuOverlay")

        const menuButtons = document.querySelectorAll("[data-toggle]")

      

        // Open menu

        menuToggle.addEventListener("click", () => {

          mobileMenu.classList.add("active")

          menuOverlay.classList.add("active")

          document.body.style.overflow = "hidden"

        })

      

        // Close menu

        function closeMenu() {

          mobileMenu.classList.remove("active")

          menuOverlay.classList.remove("active")

          document.body.style.overflow = ""

        }

      

        menuClose.addEventListener("click", closeMenu)

        menuOverlay.addEventListener("click", closeMenu)

      

        // Handle submenu toggles

        menuButtons.forEach((button) => {

          button.addEventListener("click", function () {

            const targetId = this.getAttribute("data-toggle")

            const targetSubmenu = document.getElementById(targetId)

            const parentItem = this.closest(".menu-item")

      

            // Close other submenus at the same level

            const siblings = Array.from(parentItem.parentElement.children)

            siblings.forEach((sibling) => {

              if (sibling !== parentItem) {

                sibling.classList.remove("active")

                const siblingSubmenu = sibling.querySelector(".submenu")

                if (siblingSubmenu) {

                  siblingSubmenu.classList.remove("active")

                }

              }

            })

      

            // Toggle current submenu

            parentItem.classList.toggle("active")

            targetSubmenu.classList.toggle("active")

          })

        })

      

        // Handle menu link clicks

        const menuLinks = document.querySelectorAll(".menu-link:not([data-toggle])")

        menuLinks.forEach((link) => {

          link.addEventListener("click", function (e) {

            // e.preventDefault()

            console.log("Clicked:", this.textContent.trim())

            closeMenu()

          })

        })
        document.addEventListener("keydown", (e) => {

          if (e.key === "Escape" && mobileMenu.classList.contains("active")) {

            closeMenu()

          }

        })
        window.addEventListener("resize", () => {

          if (window.innerWidth > 768) {

            closeMenu()

          }

        })

      })



  </script>
  <script>
    $(document).ready(function() {
      $('#menuOpen').on('click', function() {
          $('#mobileMenu').addClass('is-active'); 
      });

      $('#menuClose').on('click', function() {
          $('#mobileMenu').removeClass('is-active'); 
      });
      
      $('#mobileMenu').on('click', 'button[data-toggle]', function(e) {
          e.preventDefault(); 

          var $button = $(this); 
          var targetId = $button.data('toggle');
          
          var $submenu = $('#' + targetId); 
          var $parentLi = $button.closest('.menu-item'); 
          var $siblings = $parentLi.siblings('.has-children');

          $siblings.find('.submenu').stop(true, true).slideUp(300);
          $siblings.find('button[data-toggle]').removeClass('is-open');

          $submenu.stop(true, true).slideToggle(300);

          $button.toggleClass('is-open');
      });
    });
  </script>

  <script>
    $(document).ready(function() {
      // Function to load and show mini cart
      function showMiniCart() {
        $.ajax({
          url: '{{ route('cart.mini') }}',
          method: 'GET',
          success: function(response) {
            $('#miniCartContent').html(response);
            $('#miniCartModal').fadeIn(300);
            $('body').css('overflow', 'hidden');
          }
        });
      }

      // 1. Intercept Header Cart Click
      $('.cart a').on('click', function(e) {
        e.preventDefault();
        showMiniCart();
      });

      // 2. Global Quick Add Cart handler (Add and Show Modal)
      $(document).on('click', '.quick-add-cart', function(e) {
        e.preventDefault();
        let productId = $(this).data('id');
        let $btn = $(this);
        
        $btn.css('pointer-events', 'none').css('opacity', '0.5');

        $.ajax({
          url: '{{ route('cart.add') }}',
          method: 'POST',
          data: {
            _token: '{{ csrf_token() }}',
            product_id: productId,
            quantity: 1
          },
          success: function(response) {
            if (response.status === 'success') {
              // Update general counter
              if ($('#count_shopping_cart_store').length) {
                $('#count_shopping_cart_store').text(response.cart_count);
              }
              // Show Modal
              showMiniCart();
            }
          },
          error: function(xhr) {
            alert('Đã có lỗi xảy ra, vui lòng thử lại.');
          },
          complete: function() {
            $btn.css('pointer-events', 'auto').css('opacity', '1');
          }
        });
      });

      // 3. Close Modal handlers
      $(document).on('click', '.close-mini-cart, .mini-cart-modal', function(e) {
        if (e.target === this) {
          $('#miniCartModal').fadeOut(300);
          $('body').css('overflow', 'auto');
        }
      });

      // 4. Remove item from mini cart via AJAX
      $(document).on('click', '.item-remove', function() {
        let itemId = $(this).data('id');
        if (confirm('Bạn có chắc muốn xóa sản phẩm này?')) {
          $.ajax({
            url: '{{ route('cart.remove') }}',
            method: 'POST',
            data: {
              _token: '{{ csrf_token() }}',
              id: itemId
            },
            success: function(response) {
              if (response.status === 'success') {
                // Refresh modal content
                $.ajax({
                  url: '{{ route('cart.mini') }}',
                  method: 'GET',
                  success: function(content) {
                    $('#miniCartContent').html(content);
                    $('#count_shopping_cart_store').text(response.cart_count);
                  }
                });
              }
            }
          });
        }
      });
    });
  </script>

</body>
</html>
