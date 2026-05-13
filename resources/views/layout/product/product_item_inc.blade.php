<div class="product">
    <div class="img">
        <a href="{{ route('product.details', $product->slug) }}" title="">
            <img src="{{ asset('public/' . $product->image_main) }}" alt="Error" loading="lazy">
        </a>
        <div class="quick-add-cart" data-id="{{ $product->id }}" title="Thêm nhanh vào giỏ hàng">
            <i class="fa fa-plus"></i>
        </div>
    </div>
    <h3>
        <p class="name">
            <a href="{{ route('product.details', $product->slug) }}" title="{{$product->name}}">{{$product->name}}</a>
        </p>
    </h3>
    <p class="price">
        {{number_format($product->price_sale, 0, ',', '.')}} <u>đ</u><span class="percent">-{{$product->price_percent}}%</span>
    </p>
    <p class="mprice">{{number_format($product->price, 0, ',', '.')}} <u>đ</u></p>
    <p class="stock">
        @include('layout.product.stock_status', ['product' => $product])
    </p>
</div>
