@extends('lay_out')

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

                <a href="" itemprop="item" class="nopad-l">

                    <span itemprop="name"> Tìm Kiếm "{{ $query }}"</span>

                </a>

            </li>

        </ol>



    </div>

</section>

<div class="container wrap">

    <div class="clear space5px"></div>



    <h2 class="format txt_18" style="margin-bottom: 8px;">Kết quả tìm kiếm cho: {{ $query }}</h2>



    @if($productSearch->isEmpty())

    <p>Không tìm thấy sản phẩm nào.</p>

    @else

    <div class="pd-left">

        <div class="product-list product-grid grid-4">

            @foreach ($productSearch as $val)

            <div class="product">

                <div class="img">

                    <a href="{{ route('product.details', $val->slug) }}" title="">

                        <img src="{{ asset('public/' . $val->image_main)}}" alt="Error" width="165" height="165">

                    </a>

                </div>

                <h3>

                    <p class="name">

                        <a href="{{ route('product.details', $val->slug) }}" title="{{$val->name}}">{{$val->name}}</a>

                    </p>

                </h3>

                <p class="price">

                    {{number_format($val->price_sale, 0, ',', '.')}}
                    <!--<u>đ</u>-->
                    <span class="percent">-{{$val->price_percent}}%</span>

                </p>

                <p class="mprice">{{number_format($val->price, 0, ',', '.')}}
                    <!--<u>đ</u>-->
                </p>

            </div>

            @endforeach

            <div class="clear"></div>

        </div>



        <div class="top_area_list_page">

            <div class="pagination">

                {{-- {{ $productSearch->links() }} --}}

            </div>

            <div class="clear"></div>

        </div>

        <div class="clear space10px"></div>

    </div>

    <!--//pd-left-->
    {{-- <div class="pd-right att-list">
        <div class="att-title">{{ $category->name }}</div>

        <!-- Lọc theo thương hiệu -->
        <div class="att-title">Thương hiệu</div>
        <ul>
            @foreach ($brands as $brand)
            <li>
                <input type="checkbox" onclick="applyBrandFilter('{{ $brand->id }}')" {{ $selectedBrand==$brand->id ?
                'checked'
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
    </div> --}}
    <div class="clear"></div>
    @endif
</div>
{{-- <script>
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
  
      // Xóa tất cả các giá trị của thuộc tính này từ URL
      currentUrl.searchParams.delete('attribute[' + attributeName + ']');
  
      // Thêm các giá trị mới vào URL
      params.forEach(param => currentUrl.searchParams.append('attribute[' + attributeName + ']', param));
  
      // Chuyển hướng đến URL mới
      window.location.href = currentUrl.toString();
    }
  
    function applyBrandFilter(brandId) {
        let currentUrl = new URL(window.location.href);  // Lấy URL hiện tại
  
        // Nếu người dùng đã chọn brand và nhấn lại vào checkbox, xóa nó khỏi URL
        if (currentUrl.searchParams.get('brand') == brandId) {
            currentUrl.searchParams.delete('brand');
        } else {
            // Nếu chưa có brand, thêm vào URL
            currentUrl.searchParams.set('brand', brandId);
        }
  
        // Chuyển hướng đến URL mới
        window.location.href = currentUrl.toString();
    }
</script> --}}
@endsection