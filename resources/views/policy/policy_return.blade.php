@extends('lay_out')
@section('content')
 <div class="about-content col-sm-12 col-md-12 about-policy">
        <div class="tabcontents">
            <h2>Chính Sách Đổi Trả</h2>
        </div>
        <div class="policy-content">
            <h3>I. Đối Với Sản Phẩm Lỗi Trong Vòng 35 Ngày</h3>
            <ol>
                <li><strong>Đổi sản phẩm mới cùng model:</strong>
                    <ul>
                        <li><strong>Điện tử/Điện lạnh:</strong> Yêu cầu biên bản xác nhận lỗi từ hãng sản xuất, thông
                            tin mua hàng từ Điện Máy Phan Hòa và Phiếu Bảo Hành kèm theo (không áp dụng đổi phụ kiện).
                        </li>
                        <li><strong>Gia dụng:</strong> Yêu cầu biên bản xác nhận lỗi từ hãng sản xuất, thông tin mua
                            hàng từ DienMayPhanHoa và Phiếu Bảo Hành kèm theo (không áp dụng đổi thùng sản phẩm).</li>
                    </ul>
                </li>
                <li><strong>Đổi sang model khác:</strong> Sản phẩm mới phải có giá trị lớn hơn hoặc bằng sản phẩm cũ,
                    khách hàng sẽ phải bù phần chênh lệch.</li>
            </ol>
            <h4>Các tiêu chuẩn áp dụng cho sản phẩm lỗi:</h4>
            <table>
                <thead>
                    <tr>
                        <th>Ngành hàng</th>
                        <th>Không thùng</th>
                        <th>Trầy xước</th>
                        <th>Móp/Bể</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Điện lạnh</td>
                        <td>Chấp nhận</td>
                        <td>Không chấp nhận</td>
                        <td>Không chấp nhận</td>
                    </tr>
                    <tr>
                        <td>Gia dụng</td>
                        <td>Chấp nhận</td>
                        <td>Không chấp nhận</td>
                        <td>Không chấp nhận</td>
                    </tr>
                    <tr>
                        <td>Tivi</td>
                        <td>Không chấp nhận</td>
                        <td>Không chấp nhận</td>
                        <td>Không chấp nhận</td>
                    </tr>
                </tbody>
            </table>
            <h3>II. Đối Với Sản Phẩm Không Lỗi Nhưng Khách Hàng Muốn Đổi Trả</h3>
            <p>Chính sách đổi trả này áp dụng tùy theo từng sản phẩm và trường hợp cụ thể khi hàng không có lỗi kỹ
                thuật. Trong các trường hợp này, Điện Máy Phan HòaHòa sẽ có quyết định cuối cùng.</p>
            <h4>Biểu phí tham khảo khi đổi/trả hàng:</h4>
            <ul>
                <li>Trong 10 ngày đầu tiên kể từ ngày mua: Thu phí 30% giá trị hóa đơn.</li>
                <li>Từ ngày thứ 11 đến ngày thứ 30: Thu phí 45% giá trị hóa đơn.</li>
            </ul>
            <h4>Hình thức đổi trả:</h4>
            <ul>
                <li>Khách hàng thực hiện đổi trả hàng tại kho của DienMayPhanHoa.</li>
                <li>Trường hợp đổi tại cửa hàng hoặc giao đổi tại nhà, phòng kinh doanh của Điện Máy Phan HòaHòa sẽ báo phí
                    tùy theo sản phẩm và khoảng cách địa lý.</li>
            </ul>
            <h4>Điều kiện áp dụng đổi trả hàng:</h4>
            <ul>
                <li>Sản phẩm phải còn nguyên đai, nguyên kiện, chưa qua sử dụng, 100% mới và đi kèm đầy đủ hóa đơn,
                    phiếu bảo hành.</li>
                <li>Tên, số sê-ri/IMEI của sản phẩm phải trùng khớp với thông tin trên hóa đơn.</li>
                <li>Sản phẩm vẫn còn nguyên tem niêm phong của nhà sản xuất.</li>
            </ul>
            <p>DienMayPhanHoa luôn nỗ lực mang lại dịch vụ tốt nhất để đảm bảo quyền lợi cho khách hàng trong quá trình
                mua sắm.</p>
        </div>
    </div>

<style>
    .about-policy {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        font-family: Arial, sans-serif;
    }

    .tabcontents h2 {
        text-align: center;
        font-size: 28px;
        font-weight: bold;
        color: #333;
        margin-bottom: 15px;
        border-bottom: 2px solid #ccc;
        padding-bottom: 10px;
    }

    .policy-content h3,
    .policy-content h4 {
        color: #444;
        margin-top: 20px;
        font-weight: 600;
    }

    .policy-content p {
        margin-bottom: 15px;
        line-height: 1.8;
        font-size: 16px;
        color: #555;
    }

    .policy-content ol,
    .policy-content ul {
        margin-bottom: 15px;
        padding-left: 20px;
    }

    .policy-content ul li::before {
        content: '●';
        /* Dấu chấm tròn */
        color: #333;
        margin-right: 10px;
        display: inline-block;
        width: 1em;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    table thead th {
        background-color: #e9ecef;
        font-weight: bold;
        padding: 10px;
        border: 1px solid #dee2e6;
        text-align: center;
    }

    table tbody td {
        padding: 10px;
        border: 1px solid #dee2e6;
        text-align: center;
    }

    table tbody tr:nth-child(even) {
        background-color: #f1f1f1;
    }
</style>

@endsection
   