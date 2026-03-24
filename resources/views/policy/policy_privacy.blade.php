@extends('lay_out')
@section('content')
 <div class="about-content col-sm-12 col-md-12 about-policy">
        <div class="tabcontents">
            <h2>Chính Sách Bảo Mật Thông Tin – DienMayPhanHoa</h2>
        </div>
        <div class="policy-content">
            <ol>
                <li><strong>Giới Thiệu:</strong>
                    Công ty Điện máy PHAN Hòa cam kết bảo vệ quyền riêng tư và bảo mật thông tin cá nhân của khách hàng.
                    Chính sách này được thiết lập nhằm tuân thủ các quy định pháp luật Việt Nam và các tiêu chuẩn quốc
                    tế.
                </li>
                <li><strong>Mục Đích Thu Thập Thông Tin:</strong>
                    <ul>
                        <li>Cung cấp và nâng cao chất lượng dịch vụ.</li>
                        <li>Xử lý đơn hàng và đảm bảo giao hàng chính xác, kịp thời.</li>
                        <li>Quản lý và hỗ trợ tài khoản khách hàng.</li>
                        <li>Cải thiện trải nghiệm mua sắm trực tuyến.</li>
                        <li>Cập nhật thông tin về sản phẩm và chương trình khuyến mãi.</li>
                    </ul>
                </li>
                <li><strong>Loại Thông Tin Thu Thập:</strong>
                    <ul>
                        <li>Họ và tên.</li>
                        <li>Địa chỉ email.</li>
                        <li>Số điện thoại.</li>
                        <li>Địa chỉ giao hàng.</li>
                        <li>Thông tin thanh toán (không bao gồm chi tiết thẻ tín dụng).</li>
                        <li>Lịch sử mua hàng và sở thích cá nhân.</li>
                    </ul>
                </li>
                <li><strong>Phương Thức Thu Thập Thông Tin:</strong>
                    <ul>
                        <li>Đăng ký tài khoản trên website.</li>
                        <li>Đặt hàng và thanh toán trực tuyến.</li>
                        <li>Liên hệ và phản hồi từ khách hàng.</li>
                        <li>Khảo sát và nghiên cứu thị trường.</li>
                    </ul>
                </li>
                <li><strong>Sử Dụng Thông Tin:</strong>
                    <ul>
                        <li>Hoàn tất và quản lý đơn hàng.</li>
                        <li>Cung cấp dịch vụ chăm sóc khách hàng hiệu quả.</li>
                        <li>Gửi thông báo về tình trạng đơn hàng.</li>
                        <li>Cải thiện website và dịch vụ của chúng tôi.</li>
                        <li>Gửi thông tin khuyến mãi khi khách hàng đồng ý.</li>
                    </ul>
                </li>
                <li><strong>Bảo Mật Thông Tin:</strong>
                    <ul>
                        <li>Mã hóa dữ liệu khi truyền qua Internet.</li>
                        <li>Ứng dụng các công nghệ bảo mật tiên tiến như SSL.</li>
                        <li>Hạn chế truy cập chỉ cho nhân viên có trách nhiệm.</li>
                        <li>Kiểm tra và nâng cấp các biện pháp bảo mật định kỳ.</li>
                    </ul>
                </li>
                <li><strong>Chia Sẻ Thông Tin:</strong>
                    <ul>
                        <li>Đối tác giao hàng để hoàn thành việc giao hàng.</li>
                        <li>Đối tác thanh toán để xử lý giao dịch.</li>
                        <li>Khi có yêu cầu từ cơ quan chức năng.</li>
                    </ul>
                </li>
                <li><strong>Quyền Của Khách Hàng:</strong>
                    <ul>
                        <li>Truy cập và cập nhật thông tin cá nhân.</li>
                        <li>Yêu cầu ngừng nhận thông tin tiếp thị.</li>
                        <li>Yêu cầu xóa thông tin cá nhân (trừ khi phải lưu trữ theo quy định).</li>
                    </ul>
                </li>
                <li><strong>Thời Gian Lưu Trữ Thông Tin:</strong>
                    Thông tin cá nhân sẽ được lưu trữ trong khoảng thời gian cần thiết để hoàn thành các mục đích đã đề
                    ra hoặc theo quy định pháp luật.
                </li>
                <li><strong>Thay Đổi Chính Sách Bảo Mật:</strong>
                    Chính sách này có thể thay đổi bất cứ lúc nào và sẽ được thông báo trên website của chúng tôi.
                </li>
            </ol>
            <p>Chính sách bảo mật này nhằm đảm bảo sự minh bạch, bảo vệ quyền lợi khách hàng, và thể hiện cam kết lâu
                dài của DienMayPhanHoa.</p>
        </div>
    </div>
<style>
    .about-policy {
        background-color: #f8f9fa;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .tabcontents h2 {
        text-align: center;
        font-size: 28px;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;
    }

    .policy-content ol {
        padding-left: 20px;
        margin-top: 10px;
    }

    .policy-content ul {
        list-style-type: none;
        padding-left: 30px;
        margin-top: 5px;
    }

    .policy-content ul li::before {
        content: '●';
        color: #555;
        font-size: 14px;
        display: inline-block;
        width: 1em;
        margin-right: 10px;
    }

    .policy-content li {
        margin-bottom: 15px;
        line-height: 1.8;
    }

    .policy-content p {
        margin-top: 15px;
        line-height: 1.8;
        font-size: 16px;
        color: #555;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
    }

    table th,
    table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
    }

    table thead {
        background-color: #f1f1f1;
    }
</style>
@endsection