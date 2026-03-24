@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Danh sách hãng</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Hãng</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Danh sách Hãng</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div>
        <!-- Start:add task modal -->
        <form id="brand-form" action="{{ route('save-brand') }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="modal fade" id="create-task1" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title">Thêm hãng</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4">
                            <div class="row gy-2">
                                <div class="col-xl-12">
                                    <label for="ten hang" class="form-label">Tên hãng</label>
                                    <input type="text" class="form-control" name="name" placeholder="Tên hãng" required>
                                    <span class="error" style="">Tên hãng là bắt buộc</span>
                                </div>
                                <div class="col-xl-12">
                                    <label for="Tên tiều đề" class="form-label">Tên tiều đề</label>
                                    <input type="text" class="form-control" name="title" placeholder="Tên tiều đề"
                                        required>
                                    <span class="error" style="">Tên tiều đề</span>
                                </div>
                                <div class="col-xl-12">
                                    <label for="ten hang" class="form-label">Danh Mục</label>
                                    <select class="form-control" name="category_id" required>
                                        <option value="">Chọn Danh Mục</option>
                                        @foreach ($category as $val)
                                        <option value="{{ $val->id }}">{{ $val->name }}</option>
                                        @endforeach
                                    </select>
                                    <span class="error" style="">Danh mục là bắt buộc</span>
                                </div>
                                <div class="col-xl-12">
                                    <label for="name">Hình</label>
                                    <input type="file" class="form-control" name="image">
                                    <span class="error">Hình ảnh là bắt buộc</span>
                                </div>
                                <div class="col-xl-12">
                                    <label for="description" class="form-label">Mô Tả</label>
                                    <input type="text" class="form-control" name="description" placeholder="description"
                                        required>
                                    <span class="error" style="">Mô Tả là bắt buộc</span>
                                </div>
                                <div class="col-xl-12">
                                    <label for="TT" class="form-label">Trạng thái</label>
                                    <select class="form-control" name="status" required>
                                        <option value="">Chọn trạng thái</option>
                                        <option value="Hoạt động">Hoạt động</option>
                                        <option value="Ngưng hoạt động">Ngưng hoạt động</option>
                                    </select>
                                    <span class="error" style="">Trạng thái là bắt buộc</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                            <button type="submit" class="btn btn-primary" id="submit-btn-brand">Thêm hãng</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header" style="justify-content: space-between;">
                    <div class="card-title">

                    </div>

                    <button class="btn btn-sm btn-primary btn-wave waves-light" data-bs-toggle="modal"
                        data-bs-target="#create-task1">
                        <i class="ri-add-line fw-semibold align-middle me-1"></i> Thêm hãng</button>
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
                                                    <input class="form-check-input check-all" type="checkbox"
                                                        id="all-tasks" value="" aria-label="...">
                                                </th>
                                                <th scope="col">STT</th>
                                                <th scope="col">Tên hãng</th>
                                                <th scope="col">Danh mục</th>
                                                <th scope="col">Hình</th>
                                                {{-- <th scope="col">Mô Tả</th> --}}
                                                <th scope="col">Trạng thái</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>
                                                    <input class="form-check-input check-all" type="checkbox"
                                                        id="all-tasks" value="" aria-label="...">
                                                </th>
                                                <th scope="col">STT</th>
                                                <th scope="col">Tên hãng</th>
                                                <th scope="col">Danh mục</th>
                                                <th scope="col">Hình</th>
                                                {{-- <th scope="col">Mô Tả</th> --}}
                                                <th scope="col">Trạng thái</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <script>
                                        $(document).ready(function() {
                                                var dataTable = $('#table-human').DataTable({
                                                    processing: true,
                                                    serverSide: true,
                                                    repornSive: true,
                                                    ajax: {
                                                        url: "{{ route('all-brand') }}",
                                                        type:'GET',
                                                    },
                                                    columns: [{
                                                            data: 'check',
                                                            name: 'check'
                                                        },
                                                        {
                                                            data: 'stt',
                                                            name: 'stt'
                                                        },

                                                        {
                                                            data: 'name',
                                                            name: 'name'
                                                        },
                                                        {
                                                            data: 'category_id',
                                                            name: 'category_id'
                                                        },
                                                        {
                                                            data: 'image',
                                                            name: 'image'
                                                        },
                                                        // {
                                                        //     data: 'description',
                                                        //     name: 'description'
                                                        // },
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
<script>
    document.getElementById('submit-btn-brand').addEventListener('click', function(event) {
            let isValid = true;
            const inputs = document.querySelectorAll('.modal-body input, .modal-body select');
            inputs.forEach(input => {
                const errorElement = input.nextElementSibling;
                if (!input.value) {
                    isValid = false;
                    input.classList.add('error-border');
                    if (errorElement) {
                        errorElement.style.display = 'block';
                    }
                } else {
                    input.classList.remove('error-border');
                    if (errorElement) {
                        errorElement.style.display = 'none';
                    }
                }
            });
            // If all fields are valid, submit the form
            if (isValid) {
                document.getElementById('brand-form').submit();
            } else {
                event.preventDefault();
            }
        });
</script>
<script>
    $(document).on('click', '.toggle-status', function (e) {
    e.preventDefault();
    
    let button = $(this);
    let id = button.data('id');
    
    $.ajax({
        url: '{{ route("toggle-brand-status") }}',
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            id: id
        },
        success: function (response) {
            if (response.success) {
                // Toggle the button text and class
                if (button.hasClass('btn-success')) {
                    button.removeClass('btn-success').addClass('btn-danger').text('Ngưng hoạt động');
                } else {
                    button.removeClass('btn-danger').addClass('btn-success').text('Hoạt động');
                }
            } else {
                alert('Có lỗi xảy ra khi thay đổi trạng thái.');
            }
        }
    });
});

</script>
@endsection