@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Ql phòng</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);"></a></li>
                    <li class="breadcrumb-item active" aria-current="page">Ql phòng</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Start::row-1 -->
    <div class="row">
        <div class="col-xxl-12 col-xl-12">
            <div class="row">

                @foreach ($groupedData as $room => $data)
                <div class="col-lg-3 col-sm-6 col-md-4 col-xl-3">
                    <a href="{{ route('detail-room', ['so_phong' => $room]) }}" class="room-link">
                        <div class="card custom-card">
                            <div class="card-body" style="text-align: center">
                                <div class="col-xxl-9 col-xl-10 col-lg-9 col-md-9 col-sm-8 col-8 px-0">
                                    <div class="mb-2">Tổng Nhân Viên: {{ $data['total_count'] }}</div>
                                    <div class="text-muted mb-1 fs-12">
                                        Số Phòng: <span class="text-dark fw-semibold fs-15 lh-1 vertical-bottom">
                                            {{ $room }}
                                        </span>
                                    </div>
                                    <div class="image-grid">
                                        @foreach ($data['images'] as $image)
                                        <div class="image-item">
                                            <img src="{{ $image }}" alt="Employee Image">
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                @endforeach

                <!-- Hiển thị liên kết phân trang -->
                <div class="pagination-wrapper">
                    {{ $groupedData->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection