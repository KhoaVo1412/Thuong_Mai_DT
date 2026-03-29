@if(isset($product) && $product->status == 'Còn Hàng')
    <i class="fa fa-shopping-cart"></i> Còn hàng
@elseif(isset($val) && $val->status == 'Còn Hàng')
    <i class="fa fa-shopping-cart"></i> Còn hàng
@else
    <i class="fa fa-shopping-cart"></i> <span style="color: red;">Hết hàng</span>
@endif
