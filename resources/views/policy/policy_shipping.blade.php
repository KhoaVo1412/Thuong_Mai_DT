@extends('lay_out')
@section('content')
    <div class="site_page" style="padding: 125px 0 0 0;">
    </div>
    <div class="about-content col-sm-12 col-md-12 about-policy">
        <div class="tabcontents">
            <h2>Chính Sách Vận Chuyển</h2>
        </div>
        <div class="policy-content">
            <p><strong>Chính Sách Vận Chuyển Và Đổi Trả - DienMayPhanHoa</strong></p>
            <ol>
                <li><strong>Phạm Vi Vận Chuyển </strong>
                    Cung cấp các sản phẩm điện máy, điện lạnh chính hãng tại thành phố Hồ Chí Minh. Chúng tôi cam kết
                    vận chuyển hàng hóa đến mọi địa điểm trong thành phố và các khu vực lân cận một cách nhanh chóng và
                    an toàn.
                </li>
                <li><strong>Thời gian giao hàng</strong>
                    Sẽ được thỏa thuận trực tiếp giữa DienMayPhanHoa và khách hàng, dựa trên xác nhận đơn hàng.
                    <ul>
                        <li>Thông thường, hàng hóa sẽ được giao và lắp đặt trong vòng 3 giờ kể từ khi đơn hàng được
                            xác nhận.
                        </li>
                        <li>Thời gian giao hàng muộn nhất trong ngày là 16h.</li>
                        <li>Đối với các đơn hàng cần giao gấp, vui lòng liên hệ trực tiếp qua hotline 0583 593 999 để
                            được hỗ trợ kịp thời.
                        </li>
                    </ul>
                </li>
                <li><strong>Phí Vận Chuyển DienMayPhanHoa</strong>
                    Áp dụng chính sách miễn phí vận chuyển đến các công trình nội thành thành phố Hồ Chí Minh và các khu
                    vực quận 9, Cát Lái (quận 2), Thủ Đức (thuộc quận 9 cũ) các vùng lân cận.
                </li>
                <li><strong>Điều Kiện Giao Hàng</strong>
                    <ul>
                        <li>Hàng hóa sẽ được giao đến địa chỉ khách hàng đã cung cấp.</li>
                        <li>Khách hàng vui lòng kiểm tra kỹ sản phẩm trước khi ký nhận.</li>
                        <li>Trong trường hợp phát sinh sự cố hoặc sản phẩm có khiếm khuyết, khách hàng vui lòng liên hệ
                            ngay DienMayPhanHoa để được hỗ trợ và chăm sóc tốt nhất.</li>
                    </ul>
                </li>
                <li><strong>Chính Sách Đổi Trả Hàng DienMayPhanHoa</strong>
                    <ol>
                        <li>Cam kết hỗ trợ đổi trả sản phẩm trong vòng 3 ngày nếu sản phẩm gặp lỗi kỹ thuật hoặc không
                            đúng với đơn đặt hàng.</li>
                        <li>Khách hàng cần cung cấp hóa đơn mua hàng.</li>
                        <li>Sản phẩm phải còn nguyên vẹn, đầy đủ phụ kiện kèm theo và bao bì gốc.</li>
                    </ol>
                </li>
            </ol>
            <p>DienMayPhanHoa luôn nỗ lực mang đến dịch vụ giao hàng và đổi trả tốt nhất nhằm đảm bảo sự
                hài lòng tối đa của khách hàng.</p>
        </div>
    </div>
<style>
    .about-policy {
        background-color: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .about-policy h2 {
        font-size: 28px;
        font-weight: 600;
        margin-bottom: 15px;
        color: #333;
        text-align: center;
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;
    }

    .policy-content {
        font-size: 16px;
        line-height: 1.8;
        color: #555;
    }

    .policy-content p {
        margin-bottom: 15px;
    }

    .policy-content ol {
        list-style-type: decimal;
        /* Số thứ tự cho các mục chính */
        padding-left: 20px;
        counter-reset: section;
    }

    .policy-content ol>li {
        counter-increment: section;
        margin-bottom: 10px;
    }

    .policy-content ol>li::before {
        content: counter(section) ". ";
        /* Thêm số thứ tự */
        font-weight: bold;
        margin-right: 5px;
    }

    .policy-content ul {
        list-style-type: none;
        /* Bỏ kiểu gạch đầu dòng mặc định */
        padding-left: 40px;
    }

    .policy-content ul li::before {
        content: '●';
        /* Dấu chấm tròn */
        color: #333;
        font-size: 14px;
        display: inline-block;
        width: 1em;
        margin-right: 10px;
    }
</style>

@endsection