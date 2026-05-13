@extends('lay_out')
@push('title')
Điện Máy Phan Hòa - Mua hàng điện máy tại kho.
@endpush
@section('content')
<section class="section-breakcrumb routing page-padding" style="display: none;">
  <div class="global-breadcrumb container wrap">
    <ol itemscope="" itemtype="http://schema.org/BreadcrumbList" class="list d-flex">
      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="/" itemprop="item-bn" class="nopad-l">
          <span itemprop="name">Trang chủ</span>
        </a>
        <meta itemprop="position" content="1">
      </li>
    </ol>
  </div>
</section>
<ul class="ul bxslider bxhome fomart" style="min-height: 550px;">
  {{-- <li>
    <a href="">
      <img data-src="{{asset('user/media/banner/happynewyear_dienmayphanhoa1.jpg')}}" width="1920" height="690"
        style="width: 100%;height:100%" class="lazy">
    </a>
  </li> --}}
  <li>
    <a href="">
      <img data-src="{{asset('user/media/banner/dienmayphanhoa_home.jpg')}}" width="1920" height="690"
        style="width: 100%; height:100%" class="lazy">
      {{-- <img data-src="{{asset('user/media/banner/banner_mgdh.gif')}}" width="1920" height=""
        style="width: 100%;" class="lazy"> --}}
    </a>
  </li>
</ul>

<div class="wrap">
  <!--PRO HOT-->
  @foreach ($homeCategories as $category)
  <div class="product-hot" id="js-homepage-pro-hot-container-{{ $category->id }}">

    {{-- BẮT ĐẦU SỬA: Tạo header chứa Tiêu đề + Các hãng --}}
    <div class="cat-header d-flex justify-between align-center">

      {{-- 1. Tiêu đề danh mục --}}
      <h2 class="cat-title">
        <a href="{{ route('danh-muc', $category->slug) }}">
          {{ $category->name }}
        </a>
      </h2>

      <ul class="sub-cat-list">
        @foreach ($category->brands as $brand)
        <li>
          <a href="{{ route('danh-muc-hang', ['slug' => $category->slug, 'brandSlug' => $brand->slug]) }}">
            {{ $brand->name }}
          </a>
        </li>
        @endforeach
        {{-- Nút xem tất cả --}}
        <li><a href="{{ route('danh-muc', $category->slug) }}" class="view-all">Xem tất cả</a></li>
      </ul>
    </div>

    <div class="product-list product-grid js-product-slider">
      @foreach ($category->products as $val)
      <div class="product">
        <div class="img">
          <a href="{{ route('product.details', $val->slug) }}" title="{{$val->name}}">
            <img src="{{asset('' . $val->image_main)}}" alt="{{$val->name}}" loading="lazy">
          </a>
          <div class="quick-add-cart" data-id="{{ $val->id }}" title="Thêm nhanh vào giỏ hàng">
            <i class="fa fa-plus"></i>
          </div>
        </div>
        <h3>
          <p class="name">
            <a href="{{ route('product.details', $val->slug) }}">{{ $val->name }}</a>
          </p>
        </h3>
        <p class="mprice">{{number_format($val->price, 0, ',', '.')}}</p>
        <p class="price">
          {{number_format($val->price_sale, 0, ',', '.')}}
          <span class="percent">-{{$val->price_percent}}%</span>
        </p>
        <p class="stock">
          @include('layout.product.stock_status', ['val' => $val])
        </p>
      </div>
      @endforeach
    </div>
    <div class="clear space10px"></div>
  </div>
  @endforeach
  <!--ART FEATURED-->
  <div class="article-home" id="js-art-home-container">
    <h2 class="format txt_14">
      <p class="name format txt_b">Tin Tức</p>
    </h2>

    <div class="ah-list js-news-slider" id="js-art-home-list">
    </div>

    <div>
      <div class="xem-them">
        <a href="/tin-tuc">
          <div class="kich"> Xem Thêm</div>
        </a>
      </div>
    </div>
    <div class="clear"></div>
  </div>
</div>
<div class="clear"></div>
<script>
  $(document).ready(function(){
      $('.lazy').each(function(){
        var src = $(this).attr('data-src');
        $(this).attr('src', src);
      });

      // Initialize bxSlider with smooth scrolling
      $('.bxslider').bxSlider({
        mode: 'horizontal', 
        auto: true,             
        pause: 3000,
        speed: 1000,
        easing: 'ease-in-out',
        pager: true,
        controls: true,
        adaptiveHeight: true
      });
    });
</script>

<script>
  $(document).ready(function(){
      $('.lazy').each(function(){
        var src = $(this).attr('data-src');
        $(this).attr('src', src);
      });

      $('.bxslider').bxSlider({
        mode: 'fade',
        auto: true,
        pause: 3000,
        speed: 1000,
        easing: 'easeInOutQuart',
        pager: true,
        controls: true,
        adaptiveHeight: true
      });
    });
</script>
<script>
  let nextDom = document.getElementById('next');
  let prevDom = document.getElementById('prev');
  let caroselDom = document.querySelector('.carosel');
  let listItemDom = document.querySelector('.carosel .list');
  let thumbnailDom = document.querySelector('.carosel .thumbnail');

  nextDom.onclick = function () {
      showSlider('next');
  }

  prevDom.onclick = function () {
      showSlider('prev');
  }

  let timeRunning = 2500;
  let runTimeOut;

  function showSlider(type) {
      let itemSlider = document.querySelectorAll('.carosel .list .item-bn');
      let itemThumbnail = document.querySelectorAll('.carosel .thumbnail .item-bn')

      if (type === 'next') {
          listItemDom.appendChild(itemSlider[0])
          thumbnailDom.appendChild(itemThumbnail[0]);
          caroselDom.classList.add('next');
      }
      else{
          let positionLastItem = itemSlider.length - 1;
          listItemDom.prepend(itemSlider[positionLastItem]);
          thumbnailDom.prepend(itemThumbnail[positionLastItem]);
          caroselDom.classList.add('prev');
      }

      clearTimeout(runTimeOut);
      runTimeOut = setTimeout(() => {
          caroselDom.classList.remove('next');
          caroselDom.classList.remove('prev');
      }, timeRunning);

  }

</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
</script>

<script>
  $(document).ready(function(){
    var $productSliders = $(".js-product-slider");

    $productSliders.each(function() {
        var $slider = $(this); 

        $slider.addClass('owl-carousel owl-theme');
        $slider.owlCarousel({
            loop: false,
            margin: 10,
            nav: true,
            dots: false,
            responsive:{
                0:{
                    items: 2 
                },
                600:{
                    items: 3
                },
                1000:{
                    items: 5 
                }
            }
        });
    });
});
</script>
<style>
  .owl-carousel .owl-nav {
    position: absolute;
    top: 30%;
    transform: translateY(-50%);
    width: 98%;
    pointer-events: none;
  }

  .owl-carousel .owl-nav button.owl-prev,
  .owl-carousel .owl-nav button.owl-next {
    background: rgba(255, 255, 255, 0.8);
    border: 1px solid #ddd;
    border-radius: 50%;
    width: 40px;
    height: 40px;

    display: flex;
    align-items: center;
    justify-content: center;

    position: absolute;

    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: all 0.2s ease-in-out;
    opacity: 0.7;

    pointer-events: auto;
  }

  .owl-carousel .owl-nav button.owl-prev:hover,
  .owl-carousel .owl-nav button.owl-next:hover {
    background: #fff;
    opacity: 1;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
  }

  .owl-carousel .owl-nav button.owl-prev {
    /* left: -20px; */
  }

  .owl-carousel .owl-nav button.owl-next {
    /* right: -20px; */
    right: 15px;
  }

  .owl-carousel .owl-nav button.owl-prev span,
  .owl-carousel .owl-nav button.owl-next span {
    font-size: 24px;
    color: #333;

    line-height: 0;
    position: relative;
    top: -2px;
  }

  .cat-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding-bottom: 10px;
    margin-bottom: 10px;
    border-bottom: 2px solid #2196f3;
    flex-wrap: wrap;
  }

  .cat-header h2.cat-title {
    margin: 0;
    padding: 0 10px 0 0;
    font-size: 20px;
    text-transform: uppercase;
    color: #2196f3;
    white-space: nowrap;
  }

  .sub-cat-list {
    display: flex;
    align-items: center;
    gap: 10px;

    overflow-x: auto;
    white-space: nowrap;
    flex-wrap: nowrap;
    list-style: none;

    max-width: 100%;

    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
  }

  .sub-cat-list li a {
    text-decoration: none;
    color: #333;
    font-size: 14px;
    background: #f1f1f1;
    padding: 5px 10px;
    border-radius: 15px;
    transition: all 0.3s;
    display: block;
    white-space: nowrap;
  }

  .sub-cat-list li a:hover {
    background: #2196f3;
    color: #fff;
  }

  .sub-cat-list li a.view-all {
    background: transparent;
    color: #2196f3;
    border: 1px solid #2196f3;
  }

  .sub-cat-list li a.view-all:hover {
    background: #2196f3;
    color: #fff;
  }

  @media (max-width: 768px) {
    .cat-header {
      display: block;
      border-bottom: none;
    }

    .cat-header h2.cat-title {
      margin-bottom: 10px;
      border-bottom: 2px solid #2196f3;
      display: inline-block;
    }

    .sub-cat-list {
      overflow-x: auto;
      padding-bottom: 5px;
    }
  }
</style>
@endsection