@extends('welcome')
@section('admin_content')

<section style="padding:  0px 20px 0px 20px;">
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Chỉnh sửa thông tin</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Task</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Task List View</li>
                </ol>
            </nav>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-12">
            <form id="form-account" action="{{ route('update-category', ['id' => $edit_category->id]) }}" method="POST"
                enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            {{ $edit_category->name }}
                        </div>
                        <div class="prism-toggle">
                            <button type="submit" class="btn btn-secondary">Lưu thay đổi</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row modal-body gy-4">
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="ma_nhan_vien" class="form-label">Tên danh mục</label>
                                <input type="text" class="form-control" name="name" placeholder="Danh mục"
                                    value="{{ $edit_category->name }}" required>
                                <span class="error" style="">Tên danh mục là bắt buộc</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="Mô tả" class="form-label">Mô tả</label>
                                <input type="text" class="form-control" name="description" placeholder="description"
                                    value="{{ $edit_category->description }}" required>
                                <span class="error" style="">description là bắt buộc</span>
                            </div>
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="chuc_vu" class="form-label">Trạng thái</label>
                                <select class="form-control" name="status" required>
                                    @if($edit_category->status)
                                    <option value="{{ $edit_category->status }}">--{{ $edit_category->status }}--
                                    </option>
                                    @endif
                                    <option value="Hoạt động">Hoạt động</option>
                                    <option value="Ngưng hoạt động">Ngưng hoạt động</option>
                                </select>
                                <span class="error" style="">Trạng thái là bắt buộc</span>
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
@endsection