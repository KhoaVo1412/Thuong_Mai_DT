@extends('welcome')
@section('content')
<section class="section-breakcrumb routing page-padding">
    <div class="global-breadcrumb container wrap">
      <ol itemscope="" itemtype="http://schema.org/BreadcrumbList" class="list d-flex">
        <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
          <a href="index.html" itemprop="item" class="nopad-l">
            <span itemprop="name">Trang chủ</span>
          </a>
          <meta itemprop="position" content="1">
        </li>

        <li class="routing-link" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
          <a href="dang-nhap.html" itemprop="item" class="nopad-l">
            <span itemprop="name"> Đăng nhập tài khoản </span>
          </a>
          <meta itemprop="position" content="2">
        </li>
      </ol>
      </div>
  </section>
  <div class="container wrap">
    <style>.page_sub7 .input{padding: 5px;}</style>

<div class="page_sub7">
<div class="page_sub7_in">
<div class="shadow10px whome" style="margin-bottom: 20px;padding: 15px;">
  <form id="js-login-form" onsubmit="return false;" data-gtm-form-interact-id="0">

    <table cellspacing="0" cellpadding="6" style="width:100%;">
      <tbody>
        <tr>
          <td style="width: 50%;" id="login_col">
            <div id="login_title" style="padding: 5px 0px 10px;font-size: 13px;"><b>Thông tin khách hàng đăng nhập hệ thống</b></div>
            <table cellpadding="5" cellspacing="0">
              <tbody><tr>
                <td>Email đăng nhập</td>
                <td><input class="input" type="email" size="40" name="info[email]" id="email" data-gtm-form-interact-field-id="0"></td>
              </tr>
              <tr>
                <td>Mật khẩu</td>
                <td><input class="input" type="password" size="40" name="info[password]" id="password"></td>
              </tr>
              <tr>
                <td></td>
                <td>
                  <div style="position: relative;">
                    <input type="submit" value="Đăng nhập" onclick="customerLogin();">
                    <!--
                    hoặc
                    <a href="javascript:;" onclick="open_oauth('Facebook')">
                      <img src="/static/assets/default/images/fb.png" style="height: 20px;position: relative;top: 0;">
                    </a>
                    <a href="javascript:;" onclick="open_oauth('Google')">
                      <img src="/static/assets/default/images/gmail.png" style="height: 20px;position: relative;top: 0;">
                    </a>
                    -->
                  </div>
                </td>
              </tr>
            </tbody></table>
          </td>
          <td width="10px">&nbsp;</td>
          <td valign="top" style="line-height: 18px;">
            <div style="padding: 5px 0px 10px; font-size: 13px;"><b>Bạn chưa là thành viên</b></div>
            Đăng ký là thành viên để hưởng nhiều lợi ích và đặt mua hàng dễ dàng hơn.
            <p><a class="button" href="dang-ky.html" style="">Đăng ký tài khoản</a></p>
          </td>
        </tr>
      </tbody>
    </table>

    <div style="line-height: 18px;padding-left: 5px;margin: 20px 0 0;">
      <b>Trợ giúp</b> <br>
      1. Nếu bạn quên mật khẩu, vui lòng yêu cầu <a href="quen-mat-khau.html"> quên mật khẩu </a> <br>
      2. Nếu bạn không đăng ký thành viên được, vui lòng gửi email tới chúng tôi <br>
      3. Hoặc gọi điện tới chúng tôi để được tư vấn.
    </div>
  </form>
</div>
</div>
</div>
    <div class="clear"></div>
  </div>
@endsection
