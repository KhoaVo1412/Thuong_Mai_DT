@if($productSearch->count())
@foreach($productSearch as $product)
<div class="search-result-item">
    <a href="{{ route('product.details', $product->slug) }}">
        <img src="{{ asset('public/' . $product->image_main) }}" alt="{{ 'public/'. $product->image_main }}" class="product-image" />
        <div class="product-details">
            <h3 class="product-name">{{ $product->name }}</h3>
            <p class="product-price-sale">{{ number_format($product->price_sale, 2) }} VND</p>
        </div>
    </a>
</div>
@endforeach
@else
<p>Không tìm thấy sản phẩm liên quan.</p>
@endif