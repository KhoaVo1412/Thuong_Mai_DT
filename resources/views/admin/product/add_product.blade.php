@extends('welcome')
@section('admin_content')
<script src="https://cdn.ckeditor.com/4.25.0/standard/ckeditor.js"></script>
<style>
    #dynamic-attributes {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        /* 3 columns of equal width */
        gap: 20px;
        /* Spacing between the items */
    }

    #dynamic-attributes .attribute-group {
        display: flex;
        flex-direction: column;
    }

    #dynamic-attributes .attribute-group label {
        margin-bottom: 5px;
        font-weight: bold;
    }

    #dynamic-attributes .attribute-group input[type="text"] {
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
</style>
<section style="padding:  0px 20px 0px 20px;">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Thêm Sản Phẩm</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('all-product')}}">Danh Sách Sản
                            Phẩm</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Thêm Sản Phẩm</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <form id="form-account" action="{{ route('save-product') }}" method="POST" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            Thêm Sản Phẩm
                        </div>
                        <div class="prism-toggle">
                            <button type="submit" class="btn btn-secondary">Lưu</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row modal-body gy-4">
                            {{-- Hình --}}
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="d-flex justify-content-center align-items-center flex-column">
                                    <div id="image-container"
                                        class="position-relative border border-info overflow-hidden"
                                        style="width: 150px; height: 100px;">
                                        <img id="profile-image" src="" alt="image_main"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                        <input name="image_main" type="file" id="image-upload" accept="image/*"
                                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">
                                    </div>
                                    <a href="#" id="upload-link" class="text-muted mt-3"
                                        style="font-size: 13px; text-decoration: underline;">
                                        Chọn ảnh
                                    </a>
                                    <span class="error text-danger mt-2 d-none">Ảnh Sản Phẩm là bắt buộc</span>
                                </div>
                            </div>


                            {{-- Tên SP --}}
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="" class="form-label">Tên Sản Phẩm</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                                    placeholder="Tên Sản Phẩm" required>
                                <span class="error" style="">Tên Sản Phẩm là bắt buộc</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="" class="form-label">Mô Tả thông tin</label>
                                <input type="text" class="form-control" name="desc" value="{{ old('desc') }}"
                                    placeholder="" required>
                                <span class="error" style="">Tên</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="" class="form-label">Model</label>
                                <input type="text" class="form-control" name="model" value="{{ old('model') }}"
                                    placeholder="" required>
                                <span class="error" style=""></span>
                            </div>
                            {{-- Danh Muc --}}
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                {{-- <label for="category_id" class="form-label">Danh Mục</label>
                                <select class="form-control" name="category_id" required>
                                    <option value="">Chọn Danh Mục</option>
                                    @foreach ($categories as $val)
                                    <option value="{{ $val->id }}" {{ old('category_id')==$val->id ? 'selected' : ''
                                        }}>{{ $val->name }}</option>
                                    @endforeach
                                </select>
                                <span class="error" style="">Danh Mục là bắt buộc</span> --}}
                                <label class="form-label">Danh mục</label>
                                <select id="category_id" name="category_id" class="form-control" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($categories as $cate)
                                    <option value="{{ $cate->id }}">{{ $cate->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Giá khuyến mãi -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="price_sale" class="form-label">Giá Khuyến Mãi</label>
                                <input type="number" class="form-control" id="price_sale" name="price_sale"
                                    placeholder="Giá KM" required>
                                <span class="error" id="price_sale-error">Giá KM là bắt buộc</span>
                            </div>

                            <!-- Phần trăm giảm -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="price_percent" class="form-label">Giá giảm (%)</label>
                                <input type="number" class="form-control" id="price_percent" name="price_percent"
                                    placeholder="% giảm" required min="1" max="100">
                                <span class="error" id="price_percent-error">Giá giảm % là bắt buộc</span>
                            </div>

                            <!-- Giá gốc -->
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="price" class="form-label">Giá</label>
                                <input type="number" class="form-control" id="price" name="price" placeholder="Giá"
                                    readonly>
                                <span class="error" id="price-error">Giá là bắt buộc</span>
                            </div>

                            <input type="hidden" id="price_amount" name="price_amount">


                            {{-- Hãng --}}
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="brand_id" class="form-label">Hãng</label>
                                {{-- <select class="form-control" name="brand_id" required>
                                    <option value="">Chọn Hãng</option>
                                    @foreach ($brands as $val)
                                    <option value="{{ $val->id }}" {{ old('brand_id')==$val->id ? 'selected' : '' }}>{{
                                        $val->name }}</option>
                                    @endforeach
                                </select> --}}
                                <select id="brand_id" name="brand_id" class="form-select" disabled required>
                                    <option value="">-- Chọn hãng --</option>
                                </select>
                                <span class="error" style="">Hãng là bắt buộc</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="name" class="form-label">Ảnh mô tả chi tiết (max 20 images)</label>
                                <div class="d-flex">
                                    <input class="form-control" type="file" name="images[]" multiple>
                                </div>
                            </div>
                        </div>


                        <div id="dynamic-attributes">
                            <!-- Các trường thuộc tính sẽ được chèn vào đây dựa trên loại sản phẩm -->
                        </div>

                        <div class="col-xl-12">
                            <label for="video" class="form-label">Video Mô Tả</label>
                            <div class="d-flex">
                                <input type="file" name="video" accept="video/*">
                            </div>
                        </div>
                        <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                            <label for="description" class="form-label">Mô Tả</label>
                            <textarea class="form-control" name="description" id="description"
                                rows="10">{{ old('description') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="card-footer border-top-0 d-none">
                </div>
        </div>
        </form>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
  const cateEl  = document.getElementById('category_id');
  const brandEl = document.getElementById('brand_id');

  cateEl.addEventListener('change', async function () {
    const cid = this.value;
    brandEl.innerHTML = '<option value="">-- Chọn hãng --</option>';
    brandEl.disabled = true;

    if (!cid) return;

    try {
      const url = `{{ route('brands.byCategory') }}?category_id=${encodeURIComponent(cid)}`;
      const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
      const data = await res.json();

      if (Array.isArray(data) && data.length) {
        data.forEach(b => {
          const opt = document.createElement('option');
          opt.value = b.id;
          opt.textContent = b.category_name ? `${b.name} (${b.category_name})` : b.name;
          brandEl.appendChild(opt);
        });
        brandEl.disabled = false;
      } else {
        brandEl.innerHTML = '<option value="">(Không có hãng trong danh mục này)</option>';
      }
    } catch (e) {
      console.error(e);
      brandEl.innerHTML = '<option value="">(Lỗi tải hãng)</option>';
    }
  });
});
</script>
<script>
    CKEDITOR.replace('description');
</script>
<script>
    document.querySelector('select[name="category_id"]').addEventListener('change', function() {
    var categoryId = this.value;
    var attributeContainer = document.getElementById('dynamic-attributes');
    
    // Xóa các thuộc tính hiện tại
    attributeContainer.innerHTML = '';

    // Kiểm tra loại sản phẩm và thêm các trường tương ứng
    if (categoryId == '1') { // máy lạnh
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Công suất:</label><input type="text" name="attributes[0][name]" value="Công suất" hidden /><input type="text" name="attributes[0][value]" placeholder="Công suất" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Loại máy:</label><input type="text" name="attributes[1][name]" value="Loại máy" hidden /><input type="text" name="attributes[1][value]" placeholder="Loại máy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Xuất xứ:</label><input type="text" name="attributes[2][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[2][value]" placeholder="Xuất xứ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Công nghệ Inverter:</label><input type="text" name="attributes[3][name]" value="Công nghệ Inverter" hidden /><input type="text" name="attributes[3][value]" placeholder="Công nghệ Inverter" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Công suất tiêu thụ điện trung bình:</label><input type="text" name="attributes[4][name]" value="Công suất tiêu thụ điện trung bình" hidden /><input type="text" name="attributes[4][value]" placeholder="Công suất tiêu thụ điện trung bình" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Tiện ích:</label><input type="text" name="attributes[5][name]" value="Tiện ích" hidden /><input type="text" name="attributes[5][value]" placeholder="Tiện ích" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Kháng khuẩn khử mùi:</label><input type="text" name="attributes[6][name]" value="Kháng khuẩn khử mùi" hidden /><input type="text" name="attributes[6][value]" placeholder="Kháng khuẩn khử mùi" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Loại Gas:</label><input type="text" name="attributes[7][name]" value="Loại Gas" hidden /><input type="text" name="attributes[7][value]" placeholder="Loại Gas" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Thông tin cục lạnh:</label><input type="text" name="attributes[8][name]" value="Thông tin cục lạnh" hidden /><input type="text" name="attributes[8][value]" placeholder="Thông tin cục lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Thông tin cục nóng:</label><input type="text" name="attributes[9][name]" value="Thông tin cục nóng" hidden /><input type="text" name="attributes[9][value]" placeholder="Thông tin cục nóng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Bảo hành chính hãng:</label><input type="text" name="attributes[10][name]" value="Bảo hành chính hãng" hidden /><input type="text" name="attributes[10][value]" placeholder="Bảo hành chính hãng" /></div>';

    } else if (categoryId == '2') { //TiVi
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Loại Tivi:</label><input type="text" name="attributes[0][name]" value="Loại Tivi" hidden /><input type="text" name="attributes[0][value]" placeholder="Loại Tivi" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Kích cỡ màn hình:</label><input type="text" name="attributes[1][name]" value="Kích cỡ màn hình" hidden /><input type="text" name="attributes[1][value]" placeholder="Kích cỡ màn hình" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Độ phân giải:</label><input type="text" name="attributes[2][name]" value="Độ phân giải" hidden /><input type="text" name="attributes[2][value]" placeholder="Độ phân giải" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Bluetooth:</label><input type="text" name="attributes[3][name]" value="Bluetooth" hidden /><input type="text" name="attributes[3][value]" placeholder="Bluetooth" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Kết nối Internet:</label><input type="text" name="attributes[4][name]" value="Kết nối Internet" hidden /><input type="text" name="attributes[4][value]" placeholder="Kết nối Internet" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">USB:</label><input type="text" name="attributes[5][name]" value="USB" hidden /><input type="text" name="attributes[5][value]" placeholder="USB" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Tích hợp đầu thu kỹ thuật số:</label><input type="text" name="attributes[6][name]" value="Tích hợp đầu thu kỹ thuật số" hidden /><input type="text" name="attributes[6][value]" placeholder="Tích hợp đầu thu kỹ thuật số" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Hệ điều hành, giao diện:</label><input type="text" name="attributes[7][name]" value="Hệ điều hành, giao diện" hidden /><input type="text" name="attributes[7][value]" placeholder="Hệ điều hành, giao diện" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Xuất xứ:</label><input type="text" name="attributes[8][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[8][value]" placeholder="Xuất xứ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Bảo hành:</label><input type="text" name="attributes[9][name]" value="Bảo hành" hidden /><input type="text" name="attributes[9][value]" placeholder="Bảo hành" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Bảo hành chính hãng:</label><input type="text" name="attributes[10][name]" value="Bảo hành chính hãng" hidden /><input type="text" name="attributes[10][value]" placeholder="Bảo hành chính hãng" /></div>';
    }
    else if(categoryId == '3'){// Tủ Lạnh
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Kiểu tủ:</label><input type="text" name="attributes[0][name]" value="Kiểu tủ" hidden /><input type="text" name="attributes[0][value]" placeholder="Kiểu tủ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Dung tích tủ:</label><input type="text" name="attributes[1][name]" value="Dung tích tủ" hidden /><input type="text" name="attributes[1][value]" placeholder="Dung tích tủ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Dung tích tổng:</label><input type="text" name="attributes[2][name]" value="Dung tích tổng" hidden /><input type="text" name="attributes[2][value]" placeholder="Dung tích tổng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Dung tích ngăn đá:</label><input type="text" name="attributes[3][name]" value="Dung tích ngăn đá" hidden /><input type="text" name="attributes[3][value]" placeholder="Dung tích ngăn đá" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Dung tích ngăn lạnh:</label><input type="text" name="attributes[4][name]" value="Dung tích ngăn lạnh" hidden /><input type="text" name="attributes[4][value]" placeholder="Dung tích ngăn lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Chất liệu cửa tủ lạnh, ngăn lạnh:</label><input type="text" name="attributes[5][name]" value="Chất liệu cửa tủ lạnh, ngăn lạnh" hidden /><input type="text" name="attributes[5][value]" placeholder="Chất liệu cửa tủ lạnh, ngăn lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Xuất xứ:</label><input type="text" name="attributes[6][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[6][value]" placeholder="Xuất xứ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Chất liệu ống dẫn gas, dàn lạnh:</label><input type="text" name="attributes[7][name]" value="Chất liệu ống dẫn gas, dàn lạnh" hidden /><input type="text" name="attributes[7][value]" placeholder="Chất liệu ống dẫn gas, dàn lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Công suất tiêu thụ công bố theo TCVN:</label><input type="text" name="attributes[8][name]" value="Công suất tiêu thụ công bố theo TCVN" hidden /><input type="text" name="attributes[8][value]" placeholder="Công suất tiêu thụ công bố theo TCVN" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Công nghệ tiết kiệm điện:</label><input type="text" name="attributes[9][name]" value="Công nghệ tiết kiệm điện" hidden /><input type="text" name="attributes[9][value]" placeholder="Công nghệ tiết kiệm điện" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Bảo hành chính hãng:</label><input type="text" name="attributes[10][name]" value="Bảo hành chính hãng" hidden /><input type="text" name="attributes[10][value]" placeholder="Bảo hành chính hãng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute11">Kích thước tủ lạnh:</label><input type="text" name="attributes[11][name]" value="Kích thước tủ lạnh" hidden /><input type="text" name="attributes[11][value]" placeholder="Kích thước tủ lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute12">Tính năng:</label><input type="text" name="attributes[12][name]" value="Tính năng" hidden /><input type="text" name="attributes[12][value]" placeholder="Tính năng" /></div>';
    }
    else if (categoryId == '5') { //máy giặt
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Dung tích:</label><input type="text" name="attributes[0][name]" value="Dung tích" hidden /><input type="text" name="attributes[0][value]" placeholder="Dung tích" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Lồng giặt:</label><input type="text" name="attributes[1][name]" value="Lồng giặt" hidden /><input type="text" name="attributes[1][value]" placeholder="Lồng giặt" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Khối lượng giặt:</label><input type="text" name="attributes[2][name]" value="Khối lượng giặt" hidden /><input type="text" name="attributes[2][value]" placeholder="Khối lượng giặt" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Kiểu động cơ:</label><input type="text" name="attributes[3][name]" value="Kiểu động cơ" hidden /><input type="text" name="attributes[3][value]" placeholder="Kiểu động cơ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Tốc độ quay vắt tối đa:</label><input type="text" name="attributes[4][name]" value="Tốc độ quay vắt tối đa" hidden /><input type="text" name="attributes[4][value]" placeholder="Tốc độ quay vắt tối đa" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Chất liệu lồng giặt:</label><input type="text" name="attributes[5][name]" value="Chất liệu lồng giặt" hidden /><input type="text" name="attributes[5][value]" placeholder="Chất liệu lồng giặt" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Chất liệu vỏ máy:</label><input type="text" name="attributes[6][name]" value="Chất liệu vỏ máy" hidden /><input type="text" name="attributes[6][value]" placeholder="Chất liệu vỏ máy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Chất liệu nắp máy:</label><input type="text" name="attributes[7][name]" value="Chất liệu nắp máy" hidden /><input type="text" name="attributes[7][value]" placeholder="Chất liệu nắp máy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Xuất xứ:</label><input type="text" name="attributes[8][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[8][value]" placeholder="Xuất xứ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Bảo hành:</label><input type="text" name="attributes[9][name]" value="Bảo hành" hidden /><input type="text" name="attributes[9][value]" placeholder="Bảo hành" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Thời gian bảo hành động cơ:</label><input type="text" name="attributes[10][name]" value="Thời gian bảo hành động cơ" hidden /><input type="text" name="attributes[10][value]" placeholder="Thời gian bảo hành động cơ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute11">Hiệu suất sử dụng điện:</label><input type="text" name="attributes[11][name]" value="Hiệu suất sử dụng điện" hidden /><input type="text" name="attributes[11][value]" placeholder="Hiệu suất sử dụng điện" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute12">Loại Inverter:</label><input type="text" name="attributes[12][name]" value="Loại Inverter" hidden /><input type="text" name="attributes[12][value]" placeholder="Loại Inverter" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute13">Loại máy:</label><input type="text" name="attributes[13][name]" value="Loại máy" hidden /><input type="text" name="attributes[13][value]" placeholder="Loại máy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute14">Chương trình giặt:</label><input type="text" name="attributes[14][name]" value="Chương trình giặt" hidden /><input type="text" name="attributes[14][value]" placeholder="Chương trình giặt" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute15">Công nghệ:</label><input type="text" name="attributes[15][name]" value="Công nghệ" hidden /><input type="text" name="attributes[15][value]" placeholder="Công nghệ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute16">Tính năng:</label><input type="text" name="attributes[16][name]" value="Tính năng" hidden /><input type="text" name="attributes[16][value]" placeholder="Tính năng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute17">Kích thước, khối lượng:</label><input type="text" name="attributes[17][name]" value="Kích thước, khối lượng" hidden /><input type="text" name="attributes[17][value]" placeholder="Kích thước, khối lượng" /></div>';
    }
    else if (categoryId == '6') { // tủ đông
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute13">Loại tủ:</label><input type="text" name="attributes[13][name]" value="Loại tủ" hidden /><input type="text" name="attributes[13][value]" placeholder="Loại tủ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute14">Dàn lạnh:</label><input type="text" name="attributes[14][name]" value="Dàn lạnh" hidden /><input type="text" name="attributes[14][value]" placeholder="Dàn lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Kích thước (mm):</label><input type="text" name="attributes[0][name]" value="Kích thước (mm)" hidden /><input type="text" name="attributes[0][value]" placeholder="Kích thước (mm)" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Dung tích:</label><input type="text" name="attributes[1][name]" value="Dung tích" hidden /><input type="text" name="attributes[1][value]" placeholder="Dung tích" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Chế độ:</label><input type="text" name="attributes[2][name]" value="Chế độ" hidden /><input type="text" name="attributes[2][value]" placeholder="Chế độ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Công nghệ Inverter:</label><input type="text" name="attributes[3][name]" value="Công nghệ Inverter" hidden /><input type="text" name="attributes[3][value]" placeholder="Công nghệ Inverter" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Chất liệu dàn lạnh:</label><input type="text" name="attributes[4][name]" value="Chất liệu dàn lạnh" hidden /><input type="text" name="attributes[4][value]" placeholder="Chất liệu dàn lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Kính cường lực:</label><input type="text" name="attributes[5][name]" value="Kính cường lực" hidden /><input type="text" name="attributes[5][value]" placeholder="Kính cường lực" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Số ngăn:</label><input type="text" name="attributes[6][name]" value="Số ngăn" hidden /><input type="text" name="attributes[6][value]" placeholder="Số ngăn" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Số cánh:</label><input type="text" name="attributes[7][name]" value="Số cánh" hidden /><input type="text" name="attributes[7][value]" placeholder="Số cánh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Xuất xứ:</label><input type="text" name="attributes[8][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[8][value]" placeholder="Xuất xứ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Bảo hành:</label><input type="text" name="attributes[9][name]" value="Bảo hành" hidden /><input type="text" name="attributes[9][value]" placeholder="Bảo hành" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Trọng lượng tủ:</label><input type="text" name="attributes[10][name]" value="Trọng lượng tủ" hidden /><input type="text" name="attributes[10][value]" placeholder="Trọng lượng tủ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute11">Công suất điện:</label><input type="text" name="attributes[11][name]" value="Công suất điện" hidden /><input type="text" name="attributes[11][value]" placeholder="Công suất điện" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute12">Kiểu tủ:</label><input type="text" name="attributes[12][name]" value="Kiểu tủ" hidden /><input type="text" name="attributes[12][value]" placeholder="Kiểu tủ" /></div>';
    }
    else if (categoryId == '7') {// tủ mát
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute15">Loại tủ:</label><input type="text" name="attributes[15][name]" value="Loại tủ" hidden /><input type="text" name="attributes[15][value]" placeholder="Loại tủ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Dung tích:</label><input type="text" name="attributes[0][name]" value="Dung tích" hidden /><input type="text" name="attributes[0][value]" placeholder="Dung tích" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Dàn lạnh:</label><input type="text" name="attributes[1][name]" value="Dàn lạnh" hidden /><input type="text" name="attributes[1][value]" placeholder="Dàn lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Công suất tiêu thụ theo TCVN:</label><input type="text" name="attributes[2][name]" value="Công suất tiêu thụ theo TCVN" hidden /><input type="text" name="attributes[2][value]" placeholder="Công suất tiêu thụ theo TCVN" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Công nghệ Inverter:</label><input type="text" name="attributes[3][name]" value="Công nghệ Inverter" hidden /><input type="text" name="attributes[3][value]" placeholder="Công nghệ Inverter" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Chất liệu dàn lạnh:</label><input type="text" name="attributes[4][name]" value="Chất liệu dàn lạnh" hidden /><input type="text" name="attributes[4][value]" placeholder="Chất liệu dàn lạnh" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Chất liệu kính:</label><input type="text" name="attributes[5][name]" value="Chất liệu kính" hidden /><input type="text" name="attributes[5][value]" placeholder="Chất liệu kính" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Chất liệu lòng tủ:</label><input type="text" name="attributes[6][name]" value="Chất liệu lòng tủ" hidden /><input type="text" name="attributes[6][value]" placeholder="Chất liệu lòng tủ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Chất liệu bên ngoài:</label><input type="text" name="attributes[7][name]" value="Chất liệu bên ngoài" hidden /><input type="text" name="attributes[7][value]" placeholder="Chất liệu bên ngoài" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Xuất xứ:</label><input type="text" name="attributes[8][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[8][value]" placeholder="Xuất xứ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Bảo hành:</label><input type="text" name="attributes[9][name]" value="Bảo hành" hidden /><input type="text" name="attributes[9][value]" placeholder="Bảo hành" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Nhiệt độ ngăn mát (độ C):</label><input type="text" name="attributes[10][name]" value="Nhiệt độ ngăn mát (độ C)" hidden /><input type="text" name="attributes[10][value]" placeholder="Nhiệt độ ngăn mát (độ C)" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute11">Công suất điện:</label><input type="text" name="attributes[11][name]" value="Công suất điện" hidden /><input type="text" name="attributes[11][value]" placeholder="Công suất điện" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute12">Kích thước, khối lượng:</label><input type="text" name="attributes[12][name]" value="Kích thước, khối lượng" hidden /><input type="text" name="attributes[12][value]" placeholder="Kích thước, khối lượng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute13">Số ngăn:</label><input type="text" name="attributes[13][name]" value="Số ngăn" hidden /><input type="text" name="attributes[13][value]" placeholder="Số ngăn" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute14">Số cánh:</label><input type="text" name="attributes[14][name]" value="Số cánh" hidden /><input type="text" name="attributes[14][value]" placeholder="Số cánh" /></div>';
    }
    else if (categoryId == '4') {//máy lọc nước
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Chức năng:</label><input type="text" name="attributes[0][name]" value="Chức năng" hidden /><input type="text" name="attributes[0][value]" placeholder="Chức năng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Điện áp đầu vào:</label><input type="text" name="attributes[1][name]" value="Điện áp đầu vào" hidden /><input type="text" name="attributes[1][value]" placeholder="Điện áp đầu vào" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Công suất tối đa:</label><input type="text" name="attributes[2][name]" value="Công suất tối đa" hidden /><input type="text" name="attributes[2][value]" placeholder="Công suất tối đa" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Công suất làm nóng:</label><input type="text" name="attributes[3][name]" value="Công suất làm nóng" hidden /><input type="text" name="attributes[3][value]" placeholder="Công suất làm nóng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Dung tích bình chứa nước thường:</label><input type="text" name="attributes[4][name]" value="Dung tích bình chứa nước thường" hidden /><input type="text" name="attributes[4][value]" placeholder="Dung tích bình chứa nước thường" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Dung tích bình chứa nước nóng:</label><input type="text" name="attributes[5][name]" value="Dung tích bình chứa nước nóng" hidden /><input type="text" name="attributes[5][value]" placeholder="Dung tích bình chứa nước nóng" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Công nghệ lọc:</label><input type="text" name="attributes[6][name]" value="Công nghệ lọc" hidden /><input type="text" name="attributes[6][value]" placeholder="Công nghệ lọc" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Nhiệt độ nước cấp:</label><input type="text" name="attributes[7][name]" value="Nhiệt độ nước cấp" hidden /><input type="text" name="attributes[7][value]" placeholder="Nhiệt độ nước cấp" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Chất lượng nước cấp:</label><input type="text" name="attributes[8][name]" value="Chất lượng nước cấp" hidden /><input type="text" name="attributes[8][value]" placeholder="Chất lượng nước cấp" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Công suất lọc:</label><input type="text" name="attributes[9][name]" value="Công suất lọc" hidden /><input type="text" name="attributes[9][value]" placeholder="Công suất lọc" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Phương pháp làm sạch:</label><input type="text" name="attributes[10][name]" value="Phương pháp làm sạch" hidden /><input type="text" name="attributes[10][value]" placeholder="Phương pháp làm sạch" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute11">Trọng lượng (Kg):</label><input type="text" name="attributes[11][name]" value="Trọng lượng (Kg)" hidden /><input type="text" name="attributes[11][value]" placeholder="Trọng lượng (Kg)" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute12">Kích thước (Rộng x Sâu x Cao) (mm):</label><input type="text" name="attributes[12][name]" value="Kích thước (Rộng x Sâu x Cao) (mm)" hidden /><input type="text" name="attributes[12][value]" placeholder="Kích thước (Rộng x Sâu x Cao) (mm)" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute13">Vị trí lắp đặt:</label><input type="text" name="attributes[13][name]" value="Vị trí lắp đặt" hidden /><input type="text" name="attributes[13][value]" placeholder="Vị trí lắp đặt" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute14">Bảo hành:</label><input type="text" name="attributes[14][name]" value="Bảo hành" hidden /><input type="text" name="attributes[14][value]" placeholder="Bảo hành" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute15">Xuất xứ:</label><input type="text" name="attributes[15][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[15][value]" placeholder="Xuất xứ" /></div>';
    }
    else if (categoryId == '8') {//máy sấy
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Loại máy:</label><input type="text" name="attributes[0][name]" value="Loại máy" hidden /><input type="text" name="attributes[0][value]" placeholder="Loại máy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Khối lượng sấy:</label><input type="text" name="attributes[1][name]" value="Khối lượng sấy" hidden /><input type="text" name="attributes[1][value]" placeholder="Khối lượng sấy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Dung tích:</label><input type="text" name="attributes[2][name]" value="Dung tích" hidden /><input type="text" name="attributes[2][value]" placeholder="Dung tích" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Inverter:</label><input type="text" name="attributes[3][name]" value="Inverter" hidden /><input type="text" name="attributes[3][value]" placeholder="Inverter" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Động cơ:</label><input type="text" name="attributes[4][name]" value="Động cơ" hidden /><input type="text" name="attributes[4][value]" placeholder="Động cơ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Nhiệt độ sấy tối đa:</label><input type="text" name="attributes[5][name]" value="Nhiệt độ sấy tối đa" hidden /><input type="text" name="attributes[5][value]" placeholder="Nhiệt độ sấy tối đa" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Công suất tiêu thụ:</label><input type="text" name="attributes[6][name]" value="Công suất tiêu thụ" hidden /><input type="text" name="attributes[6][value]" placeholder="Công suất tiêu thụ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Tốc độ quay vắt tối đa:</label><input type="text" name="attributes[7][name]" value="Tốc độ quay vắt tối đa" hidden /><input type="text" name="attributes[7][value]" placeholder="Tốc độ quay vắt tối đa" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Tiện ích:</label><input type="text" name="attributes[8][name]" value="Tiện ích" hidden /><input type="text" name="attributes[8][value]" placeholder="Tiện ích" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Bảng điều khiển:</label><input type="text" name="attributes[9][name]" value="Bảng điều khiển" hidden /><input type="text" name="attributes[9][value]" placeholder="Bảng điều khiển" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Chất liệu lồng sấy:</label><input type="text" name="attributes[10][name]" value="Chất liệu lồng sấy" hidden /><input type="text" name="attributes[10][value]" placeholder="Chất liệu lồng sấy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute11">Chất liệu lồng sấy:</label><input type="text" name="attributes[11][name]" value="Chất liệu lồng sấy" hidden /><input type="text" name="attributes[11][value]" placeholder="Chất liệu lồng sấy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute12">Kích thước (Rộng x Sâu x Cao) (mm):</label><input type="text" name="attributes[12][name]" value="Kích thước (Rộng x Sâu x Cao) (mm)" hidden /><input type="text" name="attributes[12][value]" placeholder="Kích thước (Rộng x Sâu x Cao) (mm)" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute13">Công nghệ sấy:</label><input type="text" name="attributes[13][name]" value="Công nghệ sấy" hidden /><input type="text" name="attributes[13][value]" placeholder="Công nghệ sấy" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute14">Bảo hành:</label><input type="text" name="attributes[14][name]" value="Bảo hành" hidden /><input type="text" name="attributes[14][value]" placeholder="Bảo hành" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute15">Xuất xứ:</label><input type="text" name="attributes[15][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[15][value]" placeholder="Xuất xứ" /></div>';
    }
    else if (categoryId == '9') {//loa
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute0">Loại loa:</label><input type="text" name="attributes[0][name]" value="Loại loa" hidden /><input type="text" name="attributes[0][value]" placeholder="Loại loa" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute1">Hệ thống loa:</label><input type="text" name="attributes[1][name]" value="Hệ thống loa" hidden /><input type="text" name="attributes[1][value]" placeholder="Hệ thống loa" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute2">Tổng công suất:</label><input type="text" name="attributes[2][name]" value="Tổng công suất" hidden /><input type="text" name="attributes[2][value]" placeholder="Tổng công suất" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute3">Công suất loa:</label><input type="text" name="attributes[3][name]" value="Công suất loa" hidden /><input type="text" name="attributes[3][value]" placeholder="Công suất loa" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute4">Âm thanh đọc được:</label><input type="text" name="attributes[4][name]" value="Âm thanh đọc được" hidden /><input type="text" name="attributes[4][value]" placeholder="Âm thanh đọc được" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute5">Tiện ích:</label><input type="text" name="attributes[5][name]" value="Tiện ích" hidden /><input type="text" name="attributes[5][value]" placeholder="Tiện ích" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute6">Kết nối không dây:</label><input type="text" name="attributes[6][name]" value="Kết nối không dây" hidden /><input type="text" name="attributes[6][value]" placeholder="Kết nối không dây" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute7">Kết nối có dây:</label><input type="text" name="attributes[7][name]" value="Kết nối có dây" hidden /><input type="text" name="attributes[7][value]" placeholder="Kết nối có dây" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute8">Bảng điều khiển:</label><input type="text" name="attributes[8][name]" value="Bảng điều khiển" hidden /><input type="text" name="attributes[8][value]" placeholder="Bảng điều khiển" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute9">Xuất xứ:</label><input type="text" name="attributes[9][name]" value="Xuất xứ" hidden /><input type="text" name="attributes[9][value]" placeholder="Xuất xứ" /></div>';
        attributeContainer.innerHTML += '<div class="attribute-group"><label for="attribute10">Bảo hành:</label><input type="text" name="attributes[10][name]" value="Bảo hành" hidden /><input type="text" name="attributes[10][value]" placeholder="Bảo hành" /></div>';
    }});
</script>
<script>
    function calculateOriginalPrice() {
        // Lấy giá khuyến mãi và phần trăm giảm từ các ô nhập liệu
        const priceSale = parseFloat(document.getElementById('price_sale').value);
        const pricePercent = parseFloat(document.getElementById('price_percent').value);
    
        // Kiểm tra giá trị hợp lệ
        const priceSaleError = document.getElementById('price_sale-error');
        const pricePercentError = document.getElementById('price_percent-error');
    
        // Hiển thị lỗi nếu giá trị không hợp lệ
        if (isNaN(priceSale) || priceSale <= 0) {
            priceSaleError.style.display = 'block';
        } else {
            priceSaleError.style.display = 'none';
        }
    
        if (isNaN(pricePercent) || pricePercent < 0 || pricePercent > 100) {
            pricePercentError.style.display = 'block';
        } else {
            pricePercentError.style.display = 'none';
        }
    
        // Tính giá gốc nếu tất cả các giá trị hợp lệ
        if (!isNaN(priceSale) && priceSale > 0 && !isNaN(pricePercent) && pricePercent >= 0 && pricePercent <= 100) {
            // Giá gốc = Giá khuyến mãi / (1 - Phần trăm giảm / 100)
            const originalPrice = priceSale / (1 - (pricePercent / 100));
    
            // Gán giá trị vào các input
            document.getElementById('price').value = originalPrice.toFixed(2);
            document.getElementById('price_amount').value = (originalPrice - priceSale).toFixed(2); // Save the discount amount
            document.getElementById('price-error').style.display = 'none';
        } else {
            // Xóa các giá trị nếu nhập liệu không hợp lệ
            document.getElementById('price').value = '';
            document.getElementById('price_amount').value = ''; // Clear the hidden input if values are invalid
        }
    }
    
    // Thực hiện tính toán khi người dùng nhập dữ liệu
    document.getElementById('price_sale').addEventListener('input', calculateOriginalPrice);
    document.getElementById('price_percent').addEventListener('input', calculateOriginalPrice);
</script>

@endsection