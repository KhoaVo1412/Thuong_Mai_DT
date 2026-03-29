@extends('lay_out')
@php
$metaDescription = $category->description;
@endphp
@section('meta_description', $metaDescription)
@push('title')
{{$category->name}}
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
    "name": "{{ $category->name }}",
    "item": "{{ route('danh-muc', ['slug' => $category->slug]) }}"
  }]
}
</script>
@endpush
@section('content')
<section class="section-breakcrumb routing page-padding">
  <div class="global-breadcrumb container wrap">
    <ol itemscope="" itemtype="" class="list d-flex">
      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="">
        <a href="/" itemprop="item" class="nopad-l">
          <span itemprop="name">Trang chủ</span>
        </a>
        <meta itemprop="position" content="1">
      </li>

      <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="">
        <a href="{{ route('danh-muc' ,['slug'=> $category->slug]) }}" itemprop="item" class="nopad-l">
          <span itemprop="name">
            <h1 style="font-size: 13px; !important"> {{$category->name}}</h1>
          </span>
        </a>
        <meta itemprop="position" content="2">
      </li>
    </ol>

  </div>
</section>
{{-- Dành cho Mobile (Select) --}}
<div class="select-filters">
  <div class="hotline-container p-b-3">
    <p>Quý khách vui lòng lựa chọn trường thương hiệu hoặc công suất để nhanh chóng xem được sản phẩm bạn muốn tham
      khảo. Giá sản phẩm có thể biến động theo tuần, liên hệ ngay để nhận giá sàn tốt nhất:</p>

    <a href="tel:0583593999" class="hotline-btn">
      <i class="phone-icon">📞</i> Gọi: 0583.593.999
    </a>

    <a href="tel:0582831111" class="hotline-btn">
      <i class="phone-icon">📞</i> Gọi: 0582.83.1111
    </a>
  </div>
  <!-- Thương hiệu -->
  <select onchange="applyBrandFilter(this.value)">
    <option value="">Chọn thương hiệu</option>
    @foreach ($brands as $brand)
    <option value="{{ $brand->slug }}" {{ $selectedBrand == $brand->slug ? 'selected' : '' }}>
      {{ $brand->name }}
    </option>
    @endforeach
  </select>

  <!-- Bộ lọc thuộc tính -->
  @foreach ($attributes->groupBy('attribute_name') as $attributeName => $attributeValues)
  <select onchange="applyAttributeFilter('{{ $attributeName }}', this.value)">
    <option value="">Chọn {{ $attributeName }}</option>
    @foreach ($attributeValues as $attribute)
    <option value="{{ $attribute->attribute_value }}" {{ isset($selectedAttributes[$attributeName]) &&
      in_array($attribute->attribute_value, $selectedAttributes[$attributeName]) ? 'selected' : '' }}>
      {{ $attribute->attribute_value }}
    </option>
    @endforeach
  </select>
  @endforeach
</div>
<style>
  .hotline-container {
    text-align: center;
    padding: 10px;
    background: #f9f9f9;
    border-radius: 8px;
    border: 1px solid #ddd;
  }

  .hotline-btn {
    display: inline-block;
    background-color: #d32f2f;
    color: white !important;
    padding: 12px 20px;
    margin: 10px;
    text-decoration: none;
    font-weight: bold;
    border-radius: 50px;
    font-size: 16px;
    transition: transform 0.2s, background-color 0.2s;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
  }

  .hotline-btn:hover {
    background-color: #b71c1c;
    transform: scale(1.05);
    /* Hiệu ứng phóng to nhẹ khi di chuột */
  }

  .phone-icon {
    margin-right: 8px;
  }

  /* 1. Căn chỉnh Container và các Dropdown */
  .select-filters {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    padding: 15px 0;
    margin-bottom: 20px;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
    display: none;
  }

  /* 2. Tạo style cho mỗi Dropdown */
  .select-filters select {
    padding: 8px 12px;
    font-size: 14px;
    line-height: 1.4;
    color: #333;

    /* Viền và bo góc */
    border: 1px solid #ccc;
    border-radius: 6px;

    /* Tùy chỉnh màu nền */
    background-color: #fff;

    /* Loại bỏ một số kiểu mặc định của trình duyệt để dễ style hơn */
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;

    /* Thêm icon mũi tên custom (tùy chọn) */
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23333'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 16px;

    transition: border-color 0.2s, box-shadow 0.2s;
    cursor: pointer;

    /* Thiết lập độ rộng mặc định (tùy chỉnh theo nhu cầu) */
    min-width: 150px;
    max-width: 100%;
  }

  /* 3. Hiệu ứng khi Focus (Bấm chọn) */
  .select-filters select:focus {
    border-color: #2196f3;
    /* Màu xanh chủ đạo */
    box-shadow: 0 0 0 2px rgba(33, 150, 243, 0.2);
    outline: none;
    /* Xóa outline mặc định */
  }

  /* 4. Điều chỉnh Option mặc định (Chọn...) */
  .select-filters option:first-child {
    color: #888;
    /* Làm mờ chữ 'Chọn thương hiệu' */
  }

  /* 5. Tối ưu cho Mobile */
  @media (max-width: 600px) {
    .select-filters {
      display: block;
      gap: 10px;
      padding: 10px 0;
    }

    .select-filters select {
      width: 100%;
      box-sizing: border-box;
      min-width: unset;
      margin-top: 3px;
    }
  }

  /* Filter Bar Styles */
  .filter-bar {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 0 0 0 30px;
    border-bottom: 1px solid #eee;
    margin-bottom: 25px;
    background: #fff;
    border-radius: 4px;
  }

  .filter-row {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    min-height: 35px;
  }

  .filter-label {
    font-weight: bold;
    font-size: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
    text-transform: uppercase;
    color: #333;
    padding-bottom: 5px;
    border-bottom: 2px solid #b8a370;
    width: fit-content;
    margin-bottom: 5px;
  }

  .price-filters, .sort-filters {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 14px;
    flex-wrap: wrap;
  }

  .price-filters span, .sort-filters span {
    font-weight: bold;
    color: #333;
    margin-right: 5px;
    white-space: nowrap;
  }

  .price-link {
    color: #333;
    text-decoration: none;
    padding: 6px 14px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    transition: all 0.2s ease;
    background: #fff;
    font-size: 14px;
  }

  .price-link:hover {
    border-color: #d32f2f;
    color: #d32f2f;
  }

  .price-link.active {
    background-color: #d32f2f;
    color: #fff !important;
    border-color: #d32f2f;
  }

  .sort-select {
    padding: 6px 30px 6px 10px;
    border: 1px solid #e0e0e0;
    border-radius: 4px;
    background: #fff;
    font-size: 14px;
    cursor: pointer;
    -webkit-appearance: none;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23666'%3E%3Cpath d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 16px;
    min-width: 180px;
    color: #333;
  }

  @media (max-width: 768px) {
    .filter-bar {
      padding: 10px;
      gap: 10px;
    }
    .price-link {
      padding: 5px 10px;
      font-size: 12px;
    }
    .sort-select {
        min-width: unset;
        width: 100%;
    }
    .sort-filters {
        width: 100%;
    }
  }
</style>
<div class="container wrap">
  <div class="clear space5px"></div>

  <h2 class="format txt_18" style="margin-bottom: 8px;">{{$category->name}} Chính Hãng</h2>

  <!-- Filter Bar -->
  <div class="filter-bar">
    <div class="filter-row">
      <div class="filter-label">
        <i class="fas fa-sliders-h"></i> LỌC SẢN PHẨM
      </div>
    </div>
    <div class="filter-row">
      <div class="price-filters">
        <span>Khoảng giá:</span>
        <a href="javascript:void(0)" onclick="applyPriceFilter(3000000, 5000000)" class="price-link {{ (request('min_price') == 3000000 && request('max_price') == 5000000) ? 'active' : '' }}">3 - 5 triệu</a>
        <a href="javascript:void(0)" onclick="applyPriceFilter(5000000, 8000000)" class="price-link {{ (request('min_price') == 5000000 && request('max_price') == 8000000) ? 'active' : '' }}">5 - 8 triệu</a>
        <a href="javascript:void(0)" onclick="applyPriceFilter(8000000, '')" class="price-link {{ request('min_price') == 8000000 ? 'active' : '' }}">Trên 8 triệu</a>
        @if(request()->has('min_price') || request()->has('max_price'))
          <a href="javascript:void(0)" onclick="applyPriceFilter('', '')" class="price-link" style="border-color: #666; color: #666; padding: 6px 12px;"><i class="fas fa-times"></i> Xóa lọc</a>
        @endif
      </div>
    </div>
    <div class="filter-row">
      <div class="sort-filters">
        <span>Sắp xếp theo:</span>
        <div class="sort-group">
          <select class="sort-select" onchange="applySortFilter(this.value)">
            <option value="default" {{ request('sort_by') == 'default' ? 'selected' : '' }}>Thứ tự mặc định</option>
            <option value="price_asc" {{ request('sort_by') == 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
            <option value="price_desc" {{ request('sort_by') == 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
            <option value="latest" {{ request('sort_by') == 'latest' ? 'selected' : '' }}>Mới nhất</option>
          </select>
        </div>
      </div>
    </div>
  </div>

    <div class="pd-left">

      <div class="product-list product-grid grid-4" id="product-list-container">

        @include('layout.product.product_items')

        <div class="clear"></div>
      </div>

      {{-- START Cassette AC SECTION --}}
      @if(isset($cassetteProducts) && $cassetteProducts->count() > 0)
      <div class="clear space20px"></div>
      <div class="cassette-ac-section" style="margin-top: 40px; border-top: 2px solid #b8a370; padding-top: 20px;">
        <h2 class="format txt_18" style="margin-bottom: 20px; color: #b8a370; text-transform: uppercase; font-weight: bold;">
          Máy Lạnh Âm Trần {{ $selectedBrand ? ($brands->where('id', $selectedBrand)->first() ? $brands->where('id', $selectedBrand)->first()->name : '') : '' }}
        </h2>
        <div class="product-list product-grid grid-4">
          @foreach($cassetteProducts as $product)
            @include('layout.product.product_item_inc', ['product' => $product])
          @endforeach
          <div class="clear"></div>
        </div>
      </div>
      @endif
      {{-- END Cassette AC SECTION --}}

      <div class="top_area_list_page" style="text-align: center; margin-top: 20px;">

      @if($products->hasMorePages())
      <button id="btn-load-more" data-url="{{ $products->nextPageUrl() }}"
        style="padding: 10px 30px; background: #fff; border: 1px solid #ddd; cursor: pointer; color: #333; font-weight: bold;">
        Xem thêm {{ $products->total() - $products->count() }} sản phẩm
        <i class="fa fa-caret-down"></i>
      </button>

      <div id="loading-spinner" style="display: none;">
        <i class="fa fa-spinner fa-spin" style="font-size: 24px;"></i> Đang tải...
      </div>
      @endif

      <div class="clear"></div>
    </div>

    <div class="clear space10px"></div>
  </div>

  {{-- Script xử lý AJAX --}}
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#btn-load-more').click(function() {
          var button = $(this);
          var url = button.data('url');
          var spinner = $('#loading-spinner');

          if (!url) return;

          // Ẩn nút, hiện loading
          button.hide();
          spinner.show();

          $.ajax({
              url: url,
              type: 'GET',
              success: function(response) {
                  $('#product-list-container .clear').before(response.html);

                  if (response.next_page) {
                      button.data('url', response.next_page); // Cập nhật URL trang sau
                      button.show(); // Hiện lại nút
                      
                  } else {
                      button.remove(); // Hết sản phẩm thì xóa nút luôn
                  }
              },
              error: function() {
                  alert('Có lỗi xảy ra, vui lòng thử lại.');
                  button.show();
              },
              complete: function() {
                  spinner.hide();
              }
          });
      });
  });
  </script>
  <div class="pd-right att-list">
    <div class="att-title">{{ $category->name }}</div>

    <!-- Lọc theo thương hiệu -->
    <div class="att-title">Thương hiệu</div>
    <ul>
      @foreach ($brands as $brand)
      <li>
        <input type="checkbox" onclick="applyBrandFilter('{{ $brand->slug }}')" {{ $selectedBrand == $brand->slug ? 'checked'
        : '' }}>
        {{ $brand->name }}
      </li>
      @endforeach
    </ul>
    <!-- Lọc theo thuộc tính -->
    @foreach ($attributes->groupBy('attribute_name') as $attributeName => $attributeValues)
    <div class="att-title">
      <span class="format txt_13">{{ $attributeName }}</span>
    </div>
    <ul class="ul">
      @foreach ($attributeValues as $attribute)
      <li>
        <span class="format txt_13 txt_n">
          <input type="checkbox"
            onclick="applyAttributeFilter('{{ $attributeName }}', '{{ $attribute->attribute_value }}')" {{
            isset($selectedAttributes[$attributeName]) && is_array($selectedAttributes[$attributeName]) &&
            in_array($attribute->attribute_value, $selectedAttributes[$attributeName]) ? 'checked' : ''
          }}>
          {{ $attribute->attribute_value }}
        </span>
      </li>
      @endforeach
    </ul>
    @endforeach
  </div>

  <div class="clear"></div>
</div>
<script>
  function applyAttributeFilter(attributeName, attributeValue) {
    let currentUrl = new URL(window.location.href);  // Lấy URL hiện tại

    // Lấy tất cả các giá trị của thuộc tính này trong URL
    let params = currentUrl.searchParams.getAll('attribute[' + attributeName + ']');

    // Kiểm tra xem giá trị thuộc tính có trong URL không
    if (params.includes(attributeValue)) {
        // Nếu có, xóa nó khỏi danh sách params
        params = params.filter(param => param !== attributeValue);
    } else {
        // Nếu không có, thêm vào danh sách params
        params.push(attributeValue);
    }

    if (attributeValue && attributeValue.trim() !== "") {
        currentUrl.searchParams.append('attribute[' + attributeName + ']', attributeValue);
    }
    
    // Xóa tất cả các giá trị của thuộc tính này từ URL
    currentUrl.searchParams.delete('attribute[' + attributeName + ']');

    // Thêm các giá trị mới vào URL
    params.forEach(param => currentUrl.searchParams.append('attribute[' + attributeName + ']', param));
    
    // Chuyển hướng đến URL mới
    window.location.href = currentUrl.toString();
  }

  function applyBrandFilter(brandSlug) {
      let currentUrl = new URL(window.location.href);  // Lấy URL hiện tại

      // Nếu người dùng đã chọn brand và nhấn lại vào checkbox hoặc chọn lại giá trị trống trong select, xóa nó khỏi URL
      if (currentUrl.searchParams.get('brand') == brandSlug || brandSlug === "") {
          currentUrl.searchParams.delete('brand');
      } else {
          // Nếu chưa có brand, thêm vào URL
          currentUrl.searchParams.set('brand', brandSlug);
      }

      // Chuyển hướng đến URL mới
      window.location.href = currentUrl.toString();
  }

  function applyPriceFilter(minPrice, maxPrice) {
      let currentUrl = new URL(window.location.href);

      if (minPrice === 0 || minPrice === '') {
          currentUrl.searchParams.delete('min_price');
      } else {
          currentUrl.searchParams.set('min_price', minPrice);
      }

      if (maxPrice === '') {
          currentUrl.searchParams.delete('max_price');
      } else {
          currentUrl.searchParams.set('max_price', maxPrice);
      }

      window.location.href = currentUrl.toString();
  }

  function applySortFilter(sortBy) {
      let currentUrl = new URL(window.location.href);
      if (sortBy === 'default') {
          currentUrl.searchParams.delete('sort_by');
      } else {
          currentUrl.searchParams.set('sort_by', sortBy);
      }
      window.location.href = currentUrl.toString();
  }

</script>
@endsection