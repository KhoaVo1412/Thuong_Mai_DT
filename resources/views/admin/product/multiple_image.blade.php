@extends('welcome')
@section('admin_content')
<!-- Page Header -->
<div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
    <h1 class="page-title fw-semibold fs-18 mb-0">Thêm Ảnh Mô Tả Chi Tiết</h1>
    <div class="ms-md-1 ms-0">
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="javascript:void(0);">Ảnh</a></li>
                <li class="breadcrumb-item active" aria-current="page">Thêm Ảnh</li>
            </ol>
        </nav>
    </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="row">
    <form action="{{ route('store.multiple', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header" style="justify-content: space-between;">
                    <div class="card-title">
                        Thông Tin Sản Phẩm: {{$product->name}}
                    </div>

                    <button class="btn btn-sm btn-primary btn-wave waves-light">
                        <a href="{{route('all-product')}}" style="color: white">
                            <i class="bi bi-arrow-left"></i> Quay Về</a>
                    </button>
                </div>
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                            <label for="name" class="form-label">Ảnh mô tả chi tiết (max 20 images)</label>
                            <div class="d-flex">
                                <input class="form-control" type="file" name="images[]" multiple>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
    <div class="col-md-12 mt-4" style="display: flex; flex-wrap: wrap;">
        @foreach ($multiple_img as $item)
        <div class="image-container" style="text-align: center; margin: 10px;">
            <img src="{{ asset('public/'.$item->image) }}" class="border p-2" style="width: 220px; height:130px;" alt="Error">
            <a href="{{route('delete.multiple', $item->id)}}" class="btn btn-outline-danger btn-wave"
                style="display: block; margin-top: 5px;">X
            </a>
        </div>
        @endforeach
    </div>
</div>
@endsection