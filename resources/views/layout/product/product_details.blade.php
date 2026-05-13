@extends('lay_out')
@push('title')
{{$product_dt->name}}
@endpush
@push('schema')
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [{
    "@type": "ListItem",
    "position": 1,
    "name": "Trang chủ",
    "item": "{{ url('/') }}"
  },{
    "@type": "ListItem",
    "position": 2,
    "name": "{{ $product_dt->category->name }}",
    "item": "{{ route('danh-muc', ['slug' => $product_dt->category->slug]) }}"
  },{
    "@type": "ListItem",
    "position": 3,
    "name": "{{ $product_dt->brands->name }}",
    "item": "{{ route('danh-muc-hang', ['slug' => $product_dt->category->slug, 'brandSlug' => $product_dt->brands->slug]) }}"
  },{
    "@type": "ListItem",
    "position": 4,
    "name": "{{ $product_dt->name }}",
    "item": "{{ url()->current() }}"
  }]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "Product",
  "name": "{{ $product_dt->name }}",
  "image": "{{ asset('public/' . $product_dt->image_main) }}",
  "description": "{{ Str::limit(strip_tags($product_dt->desc), 160) }}",
  "sku": "{{ $product_dt->model }}",
  "mpn": "{{ $product_dt->model }}",
  "brand": {
    "@type": "Brand",
    "name": "{{ $product_dt->brands->name }}"
  },
  "offers": {
    "@type": "Offer",
    "url": "{{ url()->current() }}",
    "priceCurrency": "VND",
    "price": "{{ $product_dt->price_sale }}",
    "availability": "https://schema.org/{{ $product_dt->status == 'Còn Hàng' ? 'InStock' : 'OutOfStock' }}",
    "itemCondition": "https://schema.org/NewCondition"
  }
}
</script>
@endpush
@php
$metaDescription = $product_dt->desc;
@endphp
@section('meta_description', $metaDescription)
@section('content')
<section class="section-breakcrumb routing page-padding">
  <div class="global-breadcrumb container wrap">
    <ol itemscope="" itemtype="http://schema.org/BreadcrumbList" class="list d-flex">
      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="/" itemprop="item" class="nopad-l">
          <span itemprop="name">Trang chủ</span>
        </a>
        <meta itemprop="position" content="1">
      </li>

      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="{{ route('danh-muc', ['slug' => $product_dt->category->slug]) }}" itemprop="item">
          <span itemprop="name">
            {{ $product_dt->category->name }} </span>
        </a>
        <meta itemprop="position" content="2">
      </li>
      <!-- Brand (if applicable) -->
      @if($product_dt->brands)
      <li class="routing-link" itemprop="itemListElement" itemscope itemtype="http://schema.org/ListItem">
        <a href="{{ route('danh-muc-hang', ['slug' => $product_dt->category->slug, 'brandSlug' => $product_dt->brands->slug]) }}"
          itemprop="item">
          <span itemprop="name">{{ $product_dt->brands->name }}</span>
        </a>
        <meta itemprop="position" content="3">
      </li>
      @endif
      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="" itemprop="item">
          <span itemprop="name"> {{ $product_dt->name }} </span>
        </a>
        <meta itemprop="position" content="4">
      </li>
    </ol>

  </div>
</section>
<div class="container wrap">
  <div class="product-detail" style="padding: 15px">
    <div class="prod-image fl">
      <div class="small">
        @foreach($product_dt->images as $image)
        <a href="#" data-image="{{ asset('public/' . $image->image) }}" title="{{ $product_dt->name }}"
          rel="zoom-id:Zoomer;" rev="{{ asset('public/' . $image->image) }}"
          class="small-image @if($loop->first) active @endif">
          <span><img src="{{ asset('public/' . $image->image) }}" alt="{{ $product_dt->name }}"></span>
        </a>
        <a data-fancybox="gallery" title="{{ $product_dt->name }}" href="{{ asset('public/' . $image->image) }}"
          style="display: none;"></a>
        @endforeach
      </div>
      <div class="big">
        <a href="javascript:;" title="{{ $product_dt->name }}" class="MagicZoom" id="Zoomer" rel="nofollow"
          data-image="{{ asset('public/' . $product_dt->image_main) }}" onclick="openProGallery(this);">
          <img src="{{ asset('public/' . $product_dt->image_main) }}" alt="{{ $product_dt->name }}">
          <span class="tip ico"></span>
        </a>
        <div class="clear"></div>
      </div>
      @if($video)
      <div class="bigvideo">
        <div class="video-container">
          <video controls style="width: 100%; max-width: 600px;">
            <source src="{{ asset('public/' . $video) }}" type="video/mp4">
            Your browser does not support the video tag.
          </video>
          <div class="overlay">
            <em>Video về {{$product_dt->name}}</em>
          </div>
        </div>
        <span class="tip ico"></span>
        <div class="clear"></div>
      </div>
      @else
      {{-- <p>No video available for this product.</p> --}}
      @endif
    </div>
    <style>
      /* Khung ảnh lớn */
      .prod-image .big {
        border: 1px solid #eee;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        background: #fff;
        transition: transform 0.3s ease;
      }
      .prod-image .big:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      }
      .prod-image .big img {
        transition: opacity 0.3s ease-in-out;
      }
      .prod-image .big img.changing {
        opacity: 0.3;
      }

      /* Ảnh nhỏ thumbnail */
      .small-image {
        display: inline-block;
        border: 2px solid #f0f0f0;
        border-radius: 6px;
        margin-right: 8px;
        margin-bottom: 8px;
        padding: 2px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #fff;
      }
      .small-image:hover {
        border-color: #2196f3;
        transform: scale(1.05);
      }
      .small-image.active {
        border-color: #2196f3;
        box-shadow: 0 2px 8px rgba(33, 150, 243, 0.3);
      }
      .small-image img {
        width: 60px;
        height: 60px;
        border-radius: 4px;
        object-fit: cover;
      }

      /* Video section */
      .bigvideo {
        margin-top: 15px;
        border-radius: 8px;
        overflow: hidden;
        border: 1px solid #eee;
      }
    </style>
    <script>
      $(document).ready(function() {
        // Bắt sự kiện click vào class .small-image (ảnh nhỏ)
        $('.small-image').on('click', function(e) {
            e.preventDefault(); // Ngăn việc load lại trang hoặc nhảy lên đầu trang

            // 1. Lấy đường dẫn ảnh từ thuộc tính data-image của ảnh được click
            var newImageSrc = $(this).attr('data-image');

            // 2. Thay đổi đường dẫn (src) của ảnh lớn
            $('#Zoomer img').attr('src', newImageSrc);

            // 3. Thay đổi đường dẫn (href) của thẻ a bao quanh (để plugin zoom hoạt động đúng nếu có)
            $('#Zoomer').attr('href', newImageSrc);
            $('#Zoomer').attr('data-image', newImageSrc);

            // 4. Xử lý class 'active' (để làm nổi bật ảnh đang chọn)
            $('.small-image').removeClass('active'); // Xóa active ở tất cả ảnh
            $(this).addClass('active'); // Thêm active vào ảnh vừa click
        });
    });
    </script>
    <!--end-->
    <div class="prod-info txt_555">
      <h1 style="padding-top: 7px;">{{ $product_dt->name }}</h1>
      <div class="vote" id="vote_avg">
        <div class="fl" style="padding:0 5px 0 0;">
          Model: <span class="value txt_blue">{{$product_dt->model}}</span> |
          Tình trạng: <span class="value {{ $product_dt->status == 'Còn Hàng' ? 'txt_blue' : 'txt_red' }}" style="{{ $product_dt->status != 'Còn Hàng' ? 'color: red;' : '' }}">{{ $product_dt->status }}</span>
        </div>
      </div>

      <div class="prod-info-left fl" style="margin-top: 10px;">
        <div class="space3px txt_555">Giá gốc: <span class="txt_d">{{number_format($product_dt->price, 0, ',', '.')}}
            đ</span></div>
        <div class="price">
          Giá giảm:
          <span class="robot txt_b txt_20" style="margin-right: 8px; color:#fe0000;">
            {{number_format($product_dt->price_sale, 0, ',', '.')}} ₫</span>

          Tiết kiệm: <span class="txt_red txt_b">{{number_format($product_dt->price - $product_dt->price_sale, 0, ',',
            '.')}} ₫ ({{
            $product_dt->price_percent
            }}%)</span>
        </div>

        <br> <strong>Thanh toán khi nhận hàng.</strong>
        <div class="clear space3px"></div>

        <style>
          .tab-f {
            max-height: 100%;
          }

          .promo ul {
            padding-left: 24px;
            margin: 0;
          }
        </style>
        <div class="clear space10px"></div>
        <div class="promo line_h19">
          <div class="txt_b">Khuyến Mãi</div>
          <span style="white-space: pre-line;">
            <ul>
              <li>Giá chưa gồm công lắp đặt và vật tư phát sinh nếu có.</li>
              <li>Bảo hành chính hãng.</li>
              <li>Thùng điều hòa có: Sách hướng dẫn, Remote, Phiếu bảo hành.</li>
              <li>Đổi sản phẩm lỗi miễn phí trong 3 ngày.</li>
              <li>Đền nếu không phải hàng chính hãng.</li>
              <li>Giao hàng miễn phí tại khu vực Hồ Chí Minh.</li>
            </ul>
          </span>
        </div>

        <div class="buy-group">
          <input type="hidden" id="js-variant-id" value="0">

          <div class="clear">Số lượng:</div>
          <div class="clear space10px in">
            <input type="number" id="s_quantity" class="js-pro-buy-quantity" min="1" value="1">

            <a href="javascript:;" class="btn-buy txt_center cor5px add-to-cart" data-id="{{ $product_dt->id }}">
              <i class="fas fa-cart-plus"></i>
              <span class="txt_15">Thêm Vào Giỏ Hàng</span>
            </a>
            <a href="javascript:;" class="btn-buy txt_center cor5px buy-now" data-id="{{ $product_dt->id }}" style="background: #ff9800; border-color: #ff9800;">
              <i class="fas fa-shopping-bag"></i>
              <span class="txt_15">Mua Ngay</span>
            </a>
          </div>
          <strong>Thanh toán khi nhận hàng.</strong><br><br>
          Gọi để được tư vấn: <span class="txt_b txt_red"><a href="tel:0583593999">0583 593 999</a></span>
          &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
        </div>
        <div class="clear"></div>
      </div>
      <!--//prod-info-left -->
      <div class="prod-info-right fr">
        <h4 class="format txt_13">
          <p class="format txt_b">Cam kết đặc biệt:</p>
        </h4>
        <h5 class="format txt_13 txt_n">
          <p><i class="fa fa-check"></i> Hàng mới chính hãng 100%.</p>
        </h5>
        <h5 class="format txt_13 txt_n">
          <p><i class="fa fa-check"></i> Đền bù nếu không phải hàng chính hãng.</p>
        </h5>
        <h5 class="format txt_13 txt_n">
          <p><i class="fa fa-check"></i> Giao hàng miễn phí tại khu vực Hồ Chí Minh.</p>
        </h5>
        <h5 class="format txt_13 txt_n">
          <p><i class="fa fa-check"></i> Bảo hành chính hãng</p>
        </h5>
        <h5 class="format txt_13 txt_n">
          <p><i class="fa fa-check"></i> Bán &amp; giao hàng bởi điện máy phan hòa</p>
        </h5>
        <div class="clear"></div>
      </div>
      <!--right-->
      <div class="clear"></div>
    </div>
    <!--end-->

    <div class="clear space10px"></div>

    <div>
      <div class="col-left">
        <div class="tab_d">
          <h2 class="format txt_20 txt_n">Thông số kỹ thuật</h2>
          <div class="clear"></div>
        </div>

        <div id="tab2" class="tab_content line_h19 tab_spec tab-f">
          <table style="width: 100%;" cellpadding="8">
            <tbody id="attribute-list">
              <tr>
                <td colspan="2" style="background-color: #f1f1f1;"><span
                    style="font-family: arial, helvetica, sans-serif; font-size: 12pt;"><strong>Tổng
                      Quan</strong></span></td>
              </tr>

              @foreach ($product_dt->attributes as $attribute)
              <tr class="attribute-row">
                <td>
                  <span style="font-family: arial, helvetica, sans-serif; font-size: 12pt;">
                    <strong>
                      {{ $attribute->attribute_name }}:
                    </strong>
                  </span>
                </td>
                <td>
                  <span style="font-family: arial, helvetica, sans-serif; font-size: 12pt;">{{
                    $attribute->attribute_value }}
                  </span>
                </td>
              </tr>
              @endforeach

              <tr id="show-more-row" style="display: none;">
                <td colspan="2" style="text-align: center; padding-top: 10px;">

                  <a id="toggle-attributes" style="cursor: pointer; 
                              color: #007bff;
                              text-decoration: none; 
                              font-weight: 600; 
                              font-family: arial, helvetica, sans-serif; 
                              font-size: 14pt;">

                    <span class="toggle-text">Xem Thêm</span>
                  </a>

                </td>
              </tr>
            </tbody>
          </table>
          <div class="clear"></div>
        </div>
        <script>
          $(document).ready(function() {
              var limit = 15; // Số hàng hiển thị ban đầu
              var attributeRows = $('#attribute-list .attribute-row');

              if (attributeRows.length > limit) {
                  
                  attributeRows.slice(limit).hide();
                  $('#show-more-row').show();

                  $('#toggle-attributes').on('click', function() {
                      var hiddenRows = attributeRows.slice(limit).filter(':hidden');
                      var $link = $(this);

                      if (hiddenRows.length > 0) {
                          attributeRows.slice(limit).show();
                          
                          $link.find('.toggle-text').text('Thu Gọn');

                      } else {
                          attributeRows.slice(limit).hide();
                          
                          $link.find('.toggle-text').text('Xem Thêm');
                      }
                  });
              }
          });
        </script>
        <div class="tab_d">
          <h2 class="format txt_20 txt_n">Mô tả sản phẩm</h2>
          <div class="clear"></div>
        </div>
        <div id="tab1" class="tab_content line_h19">
          {!!$product_dt->description!!}
        </div>
        <div class="read-more-btn" id="readMore">Đọc thêm</div>

        <div id="comments" class="tab_content" style="margin: 15px 0;">
          <div class="clear product_review detail-form" style="display: flex; justify-content: space-between;">
            <!-- Left side: Star rating summary -->
            <!--<div class="rating-summary" style="width: 34%;">-->
            <!--  <h2 class="format txt_14 txt_n" style="padding: 16px 0;">-->
            <!--    <b>Đánh giá sản phẩm</b>-->
            <!--  </h2>-->

            <!-- Average rating and stars -->
            <!--  <div style="font-size: 26px; font-weight: bold;">-->
            <!--    4.0-->
            <!--    <span style="color: #ffa500;">★ ★ ★ ★ ☆</span>-->
            <!--    <span style="font-size: 16px;">| 11 đánh giá</span>-->
            <!--  </div>-->

            <!-- Rating bars -->
            <!--  <div class="rating-bars" style="margin-top: 10px;">-->
            <!--    <div style="display: flex; align-items: center; margin-bottom: 8px;">-->
            <!--      <span style="color: #ffa500;">★ ★ ★ ★ ★</span>-->
            <!--      <div style="width: 100px; background: #ddd; margin-left: 10px;">-->
            <!--        <div style="width: 35%; height: 10px; background: #ffa500;"></div>-->
            <!--      </div>-->
            <!--      <span style="margin-left: 10px;">45.5% | 5</span>-->
            <!--    </div>-->

            <!--    <div style="display: flex; align-items: center; margin-bottom: 8px;">-->
            <!--      <span style="color: #ffa500;">★ ★ ★ ★ ☆</span>-->
            <!--      <div style="width: 100px; background: #ddd; margin-left: 10px;">-->
            <!--        <div style="width: 55%; height: 10px; background: #ffa500;"></div>-->
            <!--      </div>-->
            <!--      <span style="margin-left: 10px;">55.5% | 6</span>-->
            <!--    </div>-->

            <!-- Additional ratings (for demo purposes) -->
            <!--    <div style="display: flex; align-items: center; margin-bottom: 8px;">-->
            <!--      <span style="color: #ddd;">★ ★ ★ ☆ ☆</span>-->
            <!--      <div style="width: 100px; background: #ddd; margin-left: 10px;"></div>-->
            <!--      <span style="margin-left: 10px;">0% | 0</span>-->
            <!--    </div>-->

            <!--    <div style="display: flex; align-items: center; margin-bottom: 8px;">-->
            <!--      <span style="color: #ddd;">★ ★ ☆ ☆ ☆</span>-->
            <!--      <div style="width: 100px; background: #ddd; margin-left: 10px;"></div>-->
            <!--      <span style="margin-left: 10px;">0% | 0</span>-->
            <!--    </div>-->

            <!--    <div style="display: flex; align-items: center;">-->
            <!--      <span style="color: #ddd;">★ ☆ ☆ ☆ ☆</span>-->
            <!--      <div style="width: 100px; background: #ddd; margin-left: 10px;"></div>-->
            <!--      <span style="margin-left: 10px;">0% | 0</span>-->
            <!--    </div>-->
            <!--  </div>-->
            <!--</div>-->

            <!-- Right side: Comment form -->
            <div class="comment-form" style="width: 100%; background: #f7f7f7; padding: 15px; border-radius: 8px;">
              <h2 class="format txt_14 txt_n">
                <b>Chia sẻ nhận xét của bạn</b>
              </h2>
              <img src="{{ asset('public/user/default/images/noavatar.jpg') }}" alt="avatar" class="img-avatar"
                style="margin-bottom: 6px;">

              <form id="commentForm" method="POST" enctype="multipart/form-data"
                action="{{ route('save_comment', ['product_id' => $product_dt->id]) }}">
                @csrf
                <div class="relative">
                  <div style="margin-bottom: 10px;">
                    <b>Đánh giá của bạn:</b>
                  </div>
                  <style>
                    .rating {
                      display: inline-flex;
                      flex-direction: row-reverse;
                      justify-content: center;
                      margin-bottom: 10px;
                    }

                    .rating input {
                      display: none;
                    }

                    .rating label {
                      font-size: 2rem;
                      color: #ccc;
                      cursor: pointer;
                      transition: color 0.2s ease-in-out;
                    }

                    .rating input:checked~label,
                    .rating label:hover,
                    .rating label:hover~label {
                      color: #ffca08;
                    }
                  </style>
                  <!-- Star Rating System -->
                  <div class="rating">
                    <input type="radio" id="star5" name="rating" value="5" required />
                    <label for="star5" title="5 sao">★</label>
                    <input type="radio" id="star4" name="rating" value="4" />
                    <label for="star4" title="4 sao">★</label>
                    <input type="radio" id="star3" name="rating" value="3" />
                    <label for="star3" title="3 sao">★</label>
                    <input type="radio" id="star2" name="rating" value="2" />
                    <label for="star2" title="2 sao">★</label>
                    <input type="radio" id="star1" name="rating" value="1" />
                    <label for="star1" title="1 sao">★</label>
                  </div>
                  <textarea name="content" placeholder="Nội dung bình luận"
                    style="border-color: #ccc; width: 100%; padding: 10px; margin-bottom: 6px;" required></textarea>
                  <!-- Preview image area -->
                  <div id="image-preview" style="margin-bottom: 6px;"></div>
                  <div class="form-input" style="margin-bottom: 6px;">
                    <input type="text" name="user_name" placeholder="Họ tên"
                      style="width: 30%; padding: 8px; margin-bottom: 6px;" required>
                    <input type="email" name="user_mail" placeholder="Email"
                      style="width: 65%; padding: 8px; margin-bottom: 6px;" required>

                    <!-- Image upload input -->
                    <div style="margin-bottom: 6px;">
                      <button type="submit"
                        style="background-color: #0056b3; color: white; padding: 10px 20px; border: none; border-radius: 4px;">Gửi
                        bình luận
                      </button>
                      <label for="file-upload" class="custom-file-upload"
                        style="cursor: pointer; background-color: #d8d8d8; padding: 10px; border-radius: 4px; display: inline-block;">
                        <i class="fa fa-camera"></i> Gửi ảnh thực tế
                      </label>
                      <input id="file-upload" type="file" name="image" style="display: none;" accept="image/*">
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
        <!-- Scrollable Comment List -->
        <div id="comments-list" class="comments-scroll" style="max-height: 350px; overflow-y: auto;">
          @include('layout.comment_list', ['comments' => $comments])
        </div>
        <div class="viewportChecker space5px"></div>
      </div>
    </div>
    <!--end-->

    <div class="col-right" style="position: sticky;top: 20px;width: 30%;">
      <div class="prod-info" style="width: auto;float: unset;padding: 0 12px;border: 1px solid #ddd;">
        <p style="font-size: 20px;font-weight: 700;margin: 10px 0;">{{ $product_dt->name }}</p>

        <div class="vote">
          <div class="fl" style="padding:0 5px 0 0;">
            Model: <span class="value txt_blue">{{$product_dt->model}}</span> |
            Tình trạng: <span class="value {{ $product_dt->status == 'Còn Hàng' ? 'txt_blue' : 'txt_red' }}" style="{{ $product_dt->status != 'Còn Hàng' ? 'color: red;' : '' }}">{{ $product_dt->status }}</span>
          </div>
        </div>

        <div class="prod-info-left" style="width: auto;margin-top: 10px;">
          <div class="txt_555">Giá gốc: <span class="txt_d">{{number_format($product_dt->price, 0, ',', '.')}} đ</span>
          </div>
          <div class="price">
            Giá giảm:
            <span class="robot txt_b txt_20" style="margin-right: 4px;color: #fe0000">
              {{number_format($product_dt->price_sale, 0, ',', '.')}} ₫</span>

            Tiết kiệm: <span class="txt_red txt_b" style="color: #fe0000">{{number_format($product_dt->price -
              $product_dt->price_sale, 0,
              ',', '.')}} ₫ ({{
              $product_dt->price_percent
              }}%)</span>
          </div>

          <br> <strong>Thanh toán khi nhận hàng.</strong>
          <div class="clear"></div>

          <style>
            .promo ul {
              padding-left: 24px;
              margin: 0;
            }
          </style>
          <div class="clear space10px"></div>
          <div class="promo line_h19">
            <div class="txt_b">Khuyến Mãi</div>

            <div class="promo-list">
              <span style="white-space: pre-line;">
                <ul>
                  <li>Giá chưa gồm công lắp đặt và vật tư phát sinh nếu có.</li>
                  <li>Bảo hành theo chính sách của hãng.</li>
                  <li>Thùng sản phẩm có: Sách hướng dẫn, Phiếu bảo hành.</li>
                  <li>Đổi sản phẩm lỗi miễn phí trong 3 ngày.</li>
                  <li>Đền bù gấp 10 lần nếu không phải là hàng chính hãng.</li>
                  <li>Giao hàng miễn phí tại khu vực Hồ Chí Minh.</li>
                </ul>
              </span>
            </div>
          </div>

          <div class="buy-group">
            <div class="clear space10px in" style="padding: 10px 0;text-align: center;">
              <p style="margin-top: 0;">
                Số lượng: <input type="number" id="s_quantity_2" class="js-pro-buy-quantity" min="1" value="1">
              </p>

              <a href="javascript:;" class="btn-buy txt_center cor5px add-to-cart" data-id="{{ $product_dt->id }}">
                <i class="fas fa-cart-plus"></i>
                <span class="txt_15">Thêm Vào Giỏ Hàng</span>
              </a>
              <a href="javascript:;" class="btn-buy txt_center cor5px buy-now" data-id="{{ $product_dt->id }}" style="background: #ff9800; border-color: #ff9800; display: block; margin: 10px auto; width: fit-content; padding: 10px 20px;">
                <i class="fas fa-shopping-bag"></i>
                <span class="txt_15">Mua Ngay</span>
              </a>
            </div>
            <div style="text-align: center;margin-top: 10px;">
              {{-- <strong>Thanh toán khi nhận hàng.</strong><br> --}}
              Gọi tư vấn & đặt mua : <span class="txt_b txt_red"><a href="tel:0583593999">0583 593 999</a></span>
            </div>
          </div>
        </div>
      </div>
      <div class="clear"></div>
    </div>
    <div class="clear"></div>
  </div>
</div>
<div class="clear"></div>
      <div class="related-products wrap" style="margin-top: 20px; padding: 0 15px;">
        <div class="cat-header d-flex justify-between align-center" style="border-bottom: 2px solid #2196f3; margin-bottom: 15px; padding-bottom: 10px;">
          <h2 class="cat-title" style="margin: 0; font-size: 20px; text-transform: uppercase; color: #2196f3;">
            Sản phẩm liên quan
          </h2>
        </div>
        <div class="product-list product-grid owl-carousel owl-theme js-related-product-slider">
          @foreach ($relatedProducts as $val)
          <div class="product">
            <div class="img">
              <a href="{{ route('product.details', $val->slug) }}" title="{{$val->name}}">
                <img src="{{asset('public/' . $val->image_main)}}" alt="{{$val->name}}" loading="lazy">
              </a>
            </div>
            <h3>
              <p class="name">
                <a href="{{ route('product.details', $val->slug) }}">{{ $val->name }}</a>
              </p>
            </h3>
            <p class="mprice">{{number_format($val->price, 0, ',', '.')}} đ</p>
            <p class="price">
              {{number_format($val->price_sale, 0, ',', '.')}} đ
              <span class="percent">-{{$val->price_percent}}%</span>
            </p>
            <p class="stock">
              @include('layout.product.stock_status', ['val' => $val])
            </p>
          </div>
          @endforeach
        </div>
      </div>
<div id="compare_area_home">
  <span class="compare_area_title">
    So sánh sản phẩm
    <i class="fa fa-times-circle" aria-hidden="true" title="Ẩn so sánh" onclick="$('#compare_area_home').hide();"
      style="cursor: pointer;"></i>
  </span>
  <div class="compare_area">
    <a href="javascript:;" class="btn_compare bg button" onclick="compareProSubmit();"
      style="display: none;margin-left: 16px;">So sánh</a>
  </div>
</div>
<script>
  $(document).ready(function() {
    let currentPage = 1;
    let isLoading = false;
    // let loadedCommentIds = [];

    // Hàm tải bình luận
    function loadComments(page, append = true) {
        if (isLoading) return;
        isLoading = true;

        $.ajax({
            url: '{{ route('load-comments', ['product_id' => $product_dt->id]) }}?page=' + page,
            method: 'GET',
            beforeSend: function() {
                $('#loadMoreComments').prop('disabled', true);
                if (append) {
                    $('#loadMoreComments').text('Đang tải...');
                }
            },
            success: function(response) {
                if (response.trim() === '') {
                    $('#loadMoreComments').remove();
                    isLoading = false;
                    return;
                }

                let tempDiv = $('<div>').html(response);
                let newComments = tempDiv.find('.comment-item');

                if (tempDiv.find('#loadMoreComments').length > 0) {
                    $('#loadMoreComments').replaceWith(tempDiv.find('#loadMoreComments')); 
                } else {
                    $('#loadMoreComments').remove();
                }

                isLoading = false;
            },
            error: function() {
                alert('Đã xảy ra lỗi khi tải bình luận.');
                $('#loadMoreComments').prop('disabled', false);
                $('#loadMoreComments').text('Tải thêm');
                isLoading = false;
            }
        });
    }

    $(document).on('click', '#loadMoreComments', function() {
        currentPage++;
        loadComments(currentPage);
    });

    $('#commentForm').on('submit', function(e) {
        e.preventDefault();

        let formData = new FormData(this);

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#commentForm')[0].reset();
                currentPage = 1;
                // loadedCommentIds = [];
                loadComments(currentPage, false);
                alert('Bạn đã bình luận thành công. Bình luận của bạn sẽ được duyệt.');
            },
            error: function(response) {
                if (response.status === 422) {
                    let errors = response.responseJSON.errors;
                    let message = '';
                    for (let field in errors) {
                        message += errors[field].join(', ') + '\n';
                    }
                    alert('Lỗi xác thực: \n' + message);
                } else {
                    alert('Đã xảy ra lỗi khi gửi bình luận.');
                }
            }
        });
      });

      loadComments(currentPage, false);
  });

</script>

<script>
  document.getElementById('readMore').addEventListener('click', function () {
    var tabContent = document.getElementById('tab1');
    if (tabContent.classList.contains('show-more')) {
        tabContent.classList.remove('show-more');
        this.innerText = 'Đọc thêm';
    } else {
        tabContent.classList.add('show-more');
        this.innerText = 'Thu gọn';
    }
  });
</script>
<!-- JavaScript to handle image preview -->
<script>
  document.getElementById('file-upload').addEventListener('change', function(event) {
    const fileInput = event.target;
    const previewContainer = document.getElementById('image-preview');
    
    previewContainer.innerHTML = '';

    if (fileInput.files && fileInput.files[0]) {
      const reader = new FileReader();

      reader.onload = function(e) {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.style.maxWidth = '60px';
        img.style.maxHeight = '60px';
        img.style.border = '1px solid #ddd';
        img.style.marginTop = '10px';
        previewContainer.appendChild(img);
      }
      reader.readAsDataURL(fileInput.files[0]);
    }
  });
</script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const stars = document.querySelectorAll('.rating label');
    stars.forEach((star) => {
      star.addEventListener('click', function () {
        const rating = this.previousElementSibling.value;
        // alert(`Bạn đã chọn ${rating} sao!`);
      });
    });
  });
</script>

<script>
  $(document).ready(function() {
    $('.add-to-cart, .buy-now').on('click', function(e) {
      e.preventDefault();
      let productId = $(this).data('id');
      let quantity = $(this).siblings().find('.js-pro-buy-quantity').val() || $('.js-pro-buy-quantity').val();
      let isBuyNow = $(this).hasClass('buy-now');

      $.ajax({
        url: '{{ route('cart.add') }}',
        method: 'POST',
        data: {
          _token: '{{ csrf_token() }}',
          product_id: productId,
          quantity: quantity
        },
        success: function(response) {
          if (response.status === 'success') {
            if (isBuyNow) {
              window.location.href = '{{ route('cart') }}';
            } else {
              alert(response.message);
              // Update cart count if there's a counter in header
              if ($('#count_shopping_cart_store').length) {
                $('#count_shopping_cart_store').text(response.cart_count);
              }
            }
          }
        },
        error: function(xhr) {
          alert('Đã có lỗi xảy ra, vui lòng thử lại.');
        }
      });
    });

    // Sync quantity inputs
    $('.js-pro-buy-quantity').on('change input', function() {
      $('.js-pro-buy-quantity').val($(this).val());
    });
  });
</script>

<script>
  $(document).ready(function(){
    var $relatedSlider = $(".js-related-product-slider");
    $relatedSlider.owlCarousel({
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
</script>

<style>
  .related-products .owl-nav {
    position: absolute;
    top: 40%;
    transform: translateY(-50%);
    width: 100%;
    pointer-events: none;
    left: 0;
  }

  .related-products .owl-nav button.owl-prev,
  .related-products .owl-nav button.owl-next {
    background: rgba(255, 255, 255, 0.8) !important;
    border: 1px solid #ddd !important;
    border-radius: 50% !important;
    width: 40px !important;
    height: 40px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    position: absolute !important;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1) !important;
    transition: all 0.2s ease-in-out !important;
    opacity: 0.7 !important;
    pointer-events: auto !important;
  }

  .related-products .owl-nav button.owl-prev:hover,
  .related-products .owl-nav button.owl-next:hover {
    background: #fff !important;
    opacity: 1 !important;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15) !important;
  }

  .related-products .owl-nav button.owl-prev {
    left: -10px !important;
  }

  .related-products .owl-nav button.owl-next {
    right: -10px !important;
  }

  .related-products .owl-nav button span {
    font-size: 30px !important;
    color: #333 !important;
    line-height: 0 !important;
  }
</style>
<script type="application/ld+json">
  {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "{{ $product_dt->name }}",
      "image": "{{ asset($product_dt->image_main) }}",
      "description": {!! json_encode(strip_tags($product_dt->description)) !!},
      "sku": "{{ $product_dt->id }}",
      "brand": {
        "@type": "Brand",
        "name": "{{ $product_dt->brands ? $product_dt->brands->name : 'No Brand' }}"
      },
      "category": "{{ $product_dt->category->name ?? '' }}",
      "offers": {
        "@type": "Offer",
        "url": "{{ url()->current() }}",
        "priceCurrency": "VND",
        "price": "{{ $product_dt->price_sale > 0 ? $product_dt->price_sale : $product_dt->price }}",
        "itemCondition": "https://schema.org/NewCondition",
        "availability": "{{ (isset($product_dt->quantity) && $product_dt->quantity > 0) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock' }}"
      }
      @if (isset($comments) && $comments->count() > 0)
      ,"aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "{{ round($product_dt->comments->where('status', 'Hoạt động')->avg('rating'), 1) }}",
        "reviewCount": "{{ $product_dt->comments->where('status', 'Hoạt động')->count() }}"
      },
      "review": [
        @foreach ($product_dt->comments->where('status', 'Hoạt động') as $comment)
        {
          "@type": "Review",
          "author": {
            "@type": "Person",
            "name": "{{ $comment->user_name }}"
          },
          "reviewRating": {
            "@type": "Rating",
            "ratingValue": "{{ $comment->rating }}"
          },
          "reviewBody": {!! json_encode(strip_tags($comment->content)) !!},
          "datePublished": "{{ $comment->created_at->toDateString() }}"
        }{{ !$loop->last ? ',' : '' }}
        @endforeach
      ]
      @endif
    }
</script>

@endsection