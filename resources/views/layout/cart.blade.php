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
  </style>

  <div class="clearfix" style="clear: both;"></div>
  <div class="cart-page">
    <section class="box-cart-2021">

      <!--<div class="box-cart-2021-bg"></div>-->
      <form class="cart-form" method="post" enctype="multipart/form-data" action="/send-cart"
        onsubmit="return checkSendCart();">
        <div class="content-cart-all" style="z-index: 0;">
          <div class="content-cart-all-l">
            <div class="box-cart-2021-left">
              <div class="title-cart-new">Điện Máy Phan Hòa</div>
              <div class="content-cart-left-new">
                <div class="content-cln-l">
                  <div class="title-cart-child">Thông tin nhận hàng</div>
                  <div class="item-cart">
                    <input type="text" name="user_info[name]" id="buyer_name" value="nvtg" placeholder="Họ tên*"
                      class="form-control">
                  </div>
                  <div class="item-cart">
                    <input type="text" name="user_info[email]" id="buyer_email" value=""
                      placeholder="Email*" class="form-control">
                  </div>
                  <div class="item-cart">
                    <input type="text" name="user_info[mobile]" id="buyer_mobile" value=""
                      placeholder="Số điện thoại*" class="form-control">
                  </div>
                  <div class="item-cart">
                    <input type="text" name="user_info[address]" id="buyer_address" value=""
                      placeholder="Địa chỉ (tên đường, số nhà)*" class="form-control">
                  </div>
                  <div class="item-cart">
                    <textarea name="user_info[note]" class="form-control" id="buyer_note"
                      placeholder="Ghi chú "></textarea>
                  </div>
                </div>

                <div class="content-cln-r">
                  <div class="box-shipping-new">
                    <div class="title-cart-child">Vận chuyển</div>
                    <div class="ship-note">Vui lòng nhập thông tin thanh toán</div>
                  </div>
                  <div class="box-paymethod-new">
                    <div class="title-cart-child">Thanh toán</div>
                    <div class="box-paymethod-new-ct">
                      <label for="pay_method2" onclick="onepayPaymentCalcFee(2)">
                        <input type="radio" id="pay_method2" name="pay_method" value="2" class="pay_option" checked="">
                        <span class="radiobtn"></span>
                        <span class="txt">Thanh toán tiền mặt khi nhận hàng</span>
                      </label>
                    </div>

                    <div class="box-paymethod-new-ct-dt">
                      <div class="item-dt active" id="pay-detail-2">

                      </div>
                      <div class="item-dt " id="pay-detail-5">

                      </div>
                      <div class="item-dt " id="pay-detail-4">

                      </div>
                      <div class="item-dt " id="pay-detail-3">

                      </div>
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
                  Đơn hàng <span>2</span> sản phẩm
                </div>
                <table>
                  <tbody>
                    <tr class="cartItem js-item-row" data-variant_id="0" data-item_type="product" data-item_id="3538">
                      <td valign="top" width="80" style="text-align: center;">
                        <a href="/electrolux-ewf1024p5wb.html">
                          <img src="{{asset('user/media/product/250_532_ao_smith_ar75_a_s_1_e.jpg')}}"
                            alt="Máy giặt Electrolux Inverter 10kg EWF1024P5WB - Chính hãng" width="80" height="80"
                            style="margin-bottom: 4px;">
                        </a>
                        <br>
                        <a href="javascript:;" class="txt_999 js-delete-cart-item">
                          <i class="fa fa-remove"></i> Xóa
                        </a>
                      </td>
                      <td valign="top">
                        <a href="/electrolux-ewf1024p5wb.html" class="p-c-name">
                          <b style="display: block;font-size: 13px;margin: 4px 0 8px;">Máy giặt Electrolux Inverter 10kg
                            EWF1024P5WB - Chính hãng</b>
                        </a>
                        <span style="font-size: 12px;">Số lượng: </span>
                        <input class="txtnum js-buy-quantity js-quantity-change" value="1" size="5" type="number"
                          style="width: 44px;text-align: center;">
                      </td>
                      <td width="100" valign="top">
                        <input type="hidden" class="buy-price js-buy-price" value="8590000">
                        <span class="total-item-price js-total-price" style="display: none;">8.590.000</span>
                        <p class="js-show-buy-price"
                          style="font-size: 13px;font-weight: 700;color: red;margin-top: 4px;">8.590.000 đ</p>
                      </td>
                    </tr>

                    <tr class="cartItem js-item-row" data-variant_id="0" data-item_type="product" data-item_id="4481">
                      <td valign="top" width="80" style="text-align: center;">
                        <a href="/may-giat-lg-fv1409s4m.html">
                          <img src="{{asset('user/media/product/250_532_ao_smith_ar75_a_s_1_e.jpg')}}"
                            alt="Máy giặt LG AI DD Inverter 9 kg FV1409S4M - Chính hãng" width="80" height="80"
                            style="margin-bottom: 4px;">
                        </a>
                        <br>
                        <a href="javascript:;" class="txt_999 js-delete-cart-item">
                          <i class="fa fa-remove"></i> Xóa
                        </a>
                      </td>
                      <td valign="top">
                        <a href="/may-giat-lg-fv1409s4m.html" class="p-c-name">
                          <b style="display: block;font-size: 13px;margin: 4px 0 8px;">Máy giặt LG AI DD Inverter 9 kg
                            FV1409S4M - Chính hãng</b>
                        </a>
                        <span style="font-size: 12px;">Số lượng: </span>
                        <input class="txtnum js-buy-quantity js-quantity-change" value="1" size="5" type="number"
                          style="width: 44px;text-align: center;">
                      </td>
                      <td width="100" valign="top">
                        <input type="hidden" class="buy-price js-buy-price" value="7490000">
                        <span class="total-item-price js-total-price" style="display: none;">7.490.000</span>
                        <p class="js-show-buy-price"
                          style="font-size: 13px;font-weight: 700;color: red;margin-top: 4px;">7.490.000 đ</p>
                      </td>
                    </tr>

                  </tbody>
                </table>

                <div class="cart-total-content">
                  <div class="item-c">
                    <b class="txt">Tạm tính</b>
                    <b class="price-c total-cart-price js-total-cart-price-temp" id="total_value">16.080.000 đ</b>
                  </div>
                  <div class="item-c">
                    <b class="txt">Phí chuyển đổi</b>
                    <b class="price-c js-onepay-service-fee" id="price-chuyen-doi">0 đ</b>
                  </div>
                  <div class="item-c item-c-total">
                    <b class="txt" style="font-size: 18px;">Tổng cộng</b>
                    <span class="price-c js-total-cart-price" id="total_value_buy">16.080.000 đ</span>
                  </div>
                  <div class="item-c item-c-btn">
                    <button type="submit" id="submit-cart" class="btn btn-red float-right fw-500"
                      style="padding: 8px 30px;font-size: 15px;cursor: pointer;">
                      Đặt hàng
                    </button>

                    <input type="hidden" name="send_order" value="yes">
                    <input type="hidden" id="js-total-before-fee-discount" value="16080000">
                    <input type="hidden" id="js-discount-voucher" value="0">
                    <input type="hidden" name="coupon_code" id="js-coupon-code" value="">
                    <input type="hidden" id="js-discount-membership" value="0">
                    <input type="hidden" name="shipping_fee" id="js-fee-shipping" value="0">
                    <input type="hidden" name="cod_fee" id="js-fee-cod" value="0">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </form>
    </section>
    <div class="clearfix" style="clear: both;"></div>
  </div>
  <div class="clear"></div>
</div>
@endsection