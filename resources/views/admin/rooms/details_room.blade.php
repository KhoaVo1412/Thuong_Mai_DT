@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Danh sách nhân viên trong phòng</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Nhân viên</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <button class="btn btn-sm btn-primary btn-wave waves-light">
                            <a href="{{URL('/qlphong')}}" style="color: white">
                                <i class="bi bi-arrow-left"></i> Quay Về</a>
                        </button>
                    </li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div>
        <form id="account-form" action="" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="modal fade" id="create-task" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="width: 1000px;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title">Thêm nhân sự</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4">
                            <div style="justify-content: center;">
                                <div style="display: flex; grid-gap: 20px; justify-content: center;">
                                    <div id="image-container"
                                        style="position: relative; width: 80px; height: 80px;border: 3px solid rgb(125, 208, 228);border-radius: 50%;">
                                        <img id="profile-image" src="default-image-path.jpg" alt="Face ID"
                                            style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                                        <input name="face_id" type="file" id="image-upload" accept="image/*"
                                            style="display: none;">
                                    </div>
                                    <a href="#" id="upload-link"
                                        style="margin-top: 30px; color: rgb(148, 148, 214); font-size: 13px;">
                                        Liên kết Face ID
                                    </a>
                                </div>
                            </div>
                            <div class="row gy-2">
                                <div class="col-xl-6">
                                    <label for="" class="form-label">Mã công nhân</label>
                                    <input type="text" class="form-control" name="macn" placeholder="Mã nhân viên"
                                        required>
                                    <span class="error" style="">Mã nhân viên là bắt buộc</span>
                                </div>
                                <div class="col-xl-6">
                                    <label for="so_phong" class="form-label">Số tổ</label>
                                    <input type="text" class="form-control" name="so_to" placeholder="Số tổ" required>
                                    <span class="error" style="">Số phòng là bắt buộc</span>
                                </div>
                                <div class="col-xl-6">
                                    <label for="so_phong" class="form-label">Số phòng</label>
                                    <input type="text" class="form-control" name="so_phong" placeholder="Số phòng"
                                        required>
                                    <span class="error" style="">Số phòng là bắt buộc</span>
                                </div>
                                <div class="col-xl-6">
                                    <label for="don_vi" class="form-label">Đơn vị</label>
                                    <select class="form-control" name="don_vi" required>
                                        <option value="">Chọn đơn vị</option>
                                        @foreach ($farm as $val)
                                        <option value="{{ $val->id }}">{{ $val->farm_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" style="">Đơn vị là bắt buộc</span>
                                </div>
                                <div class="col-xl-6">
                                    <label for="ho_ten" class="form-label">Họ và tên</label>
                                    <input type="text" class="form-control" name="ho_ten" placeholder="Họ và tên"
                                        required>
                                    <span class="error" style="">Họ và tên là bắt buộc</span>
                                </div>
                                <div class="col-xl-6">
                                    <label for="chuc_vu" class="form-label">Chức vụ</label>
                                    <select class="form-control" name="chuc_vu" required>
                                        <option value="">Chọn chức vụ</option>
                                        @foreach ($duty as $val)
                                        <option value="{{ $val->id }}">{{ $val->duty_name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" style="">Chức vụ là bắt buộc</span>
                                </div>

                                <div class="col-xl-6">
                                    <label for="gioi_tinh" class="form-label">Giới tính</label>
                                    <select class="form-control" name="gioi_tinh" required>
                                        <option value="">Chọn giới tính</option>
                                        <option value="1">Nam</option>
                                        <option value="0">Nữ</option>
                                    </select>
                                    <span class="error" style="">Giới tính là bắt buộc</span>
                                </div>
                                {{-- <div class="col-xl-6">
                                    <label for="ngay_sinh" class="form-label">Ngày sinh</label>
                                    <div class="form-group">
                                        <div class="input-group">
                                            <div class="input-group-text text-muted">
                                                <div class="ri-calendar-line"></div>
                                            </div>
                                            <input type="date" class="form-control" name="ngay_sinh" id="assignedDate"
                                                required>
                                        </div>
                                    </div>
                                </div>
                                <span class="error" style="">Ngày sinh là bắt buộc</span>
                            </div> --}}
                            <div class="col-xl-6">
                                <label for="input-date" class="form-label">Ngày sinh</label>
                                <input type="date" class="form-control" name="ngay_sinh" id="input-date" required>
                                <span class="error" style="">Ngày sinh là bắt buộc</span>
                            </div>
                            <div class="col-xl-6">
                                <label for="cmnd" class="form-label">CMND</label>
                                <input type="text" class="form-control" name="cmnd" placeholder="CMND" required>
                                <span class="error" style="">CMND là bắt buộc</span>
                            </div>
                            <div class="col-xl-6">
                                <label for="quan_he" class="form-label">Quan hệ</label>
                                <input type="text" class="form-control" name="quan_he" placeholder="Quan hệ">
                                {{-- <select class="form-control" name="quan_he" required>
                                    <option value="">Chọn tình trạng</option>
                                    <option value="Độc thân">Độc thân</option>
                                    <option value="Đã lập gia đình">Đã lập gia đình</option>
                                </select> --}}
                                <span class="error" style="">Quan hệ là bắt buộc</span>
                            </div>
                            <div class="col-xl-6">
                                <label for="thon" class="form-label">Thôn</label>
                                <input type="text" class="form-control" name="thon" placeholder="Thôn" required>
                                <span class="error" style="">Thôn là bắt buộc</span>
                            </div>
                            <div class="col-xl-6">
                                <label for="xa" class="form-label">Xã</label>
                                <input type="text" class="form-control" name="xa" placeholder="Xã" required>
                                <span class="error" style="">Xã là bắt buộc</span>
                            </div>
                            <div class="col-xl-6">
                                <label for="huyen" class="form-label">Huyện</label>
                                <input type="text" class="form-control" name="huyen" placeholder="Huyện" required>
                                <span class="error" style="">Huyện là bắt buộc</span>
                            </div>
                            <div class="col-xl-6">
                                <label for="tinh" class="form-label">Tỉnh</label>
                                <input type="text" class="form-control" name="tinh" placeholder="Tỉnh" required>
                                <span class="error" style="">Tỉnh là bắt buộc</span>
                            </div>
                            <div class="col-xl-12">
                                <label for="ghi_chu" class="form-label">Ghi chú</label>
                                <textarea class="form-control" name="ghi_chu" rows="1"></textarea>
                                <span class="error" style="">Ghi chú là bắt buộc</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="submt-btn">Thêm nhân sự</button>
                    </div>
                </div>
            </div>
        </form>
    </div>

</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header d-flex justify-content-between align-items-center" style="grid-gap: 3px; ">
                <a href="{{ route('add-human') }}" class="btn btn-sm btn-primary btn-wave waves-light">
                    <i class="ri-add-line fw-semibold align-middle me-1"></i> Thêm nhân sự
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <div id="hidden-columns_wrapper" class="dataTables_wrapper dt-bootstrap5">
                        <div class="row">
                            <div class="col-sm-12">
                                <table id="table-human" style="padding: 10px 0px 10px 0px;"
                                    class="table table-bordered text-nowrap w-100 dataTable"
                                    aria-describedby="hidden-columns_info" style="width: 1210px;">
                                    <thead>
                                        <tr>
                                            <th>
                                                <input class="form-check-input check-all" type="checkbox" id="all-tasks"
                                                    value="" aria-label="...">
                                            </th>
                                            <th scope="col">STT</th>
                                            <th scope="col">Face ID</th>
                                            <th scope="col">Mã NV</th>
                                            <th scope="col">Họ tên</th>
                                            <th scope="col">Chức vụ</th>
                                            <th scope="col">Ngày sinh</th>
                                            <th scope="col">Giới tính</th>
                                            <th scope="col">Đơn vị</th>
                                            <th scope="col">Số phòng</th>
                                            <th scope="col">Hanet</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>
                                                <input class="form-check-input check-all" type="checkbox" id="all-tasks"
                                                    value="" aria-label="...">
                                            </th>
                                            <th scope="col">STT</th>
                                            <th scope="col">Face ID</th>
                                            <th scope="col">Mã NV</th>
                                            <th scope="col">Họ tên</th>
                                            <th scope="col">Chức vụ</th>
                                            <th scope="col">Ngày sinh</th>
                                            <th scope="col">Giới tính</th>
                                            <th scope="col">Đơn vị</th>
                                            <th scope="col">Số phòng</th>
                                            <th scope="col">Hanet</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <script>
                                    $(document).ready(function() {
                                        var soPhong = '{{ $so_phong }}';
                                                var dataTable = $('#table-human').DataTable({
                                                    processing: true,
                                                    serverSide: true,
                                                    repornSive: true,
                                                    ajax: {
                                                        url: "{{ route('detail-room', ':so_phong') }}".replace(':so_phong', soPhong),

                                                    },
                                                    columns: [{
                                                            data: 'check',
                                                            name: 'check'
                                                        },
                                                        {
                                                            data: 'stt',
                                                            name: 'stt'
                                                        },
                                                        // {
                                                        //     data: 'infor',
                                                        //     name: 'infor'
                                                        // },
                                                        {
                                                            data: 'face_id',
                                                            name: 'face_id'
                                                        },
                                                        {
                                                            data: 'macn',
                                                            name: 'macn'
                                                        },
                                                        {
                                                            data: 'ho_ten',
                                                            name: 'ho_ten'
                                                        },
                                                         {
                                                            data: 'chuc_vu',
                                                            name: 'chuc_vu'
                                                        },
                                                        {
                                                            data: 'ngay_sinh',
                                                            name: 'ngay_sinh'
                                                        },
                                                        {
                                                            data: 'gioi_tinh',
                                                            name: 'gioi_tinh'
                                                        },
                                                        {
                                                            data: 'don_vi',
                                                            name: 'don_vi'
                                                        },
                                                        {
                                                            data: 'so_phong',
                                                            name: 'so_phong'
                                                        },
                                                        {
                                                            data: 'status',
                                                            name: 'status'
                                                        },
                                                        {
                                                            data: 'Action',
                                                            name: 'Action'
                                                        },
                                                    ]
                                                });
                                                $('#form-sub-human').on('submit', function(e) {
                                                    e.preventDefault();
                                                    dataTable.ajax.reload(); // Tải lại dữ liệu DataTables sau khi thay đổi lọc
                                                });
                                            });
                                </script>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<script>
    function confirmDelete(){
        console.log("Deleting...");
        $('.modal-header, .modal-footer, .modal-body').addClass('hide');
        $('.confirm-delete').removeClass('hide');
        //$('#myModal').modal('hide');
        }

        function openModal(){
        $('.confirm-delete').addClass('hide');
        $('#myModal .modal-header, .modal-footer, .modal-body').removeClass('hide');
        $('#myModal').modal('show');
        }
</script>
@endsection