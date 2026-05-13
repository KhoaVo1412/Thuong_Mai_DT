@foreach ($products as $val)
<div class="product">
    <div class="img">
        <a href="{{ route('product.details', $val->slug) }}" title="">
            <img src="{{ asset('public/' . $val->image_main) }}" alt="Error" loading="lazy">
        </a>
        <div class="quick-add-cart" data-id="{{ $val->id }}" title="Thêm nhanh vào giỏ hàng">
            <i class="fa fa-plus"></i>
        </div>
    </div>
    <h3>
        <p class="name">
            <a href="{{ route('product.details', $val->slug) }}" title="{{$val->name}}">{{$val->name}}</a>
        </p>
    </h3>
    <p class="price">
        {{number_format($val->price_sale, 0, ',', '.')}} <u>đ</u><span class="percent">-{{$val->price_percent}}%</span>
    </p>
    <p class="mprice">{{number_format($val->price, 0, ',', '.')}} <u>đ</u></p>
    <p class="stock">
        @include('layout.product.stock_status', ['val' => $val])
    </p>
</div>
@endforeach