@extends('welcome')
@section('admin_content')

<section style="padding:  0px 20px 0px 20px;">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Chỉnh sửa thông tin</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{route('all-new')}}">Tin Tức</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Sửa Tin Tức</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <form id="form-account" action="{{ route('update-new', ['id' => $edit_new->id]) }}" method="POST"
                enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            {{ $edit_new->name }}
                        </div>
                        <div class="prism-toggle">
                            <button type="submit" class="btn btn-secondary">Lưu thay đổi</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row modal-body gy-4">
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <div style="justify-content: center;">
                                    <div style="display: flex; grid-gap: 20px; justify-content: center;">
                                        <div id="image-container"
                                            style="position: relative; width: 80px; height: 80px;border: 3px solid rgb(125, 208, 228);border-radius: 50%;">
                                            <img id="profile-image" src="{{ asset($edit_new->image) }}" alt="Face ID"
                                                style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                            <input type="file" name="image" id="image-upload" value="" accept="image/*"
                                                style="display: none;">
                                        </div>
                                        <a href="#" id="upload-link"
                                            style="margin-top: 40px; color: rgb(148, 148, 214); font-size: 13px;">
                                            Chọn Hình
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="hang" class="form-label">Tên tin tức</label>
                                <input type="text" class="form-control" name="name" placeholder="Tên tin tức"
                                    value="{{ $edit_new->name }}" required>
                                <span class="error" style="">Tên tin tức là bắt buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="danh_muc_tin_tuc_id" class="form-label">Danh Mục</label>
                                <select class="form-control" name="danh_muc_tin_tuc_id" required>
                                    <option value="{{ $edit_new->danh_muc_tin_tuc_id }}">-{{ $edit_new->namett }}-
                                    </option>
                                    @foreach ($dmTin as $val)
                                    <option value="{{ $val->id }}">{{ $val->name }}</option>
                                    @endforeach
                                </select>
                                <span class="error" style="">Danh mục là bắt buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="description" class="form-label">Mô Tả</label>
                                <input type="text" class="form-control" name="description" placeholder="description"
                                    value="{{ $edit_new->description }}" required>
                                <span class="error" style="">Mô tả là bắt buộc</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="chuc_vu" class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" required>
                                    @if($edit_new->status)
                                    <option value="{{ $edit_new->status }}">--{{ $edit_new->status }}--</option>
                                    @endif
                                    <option value="Hoạt động">Hoạt động</option>
                                    <option value="Ngưng hoạt động">Ngưng hoạt động</option>
                                </select>
                                <span class="error" style="">Trạng thái là bắt buộc</span>
                            </div>
                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <label for="detail_descriptions" class="form-label">Mô Tả</label>
                                <textarea class="form-control" name="detail_descriptions" id="detail_descriptions"
                                    value="{{ $edit_new->detail_descriptions }}"
                                    rows="1">{{ $edit_new->detail_descriptions }}</textarea>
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
    CKEDITOR.replace('detail_descriptions');
</script>
@endsection