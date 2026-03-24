@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Ecommerce</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboards</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ecommerce</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Page Header Close -->

    <!-- Start::row-1 -->
    <div class="row">
        <div class="col-xxl-6 col-xl-12">
            <div class="row">
                <div class="col-lg-4 col-sm-4 col-md-4 col-xl-4">
                    <div class="card custom-card">
                        <div class="card-body">
                            <div class="row">
                                <div
                                    class="col-xxl-3 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-4 d-flex align-items-center justify-content-center ecommerce-icon warning px-0">
                                    <span class="avatar avatar-md p-2 bg-secondary">
                                        <svg class="svg-white" xmlns="http://www.w3.org/2000/svg"
                                            enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24"
                                            width="24px" fill="#000000">
                                            <rect fill="none" height="24" width="24" />
                                            <g>
                                                <path
                                                    d="M4,13c1.1,0,2-0.9,2-2c0-1.1-0.9-2-2-2s-2,0.9-2,2C2,12.1,2.9,13,4,13z M5.13,14.1C4.76,14.04,4.39,14,4,14 c-0.99,0-1.93,0.21-2.78,0.58C0.48,14.9,0,15.62,0,16.43V18l4.5,0v-1.61C4.5,15.56,4.73,14.78,5.13,14.1z M20,13c1.1,0,2-0.9,2-2 c0-1.1-0.9-2-2-2s-2,0.9-2,2C18,12.1,18.9,13,20,13z M24,16.43c0-0.81-0.48-1.53-1.22-1.85C21.93,14.21,20.99,14,20,14 c-0.39,0-0.76,0.04-1.13,0.1c0.4,0.68,0.63,1.46,0.63,2.29V18l4.5,0V16.43z M16.24,13.65c-1.17-0.52-2.61-0.9-4.24-0.9 c-1.63,0-3.07,0.39-4.24,0.9C6.68,14.13,6,15.21,6,16.39V18h12v-1.61C18,15.21,17.32,14.13,16.24,13.65z M8.07,16 c0.09-0.23,0.13-0.39,0.91-0.69c0.97-0.38,1.99-0.56,3.02-0.56s2.05,0.18,3.02,0.56c0.77,0.3,0.81,0.46,0.91,0.69H8.07z M12,8 c0.55,0,1,0.45,1,1s-0.45,1-1,1s-1-0.45-1-1S11.45,8,12,8 M12,6c-1.66,0-3,1.34-3,3c0,1.66,1.34,3,3,3s3-1.34,3-3 C15,7.34,13.66,6,12,6L12,6z" />
                                            </g>
                                        </svg>
                                    </span>
                                </div>
                                <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                    <div class="mb-2">Tổng Nhân Viên</div>
                                    <div class="text-muted mb-1 fs-12">
                                        <span class="text-dark fw-semibold fs-20 lh-1 vertical-bottom">
                                        </span>
                                    </div>
                                    {{-- <div>
                                        <span class="fs-12 mb-0">Increased by <span
                                                class="badge bg-success-transparent text-success mx-1">+2.5%</span> this
                                            month</span>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-sm-4 col-md-4 col-xl-4">
                    <a href="">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-xxl-3 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-4 d-flex align-items-center justify-content-center ecommerce-icon secondary  px-0">
                                        <span class="avatar bg-secondary">
                                            <i class="ri-user-unfollow-line fs-18"></i>
                                        </span>
                                    </div>
                                    <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                        <div class="mb-2">Tổng Nhân Viên Nghỉ Việc</div>
                                        <div class="text-muted mb-1 fs-12">
                                            <span class="text-dark fw-semibold fs-20 lh-1 vertical-bottom">
                                            </span>
                                        </div>
                                        {{-- <div>
                                            <span class="fs-12 mb-0">Increase by <span
                                                    class="badge bg-success-transparent text-success mx-1">+12.0%</span>
                                                this month</span>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-sm-4 col-md-4 col-xl-4">
                    <a href="">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-xxl-3 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-4 d-flex align-items-center justify-content-center ecommerce-icon success px-0">
                                        <span class="avatar bg-primary">
                                            <i class="ri-team-line fs-18"></i>
                                        </span>
                                    </div>
                                    <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                        <div class="mb-2">Tổng Nhân Viên Đang Làm Việc</div>
                                        <div class="text-muted mb-1 fs-12">
                                            <span class="text-dark fw-semibold fs-20 lh-1 vertical-bottom">
                                            </span>
                                        </div>
                                        {{-- <div>
                                            <span class="fs-12 mb-0">Decreased by <span
                                                    class="badge bg-danger-transparent text-danger mx-1">-7.6%</span>
                                                this
                                                month</span>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-sm-4 col-md-4 col-xl-4">
                    <a href="">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-xxl-3 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-4 d-flex align-items-center justify-content-center ecommerce-icon px-0">
                                        <span class="avatar avatar-md p-2 bg-success">
                                            <svg class="svg-white" xmlns="http://www.w3.org/2000/svg"
                                                enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24"
                                                width="24px" fill="#000000">
                                                <g>
                                                    <rect fill="none" height="24" width="24"></rect>
                                                </g>
                                                <g>
                                                    <g>
                                                        <path
                                                            d="M9,14c1.65,0,3-1.35,3-3s-1.35-3-3-3s-3,1.35-3,3S7.35,14,9,14z M9,10c0.54,0,1,0.46,1,1s-0.46,1-1,1s-1-0.46-1-1 S8.46,10,9,10z">
                                                        </path>
                                                        <path
                                                            d="M22,3H2C0.9,3,0,3.9,0,5v14c0,1.1,0.9,2,2,2h20c1.1,0,1.99-0.9,1.99-2L24,5C24,3.9,23.1,3,22,3z M4.54,19 c1.1-1.22,2.69-2,4.46-2s3.36,0.78,4.46,2H4.54z M22,19h-6.08c-1.38-2.39-3.96-4-6.92-4s-5.54,1.61-6.92,4H2V5h20V19z">
                                                        </path>
                                                        <polygon
                                                            points="15.78,11.15 17.25,10.3 17.25,12 18.75,12 18.75,10.3 20.22,11.15 20.97,9.85 19.5,9 20.97,8.15 20.22,6.85 18.75,7.7 18.75,6 17.25,6 17.25,7.7 15.78,6.85 15.03,8.15 16.5,9 15.03,9.85">
                                                        </polygon>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                        <div class="mb-2">Tổng Số Lần Xe Ra Vào</div>
                                        <div class="text-muted mb-1 fs-12">
                                            <span class="text-dark fw-semibold fs-20 lh-1 vertical-bottom">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-sm-4 col-md-4 col-xl-4">
                    <a href="">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-xxl-3 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-4 d-flex align-items-center justify-content-center ecommerce-icon px-0">
                                        <span class="avatar avatar-md p-2 bg-success">
                                            <svg class="svg-white" xmlns="http://www.w3.org/2000/svg"
                                                enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24"
                                                width="24px" fill="#000000">
                                                <g>
                                                    <rect fill="none" height="24" width="24"></rect>
                                                </g>
                                                <g>
                                                    <g>
                                                        <path
                                                            d="M9,14c1.65,0,3-1.35,3-3s-1.35-3-3-3s-3,1.35-3,3S7.35,14,9,14z M9,10c0.54,0,1,0.46,1,1s-0.46,1-1,1s-1-0.46-1-1 S8.46,10,9,10z">
                                                        </path>
                                                        <path
                                                            d="M22,3H2C0.9,3,0,3.9,0,5v14c0,1.1,0.9,2,2,2h20c1.1,0,1.99-0.9,1.99-2L24,5C24,3.9,23.1,3,22,3z M4.54,19 c1.1-1.22,2.69-2,4.46-2s3.36,0.78,4.46,2H4.54z M22,19h-6.08c-1.38-2.39-3.96-4-6.92-4s-5.54,1.61-6.92,4H2V5h20V19z">
                                                        </path>
                                                        <polygon
                                                            points="15.78,11.15 17.25,10.3 17.25,12 18.75,12 18.75,10.3 20.22,11.15 20.97,9.85 19.5,9 20.97,8.15 20.22,6.85 18.75,7.7 18.75,6 17.25,6 17.25,7.7 15.78,6.85 15.03,8.15 16.5,9 15.03,9.85">
                                                        </polygon>
                                                    </g>
                                                </g>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                        <div class="mb-2">Tổng Số Lần Nhân Viên Ra Vào</div>
                                        <div class="text-muted mb-1 fs-12">
                                            <span class="text-dark fw-semibold fs-20 lh-1 vertical-bottom">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-sm-4 col-md-4 col-xl-4">
                    <a href="">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-xxl-3 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-4 d-flex align-items-center justify-content-center ecommerce-icon px-0">
                                        <span class="p-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="svg-white primary"
                                                enable-background="new 0 0 24 24" height="24px" viewBox="0 0 24 24"
                                                width="24px" fill="#000000">
                                                <g>
                                                    <rect fill="none" height="24" width="24" />
                                                    <path
                                                        d="M18,6h-2c0-2.21-1.79-4-4-4S8,3.79,8,6H6C4.9,6,4,6.9,4,8v12c0,1.1,0.9,2,2,2h12c1.1,0,2-0.9,2-2V8C20,6.9,19.1,6,18,6z M12,4c1.1,0,2,0.9,2,2h-4C10,4.9,10.9,4,12,4z M18,20H6V8h2v2c0,0.55,0.45,1,1,1s1-0.45,1-1V8h4v2c0,0.55,0.45,1,1,1s1-0.45,1-1V8 h2V20z" />
                                                </g>
                                            </svg>
                                        </span>
                                    </div>
                                    <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                        <div class="mb-2">Tổng Chức Vụ</div>
                                        <div class="text-muted mb-1 fs-12">
                                            <span class="text-dark fw-semibold fs-20 lh-1 vertical-bottom">
                                            </span>
                                        </div>
                                        {{-- <div>
                                            <span class="fs-12 mb-0">Increase by <span
                                                    class="badge bg-success-transparent text-success mx-1">+4.2%</span>
                                                this
                                                month</span>
                                        </div> --}}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-sm-4 col-md-4 col-xl-4">
                    <a href="">
                        <div class="card custom-card">
                            <div class="card-body">
                                <div class="row">
                                    <div
                                        class="col-xxl-3 col-xl-2 col-lg-3 col-md-3 col-sm-4 col-4 d-flex align-items-center justify-content-center ecommerce-icon px-0">
                                        <span class="avatar avatar-md bg-secondary p-2">
                                            <i class="ti ti-briefcase fs-20 op-7"></i>
                                        </span>
                                    </div>
                                    <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                        <div class="mb-2">Tổng Phòng Ban</div>
                                        <div class="text-muted mb-1 fs-12">
                                            <span class="text-dark fw-semibold fs-20 lh-1 vertical-bottom">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!--End::row-1 -->
</div>
@endsection