@extends('welcome')
@section('admin_content')
<section style="padding:  0px 20px 0px 20px;">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Chỉnh sửa thông tin</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{route('all-product')}}">Danh Sách Sản Phẩm</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Sử Thông Tin Sản Phẩm</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <form id="form-account" action="{{ route('update-product', ['id' => $edit_product->id]) }}" method="POST"
                enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            {{ $edit_product->name }}
                        </div>
                        <div class="prism-toggle">
                            <button type="submit" class="btn btn-secondary">Lưu thay đổi</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row modal-body gy-4">
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div class="d-flex justify-content-center align-items-center flex-column">
                                    <div id="image-container"
                                        class="position-relative border border-info overflow-hidden"
                                        style="width: 150px; height: 100px;">
                                        <img id="profile-image" src="{{ asset('public/'.$edit_product->image_main) }}"
                                            alt="image_main" style="width: 100%; height: 100%; object-fit: cover;">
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
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="san_pham" class="form-label">Tên Sản Phẩm</label>
                                <input type="text" class="form-control" name="name" placeholder="Tên Sản Phẩm"
                                    value="{{ $edit_product->name }}" required>
                                <span class="error" style="">Tên Sản Phẩm là bắt buộc</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="san_pham" class="form-label">Model</label>
                                <input type="text" class="form-control" name="model" placeholder="model"
                                    value="{{ $edit_product->model }}" required>
                                <span class="error" style="">model</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="san_pham" class="form-label">Mô Tả Sản Phẩm</label>
                                <input type="text" class="form-control" name="desc" placeholder="Mô tả Sản Phẩm"
                                    value="{{ $edit_product->desc }}" required>
                                <span class="error" style="">Mô Tả Sản Phẩm là bắt buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="danhmuc" class="form-label">Danh Mục</label>
                                <select id="category_id" name="category_id" class="form-control" required>
                                    <option value="">-- Chọn danh mục --</option>
                                    @foreach($categories as $cate)
                                    <option value="{{ $cate->id }}" {{ old('category_id', $edit_product->category_id) ==
                                        $cate->id ? 'selected' : '' }}>
                                        {{ $cate->name }}
                                    </option>
                                    @endforeach
                                </select>
                                <span class="error" style="">Danh mục là bắt buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="hang" class="form-label">Hãng</label>
                                <select id="brand_id" name="brand_id" class="form-control" required
                                    data-current-brand="{{ old('brand_id', $edit_product->brand_id) }}">
                                    <option value="">-- Chọn hãng --</option>
                                    @foreach($brands as $b)
                                    <option value="{{ $b->id }}" {{ (string)old('brand_id', $edit_product->brand_id) ===
                                        (string)$b->id ? 'selected' : '' }}>
                                        {{ $b->name }} {{ $b->category ? '('.$b->category->name.')' : '' }}
                                    </option>
                                    @endforeach
                                </select>
                                <span class="error" style="">Hãng là bắt buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="price_sale" class="form-label">Giá Khuyến Mãi</label>
                                <input type="number" class="form-control" id="price_sale" name="price_sale"
                                    placeholder="Giá Khuyến Mãi" value="{{ $edit_product->price_sale }}" required>
                                <span class="error" id="price_sale-error" style="display: none;">Giá KM Sản Phẩm là bắt
                                    buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="price_percent" class="form-label">Giá giảm (%)</label>
                                <input type="number" class="form-control" id="price_percent" name="price_percent"
                                    placeholder="Giá giảm (%)" value="{{ $edit_product->price_percent }}" required>
                                <span class="error" id="price_percent-error" style="display: none;">Giá giảm là bắt
                                    buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="price" class="form-label">Giá</label>
                                <input type="number" class="form-control" id="price" name="price" placeholder="Giá"
                                    value="{{ $edit_product->price }}" required readonly>
                                <span class="error" id="price-error" style="display: none;">Giá Sản Phẩm là bắt
                                    buộc</span>
                            </div>

                            <input type="hidden" id="price_amount" name="price_amount">

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="gioi_tinh" class="form-label">Trạng Thái</label>
                                <select class="form-control" name="status" required>
                                    @if($edit_product->status)
                                    <option value="{{ $edit_product->status }}">-{{$edit_product->status}}-</option>
                                    @endif
                                    <option value="Còn Hàng">Còn Hàng</option>
                                    <option value="Hết Hàng">Hết Hàng</option>
                                </select>
                                <span class="error" style="">Trạng Thái là bắt buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="price" class="form-label">Video</label>

                                <!-- Check if there's an existing video -->
                                @if($edit_product->video)
                                <div class="mb-9 d-flex">
                                    <label for="current_video" class="form-label">Video hiện tại</label>
                                    <video id="current_video" width="70%" controls>
                                        <source src="{{ asset($edit_product->video) }}" type="video/mp4">
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                                @endif

                                <!-- File input for new video -->
                                <input type="file" class="form-control" name="video" placeholder="Video">
                            </div>
                            <div class="col-xl-12">
                                <h5>Thuộc Tính Sản Phẩm</h5>
                                <div id="attribute-section">
                                    @foreach ($attributes as $attribute)
                                    <div class="row mb-3">
                                        <div class="col-md-4">
                                            <label for="attribute_name_{{ $loop->index }}">Tên Thuộc Tính</label>
                                            <input type="text" name="attributes[{{ $loop->index }}][name]"
                                                class="form-control" value="{{ $attribute->attribute_name }}" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="attribute_value_{{ $loop->index }}">Giá Trị Thuộc Tính</label>
                                            <input type="text" name="attributes[{{ $loop->index }}][value]"
                                                class="form-control" value="{{ $attribute->attribute_value }}" required>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-end">
                                            <button type="button" class="btn btn-danger remove-attribute">Xóa</button>
                                        </div>
                                    </div>
                                    @endforeach
                                    <!-- Option to add new attributes -->
                                    <div id="new-attributes"></div>
                                    <button type="button" class="btn btn-primary add-attribute">Thêm Thuộc Tính</button>
                                </div>
                                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                    <label for="description" class="form-label">Mô Tả</label>
                                    <textarea class="form-control" name="description" id="description"
                                        value="{{ $edit_product->description }}"
                                        rows="1">{{ $edit_product->description }}</textarea>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer border-top-0 d-none">
                        </div>
                    </div>
            </form>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function () {
  const cateEl  = document.getElementById('category_id');
  const brandEl = document.getElementById('brand_id');
  const endpoint = "{{ route('brands.byCategory') }}";
  const curBrand = brandEl.getAttribute('data-current-brand');

  function enableIfHasOptions() {
    const hasOpts = brandEl.options.length > 1; // có hơn placeholder
    brandEl.disabled = !hasOpts;
  }

  function renderBrands(list, selectedId = null) {
    brandEl.innerHTML = '<option value="">-- Chọn hãng --</option>';
    if (Array.isArray(list) && list.length) {
      list.forEach(b => {
        const opt = document.createElement('option');
        opt.value = b.id;
        opt.textContent = b.category_name ? `${b.name} (${b.category_name})` : b.name;
        if (selectedId && String(selectedId) === String(b.id)) opt.selected = true;
        brandEl.appendChild(opt);
      });
    }
    enableIfHasOptions();
  }

  // FIX: nếu server đã đổ sẵn hãng thì bật chọn ngay
  enableIfHasOptions();

  // Nếu chưa có hãng mà đã có category -> nạp qua API
  if (brandEl.options.length <= 1 && cateEl.value) {
    fetch(`${endpoint}?category_id=${encodeURIComponent(cateEl.value)}`,
      { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
    ).then(r => r.json()).then(data => renderBrands(data, curBrand))
     .catch(() => { brandEl.innerHTML = '<option value="">(Lỗi tải hãng)</option>'; brandEl.disabled = true; });
  }

  // Khi đổi danh mục: load hãng mới
  cateEl.addEventListener('change', function () {
    brandEl.disabled = true;
    brandEl.innerHTML = '<option value="">-- Chọn hãng --</option>';
    const cid = this.value;
    if (!cid) return;
    fetch(`${endpoint}?category_id=${encodeURIComponent(cid)}`,
      { headers: { 'X-Requested-With': 'XMLHttpRequest' } }
    ).then(r => r.json()).then(data => renderBrands(data, null))
     .catch(() => { brandEl.innerHTML = '<option value="">(Lỗi tải hãng)</option>'; brandEl.disabled = true; });
  });
});
</script>

<script>
    CKEDITOR.replace('description');
</script>
<script>
    // JavaScript to handle adding/removing attributes dynamically
    let attributeIndex = {{ count($attributes) }};
    document.querySelector('.add-attribute').addEventListener('click', function() {
        let newAttributeHtml = `
            <div class="row mb-3">
                <div class="col-md-4">
                    <label for="attribute_name_${attributeIndex}">Tên Thuộc Tính</label>
                    <input type="text" name="attributes[${attributeIndex}][name]" class="form-control" required>
                </div>
                <div class="col-md-4">
                    <label for="attribute_value_${attributeIndex}">Giá Trị Thuộc Tính</label>
                    <input type="text" name="attributes[${attributeIndex}][value]" class="form-control" required>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="button" class="btn btn-danger remove-attribute">Remove</button>
                </div>
            </div>`;
        document.querySelector('#new-attributes').insertAdjacentHTML('beforeend', newAttributeHtml);
        attributeIndex++;
    });

    document.querySelector('#new-attributes').addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-attribute')) {
            e.target.closest('.row').remove();
        }
    });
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