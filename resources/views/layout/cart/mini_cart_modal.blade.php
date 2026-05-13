<div class="mini-cart-header">
    <h3>Giỏ hàng của bạn ({{ count($cart) }} sản phẩm)</h3>
    <span class="close-mini-cart">&times;</span>
</div>
<div class="mini-cart-body">
    @if(count($cart) > 0)
        <div class="mini-cart-items">
            @foreach($cart as $id => $details)
                <div class="mini-cart-item" data-id="{{ $id }}">
                    <div class="item-img">
                        <img src="{{ asset($details['image']) }}" alt="{{ $details['name'] }}">
                    </div>
                    <div class="item-info">
                        <p class="item-name">{{ $details['name'] }}</p>
                        <p class="item-price">{{ number_format($details['price'], 0, ',', '.') }} đ x {{ $details['quantity'] }}</p>
                    </div>
                    <div class="item-remove" data-id="{{ $id }}">
                        <i class="fa fa-trash"></i>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mini-cart-total">
            <span>Tổng cộng:</span>
            <span class="total-price">{{ number_format($total, 0, ',', '.') }} đ</span>
        </div>
    @else
        <div class="empty-mini-cart">
            <i class="fa fa-shopping-basket"></i>
            <p>Giỏ hàng đang trống</p>
        </div>
    @endif
</div>
<div class="mini-cart-footer">
    <a href="{{ url('/gio-hang') }}" class="btn-go-to-cart">Xem chi tiết giỏ hàng</a>
    @if(count($cart) > 0)
        <!-- <a href="{{ url('/checkout') }}" class="btn-checkout">Thanh toán</a> -->
    @endif
</div>
