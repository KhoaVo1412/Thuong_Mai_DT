@extends('welcome')
@section('admin_content')
<div class="container-fluid">

    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Hồ Sơ</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Thông tin tài khoản</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Thông tin người dùng</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header Close -->

    <!-- Start::row-1 -->
    <div class="row">
        <div class="col-xxl-4 col-xl-12">
            <div class="card custom-card overflow-hidden">
                <div class="card-body p-0">
                    <div class="d-sm-flex align-items-top p-4 border-bottom-0 main-profile-cover">
                        {{-- <div>
                            <span class="avatar avatar-xxl avatar-rounded online me-3">
                                <img src="../assets/images/faces/9.jpg" alt="">
                            </span>
                        </div> --}}
                        <div class="flex-fill main-profile-info">
                            <div class="d-flex align-items-center justify-content-between">
                                <h6 class="fw-semibold mb-1 text-fixed-white">{{ auth()->user()->name }}</h6>
                                <button class="btn btn-light btn-wave"><i
                                        class="ri-add-line me-1 align-middle d-inline-block"></i>Thay đổi thông
                                    tin</button>
                            </div>
                            <p class="mb-1 text-muted text-fixed-white op-7">
                                {{auth()->user()->email }}
                            </p>
                        </div>
                    </div>
                </div>
                <form action="{{route('updateApiKey')}}" method="POST">
                    @csrf
                    <div class="d-block align-items-center justify-content-between my-4 page-header-breadcrumb">

                        <div class="form-group">
                            <h1 class="page-title fw-semibold fs-18 mb-0" style="padding-bottom: 10px">Thay đổi Token
                                lịch sử xe</h1>
                            <input type="text" name="apiKey" class="form-control" placeholder="Enter API Key" required>
                            <span class="error">Token không được để trống!</span>
                        </div>
                        <button type="submit" class="btn btn-primary mt-3">Lưu</button>
                    </div>
                </form>
                <!-- End API Key Form -->
            </div>
        </div>
    </div>
    <!--End::row-1 -->

</div>
@endsection