@extends('welcome')

@section('admin_content')

<script src="https://cdn.ckeditor.com/4.25.0/standard/ckeditor.js"></script>

<section style="padding:  0px 20px 0px 20px;">

    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">

        <h1 class="page-title fw-semibold fs-18 mb-0">Thêm Tin Tức</h1>

        <div class="ms-md-1 ms-0">

            <nav>

                <ol class="breadcrumb mb-0">

                    <li class="breadcrumb-item"><a href="{{route('all-new')}}">Danh Sách Tin Tức</a></li>

                    <li class="breadcrumb-item active" aria-current="page">Thêm Tin Tức</li>

                </ol>

            </nav>

        </div>

    </div>

    <div class="row">
        <div class="col-xl-12">
            <form id="form-account" action="{{ route('save-new') }}" method="POST" enctype="multipart/form-data">
                {{ csrf_field() }}
                <div class="card custom-card">
                    <div class="card-header justify-content-between">
                        <div class="card-title">
                            Thêm Tin Tức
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

                                        <img id="profile-image" src="" alt="image"
                                            style="width: 100%; height: 100%; object-fit: cover;">

                                        <input name="image" type="file" id="image-upload" accept="image/*"
                                            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer;">

                                    </div>

                                    <a href="#" id="upload-link" class="text-muted mt-3"
                                        style="font-size: 13px; text-decoration: underline;">

                                        Chọn ảnh

                                    </a>

                                    <span class="error text-danger mt-2 d-none">Ảnh Tin Tức là bắt buộc</span>

                                </div>

                            </div>
                            {{-- Danh Muc --}}
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="danh_muc_tin_tuc_id" class="form-label">Danh Mục Tin</label>
                                <select class="form-control" name="danh_muc_tin_tuc_id" required>
                                    <option value="">Chọn Danh Mục</option>
                                    @foreach ($dmTin as $val)
                                    <option value="{{ $val->id }}" {{ old('danh_muc_tin_tuc_id')==$val->id ? 'selected'
                                        : ''
                                        }}>{{ $val->name }}</option>
                                    @endforeach
                                </select>
                                <span class="error" style="">Danh Mục là bắt buộc</span>
                            </div>
                            {{-- Tên SP --}}
                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="" class="form-label">Tên Tin Tức</label>
                                <input type="text" class="form-control" name="name" value="{{ old('name') }}"
                                    placeholder="Tên Tin Tức" required>
                                <span class="error" style="">Tên Tin Tức là bắt buộc</span>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                                <label for="description" class="form-label">Mô Tả</label>
                                <input type="text" class="form-control" name="description"
                                    value="{{ old('description') }}" placeholder="Mô Tả" required>
                                <span class="error" style="">Tên Mô Tả là bắt buộc</span>
                            </div>

                            <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                                <label for="detail_descriptions" class="form-label">Mô Tả Chi Tiết</label>
                                <textarea class="form-control" name="detail_descriptions" id="detail_descriptions"
                                    rows="10">{{ old('detail_descriptions') }}</textarea>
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