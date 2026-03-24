@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Chỉnh Sửa Permission</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Permission</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Permission</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header" style="justify-content: space-between;">
                <div class="card-title">
                    Thông Tin Permission
                </div>

                <button class="btn btn-sm btn-primary btn-wave waves-light">
                    <a href="{{route('all.permissions')}}" style="color: white">
                        <i class="bi bi-arrow-left"></i> Quay Về</a>
                </button>
            </div>
        </div>
    </div>
</div>

<form action="" method="POST">
    @csrf
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-body">
                <div class="row gy-4">
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <p class="mb-2 text-muted">ReName Permission</p>
                        <div class="" style="display: flex;">
                            <input type="text" name="name" value="{{ $permission->name }}" class=" form-control"
                                placeholder="Enter name" required>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection