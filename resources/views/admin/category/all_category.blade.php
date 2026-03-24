@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Danh sách danh mục</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Đơn vị & danh mục</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Danh sách danh mục</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div>
        <!-- Start:add task modal -->
        <form id="category-form" action="{{ route('save-category') }}" method="POST" enctype="multipart/form-data">
            {{ csrf_field() }}
            <div class="modal fade" id="create-task" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title">Thêm danh mục</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body px-4">
                            <div class="row gy-2">
                                <div class="col-xl-12">
                                    <label for="danhmuc" class="form-label">Tên danh mục</label>
                                    <input type="text" class="form-control" name="name" placeholder="Tên danh mục"
                                        required>
                                    <span class="error" style="">Tên danh mục là bắt buộc</span>
                                </div>
                                <div class="col-xl-12">
                                    <label for="danhmuc" class="form-label">Mô tả</label>
                                    <input type="text" class="form-control" name="description" placeholder="Mô tả"
                                        required>
                                    <span class="error" style="">Tên danh mục là bắt buộc</span>
                                </div>
                                <div class="col-xl-12">
                                    <label for="don_vi" class="form-label">Trạng thái</label>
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
                            <button type="submit" class="btn btn-primary" id="submit-btn-category">Thêm danh
                                mục</button>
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
                    {{-- <div class="d-flex">
                        <form action="{{ URL::to('/loc-human') }}" method="get" id="form-sub-human"
                            style="justify-content: space-between;">
                            {{ csrf_field() }}
                            <div class="ao" style="display: flex; grid-gap: 5px;">
                                <div class="col-xl-6">
                                    <label for="don_vi" class="form-label">Đơn vị</label>
                                    <select class="form-control" name="don_vi" data-trigger required>
                                        <option value="">Chọn đơn vị</option>
                                        <option value="1">Nông trường 1</option>
                                        <option value="2">Nông trường 2</option>
                                        <option value="3">Nông trường 3</option>
                                    </select>
                                    <span class="error" style="">Đơn vị là bắt buộc</span>
                                </div>
                                <div>
                                    <button type="submit" class="btn btn-block btn-primary">Lọc</button>
                                </div>
                            </div>
                        </form>
                    </div> --}}
                    <button class="btn btn-sm btn-primary btn-wave waves-light" data-bs-toggle="modal"
                        data-bs-target="#create-task">
                        <i class="ri-add-line fw-semibold align-middle me-1"></i> Thêm danh mục</button>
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
                                                <th scope="col">Tên danh mục</th>
                                                <th scope="col">Slug</th>
                                                <th scope="col">Mô tả</th>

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
                                                <th scope="col">Tên danh mục</th>
                                                <th scope="col">Slug</th>
                                                <th scope="col">Mô tả</th>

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
                                                        url: "{{ route('all-category') }}",
                                                        data: function(d) {
                                                            d.lay_ten = $('select[name="lay_ten"]').val();
                                                            // d.lay_vu_loc = $('select[name="lay_vu_loc"]').val();
                                                            // d.lay_ao_loc = $('select[name="lay_ao_loc"]').val();
                                                            // d.lay_trang_thai = $('select[name="lay_trang_thai"]').val();
                                                        }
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
                                                            data: 'slug',
                                                            name: 'slug'
                                                        },
                                                        {
                                                            data: 'description',
                                                            name: 'description'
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
<script>
    document.getElementById('submit-btn-category').addEventListener('click', function(event) {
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
                document.getElementById('category-form').submit();
            } else {
                event.preventDefault();
            }
        });

</script>
<script>
    $(document).on('click', '.toggle-status', function () {
        var categoryId = $(this).data('id');
        var $button = $(this);
    
        $.ajax({
            url: '{{ route("toggle-category-status") }}',
            type: 'POST',
            data: {
                id: categoryId,
                _token: '{{ csrf_token() }}'
            },
            success: function (response) {
                if (response.success) {
                    var newStatus = response.newStatus;
                    var newClass = newStatus == 'Hoạt động' ? 'btn-success' : 'btn-danger';
                    $button.removeClass('btn-success btn-danger').addClass(newClass).text(newStatus);
                } else {
                    alert('Failed to toggle status.');
                }
            },
            error: function (xhr, status, error) {
                console.log(xhr.responseText);
                alert('Error occurred while toggling status.');
            }
        });
    });
</script>


@endsection