@extends('lay_out')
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
        <a href="" itemprop="item" class="nopad-l">
          <span itemprop="name"> Thông tin giỏ hàng </span>
        </a>
        <meta itemprop="position" content="2">
      </li>
    </ol>
  </div>
</section>
<div class="container wrap">
  <style>
    .txtnum::-webkit-inner-spin-button,
    .txtnum::-webkit-outer-spin-button {
      opacity: 1;
    }
    .empty-cart {
      text-align: center;
      padding: 50px 0;
    }
    .empty-cart i {
      font-size: 80px;
      color: #ddd;
      margin-bottom: 20px;
    }
    .empty-cart h3 {
      font-size: 24px;
      color: #666;
    }
    .empty-cart a {
      display: inline-block;
      margin-top: 20px;
      padding: 10px 30px;
      background: #2196f3;
      color: #fff;
      border-radius: 5px;
      text-decoration: none;
    }
  </style>

  <div class="clearfix" style="clear: both;"></div>
  <div class="cart-page">
    <section class="">
      @if(count($cart) > 0)
      <form class="cart-form" method="post" enctype="multipart/form-data" action="/send-cart"
        onsubmit="return checkSendCart();">
        @csrf
        <div class="content-cart-all" style="z-index: 0; padding: 25px;">
          <div class="content-cart-all-l">
            <div class="box-cart-2021-left">
              <div class="content-cart-left-new">
                <div class="content-cln-l">
                  <div class="title-cart-child">Thông tin nhận hàng</div>
                  <div class="item-cart">
                    <input type="text" name="user_info[name]" id="buyer_name" value="" placeholder="Họ tên*"
                      class="form-control" required>
                  </div>
                  <div class="item-cart">
                    <input type="text" name="user_info[email]" id="buyer_email" value=""
                      placeholder="Email*" class="form-control" required>
                  </div>
                  <div class="item-cart">
                    <input type="text" name="user_info[mobile]" id="buyer_mobile" value=""
                      placeholder="Số điện thoại*" class="form-control" required>
                  </div>
                  <div class="item-cart">
                    <input type="text" name="user_info[address]" id="buyer_address" value=""
                      placeholder="Địa chỉ (tên đường, số nhà)*" class="form-control" required>
                  </div>
                  <div class="item-cart">
                    <textarea name="user_info[note]" class="form-control" id="buyer_note"
                      placeholder="Ghi chú "></textarea>
                  </div>
                </div>

                <div class="content-cln-r">
                  <div class="box-shipping-new">
                    <div class="title-cart-child">Vận chuyển</div>
                    <div class="ship-note">Miễn phí vận chuyển tại TP.HCM</div>
                  </div>
                  <div class="box-paymethod-new">
                    <div class="title-cart-child">Thanh toán</div>
                    <div class="box-paymethod-new-ct">
                      <label for="pay_method2">
                        <input type="radio" id="pay_method2" name="pay_method" value="2" class="pay_option" checked="">
                        <span class="radiobtn"></span>
                        <span class="txt">Thanh toán tiền mặt khi nhận hàng</span>
                      </label>
                    </div>

                    <div class="box-paymethod-new-ct-dt">
                      <div class="item-dt active" id="pay-detail-2"></div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="cart-l-bot">
                <a href="/">Chính sách giao hàng</a>
                <a href="/">Điều khoản sử dụng</a>
              </div>
            </div>
          </div>

          <div class="content-cart-all-r">
            <div class="box-cart-2021-right">
              <div class="box-pro-cart-new">
                <div class="title-cart-pro">
                  Đơn hàng <span>{{ count($cart) }}</span> sản phẩm
                </div>
                <table>
                  <tbody>
                    @foreach($cart as $id => $details)
                    <tr class="cartItem js-item-row" data-id="{{ $id }}">
                      <td valign="top" width="80" style="text-align: center;">
                        <a href="{{ route('product.details', $details['slug']) }}">
                          <img src="{{ asset('public/' . $details['image']) }}"
                            alt="{{ $details['name'] }}" width="80" height="80"
                            style="margin-bottom: 4px; object-fit: cover;">
                        </a>
                        <br>
                        <a href="javascript:;" class="txt_999 js-delete-cart-item delete-product">
                          <i class="fa fa-remove"></i> Xóa
                        </a>
                      </td>
                      <td valign="top">
                        <a href="{{ route('product.details', $details['slug']) }}" class="p-c-name">
                          <b style="display: block;font-size: 13px;margin: 4px 0 8px;">{{ $details['name'] }}</b>
                        </a>
                        <span style="font-size: 12px;">Số lượng: </span>
                        <input class="txtnum js-buy-quantity js-quantity-change update-cart" value="{{ $details['quantity'] }}" size="5" type="number" min="1"
                          style="width: 44px;text-align: center;">
                      </td>
                      <td width="100" valign="top">
                        <input type="hidden" class="buy-price js-buy-price" value="{{ $details['price'] }}">
                        <p class="js-show-buy-price"
                          style="font-size: 13px;font-weight: 700;color: red;margin-top: 4px;">{{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }} đ</p>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>

                <div class="cart-total-content">
                  <div class="item-c">
                    <b class="txt">Tạm tính</b>
                    <b class="price-c total-cart-price js-total-cart-price-temp" id="total_value">{{ number_format($total, 0, ',', '.') }} đ</b>
                  </div>
                  <div class="item-c">
                    <b class="txt">Phí vận chuyển</b>
                    <b class="price-c js-onepay-service-fee" id="price-chuyen-doi">0 đ</b>
                  </div>
                  <div class="item-c item-c-total">
                    <b class="txt" style="font-size: 18px;">Tổng cộng</b>
                    <span class="price-c js-total-cart-price" id="total_value_buy">{{ number_format($total, 0, ',', '.') }} đ</span>
                  </div>
                  <div class="item-c item-c-btn">
                    <button type="submit" id="submit-cart" class="btn btn-red float-right fw-500"
                      style="padding: 8px 30px;font-size: 15px;cursor: pointer;">
                      Đặt hàng
                    </button>

                    <input type="hidden" name="send_order" value="yes">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
      @else
      <div class="empty-cart">
        <i class="fa fa-shopping-cart"></i>
        <h3>Giỏ hàng của bạn đang trống</h3>
        <a href="/">Tiếp tục mua sắm</a>
      </div>
      @endif
    </section>
    <div class="clearfix" style="clear: both;"></div>
  </div>
  <div class="clear"></div>
</div>

<script>
  $(document).ready(function() {
    // Cập nhật số lượng
    $(".update-cart").change(function (e) {
        e.preventDefault();
        var ele = $(this);
        var id = ele.parents("tr").attr("data-id");
        var quantity = ele.val();

        if (quantity < 1) {
            ele.val(1);
            quantity = 1;
        }

        $.ajax({
            url: '{{ route('cart.update') }}',
            method: "POST",
            data: {
                _token: '{{ csrf_token() }}', 
                id: id, 
                quantity: quantity
            },
            success: function (response) {
                if(response.status === 'success') {
                  ele.parents("tr").find(".js-show-buy-price").text(response.item_total);
                  $("#total_value").text(response.total);
                  $("#total_value_buy").text(response.total);
                }
            }
        });
    });

    // Xóa sản phẩm
    $(".delete-product").click(function (e) {
        e.preventDefault();
        var ele = $(this);
        if(confirm("Bạn có chắc muốn xóa sản phẩm này?")) {
            $.ajax({
                url: '{{ route('cart.remove') }}',
                method: "POST",
                data: {
                    _token: '{{ csrf_token() }}', 
                    id: ele.parents("tr").attr("data-id")
                },
                success: function (response) {
                    if(response.status === 'success') {
                      ele.parents("tr").remove();
                      $("#total_value").text(response.total);
                      $("#total_value_buy").text(response.total);
                      $(".title-cart-pro span").text(response.cart_count);
                      
                      if(response.cart_count == 0) {
                        location.reload(); // Tải lại để hiện giao diện giỏ hàng trống
                      }
                    }
                }
            });
        }
    });
  });
</script>
@endsection