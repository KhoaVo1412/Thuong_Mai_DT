@extends('lay_out')
@section('content')
    <div class="about-content col-sm-12 col-md-12 about-policy">
        <div class="tabcontents">
            <h2>THÔNG BÁO TUYỂN DỤNG - ĐIỆN MÁY PHAN HÒA</h2>
        </div>
        <div class="policy-content">
            <p><strong>Địa chỉ:</strong> 582 An Dương Vương, Phường 11, Quận 6, TP.HCM</p>
            <p>Điện máy Phan Hòa đang cần tuyển dụng các vị trí sau:</p>
            <ol>
                <li>
                    <strong>Nhân viên Kế toán (2 người)</strong>
                    <ul>
                        <li><strong>Yêu cầu:</strong> Có kinh nghiệm làm việc trong lĩnh vực kế toán, ưu tiên có kiến
                            thức về kế toán bán hàng.</li>
                        <li><strong>Công việc:</strong> Quản lý sổ sách, theo dõi công nợ, báo cáo tài chính hàng tháng,
                            hỗ trợ các công việc liên quan đến kế toán tại cửa hàng.</li>
                    </ul>
                </li>
                <li>
                    <strong>Nhân viên Lắp đặt (3 người)</strong>
                    <ul>
                        <li><strong>Yêu cầu:</strong> Có kinh nghiệm lắp đặt thiết bị điện tử, điện lạnh.</li>
                        <li><strong>Công việc:</strong> Lắp đặt và kiểm tra các sản phẩm điện máy tại nhà khách hàng,
                            đảm bảo sản phẩm hoạt động đúng tiêu chuẩn.</li>
                    </ul>
                </li>
                <li>
                    <strong>Nhân viên Giao hàng (2 người)</strong>
                    <ul>
                        <li><strong>Yêu cầu:</strong> Nhanh nhẹn, cẩn thận, có sức khỏe tốt.</li>
                        <li><strong>Công việc:</strong> Giao hàng điện máy đến địa chỉ khách hàng theo yêu cầu, đảm bảo
                            giao hàng đúng thời gian và an toàn.</li>
                    </ul>
                </li>
                <li>
                    <strong>Nhân viên Điều phối (1 người)</strong>
                    <ul>
                        <li><strong>Yêu cầu:</strong> Có kinh nghiệm điều phối công việc, quản lý vận chuyển và lắp đặt.
                        </li>
                        <li><strong>Công việc:</strong> Sắp xếp, điều phối lịch giao hàng và lắp đặt cho nhân viên, đảm
                            bảo hoạt động hiệu quả.</li>
                    </ul>
                </li>
            </ol>
            <h3>Quyền lợi:</h3>
            <ul>
                <li>Lương thỏa thuận, phù hợp với kinh nghiệm và năng lực.</li>
                <li>Chế độ phúc lợi đầy đủ theo quy định của pháp luật.</li>
                <li>Môi trường làm việc chuyên nghiệp, năng động.</li>
            </ul>
            <h3>Liên hệ nộp hồ sơ:</h3>
            <ul>
                <li><strong>Địa chỉ:</strong> 582 An Dương Vương, P.11, Q.6, TP.HCM</li>
                <li><strong>Điện thoại:</strong> 0583 593 999</li>
            </ul>
            <p><em>Hãy gia nhập đội ngũ Điện máy Phan Hòa để cùng phát triển!</em></p>
        </div>
    </div>
</body>
<style>
    .about-policy {
        background-color: #f8f9fa;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
        line-height: 1.8;
    }

    .tabcontents h2 {
        text-align: center;
        font-size: 30px;
        font-weight: 700;
        color: #333;
        margin-bottom: 20px;
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;
    }

    .policy-content p {
        margin-bottom: 15px;
        font-size: 16px;
        color: #555;
    }

    .policy-content ol {
        margin-left: 20px;
        margin-bottom: 20px;
    }

    .policy-content ul {
        list-style-type: none;
        padding-left: 20px;
    }

    .policy-content ul li::before {
        content: '●';
        color: #444;
        display: inline-block;
        width: 1em;
        margin-right: 10px;
    }

    .policy-content h3 {
        margin-top: 20px;
        font-size: 20px;
        color: #444;
        font-weight: 600;
    }

    .policy-content em {
        font-style: italic;
        color: #333;
    }
</style>
@endsection