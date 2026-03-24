@extends('lay_out')
@section('content')
    <div class="about-content col-sm-12 col-md-12 about-policy">
        <div class="tabcontents">
            <h2>Chính Sách Bảo Hành</h2>
        </div>
        <div class="policy-content">
            <p><strong>Chính Sách Bảo Hành của DienMayPhanHoa</strong></p>
            <ol>
                <li><strong>Mục Đích Và Phạm Vi:</strong>
                    Chính sách này áp dụng cho tất cả các sản phẩm do DienMayPhanHoa cung cấp với cam kết bảo vệ quyền
                    lợi khách hàng và khẳng định uy tín của chúng tôi.
                </li>
                <li><strong>Thời Gian Bảo Hành:</strong>
                    Mỗi sản phẩm có thời gian bảo hành theo đúng quy định từ nhà sản xuất.
                </li>
                <li><strong>Điều Kiện Áp Dụng Bảo Hành:</strong>
                    <ul>
                        <li>Sản phẩm còn trong thời gian bảo hành, tính từ ngày mua hoặc ngày đăng ký.</li>
                        <li>Sản phẩm gặp lỗi kỹ thuật do nhà sản xuất.</li>
                        <li>Có Phiếu Bảo Hành hợp lệ và hóa đơn mua hàng khớp thông tin.</li>
                    </ul>
                </li>
                <li><strong>Những Trường Hợp Không Được Bảo Hành:</strong>
                    <ul>
                        <li>Sản phẩm hết thời gian bảo hành.</li>
                        <li>Lỗi do sử dụng không đúng hướng dẫn.</li>
                        <li>Sự cố do thiên tai, hỏa hoạn hoặc ngập nước.</li>
                        <li>Sửa chữa bởi đơn vị không ủy quyền.</li>
                    </ul>
                </li>
                <li><strong>Quy Trình Bảo Hành:</strong>
                    <ol>
                        <li>Tiếp nhận yêu cầu qua hotline, Zalo, website, hoặc cửa hàng.</li>
                        <li>Kiểm tra tính hợp lệ và tình trạng sản phẩm.</li>
                        <li>Sửa chữa hoặc thay thế linh kiện nếu cần.</li>
                        <li>Kiểm tra và bàn giao sản phẩm sau bảo hành.</li>
                    </ol>
                </li>
                <li><strong>Dịch Vụ Hậu Mãi:</strong>
                    <ul>
                        <li>Cung cấp linh kiện chính hãng.</li>
                        <li>Hỗ trợ bảo hành 24/7 qua nhiều kênh.</li>
                        <li>Cung cấp dịch vụ bảo trì định kỳ cho các sản phẩm lớn.</li>
                    </ul>
                </li>
            </ol>
            <p>Chính sách này không chỉ bảo vệ quyền lợi của khách hàng mà còn khẳng định sự tận tâm và chất lượng của
                DienMayPhanHoa.</p>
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
 