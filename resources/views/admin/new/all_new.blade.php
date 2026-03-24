@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Danh sách Tin Tức</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Tin Tức</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Danh sách Tin Tức</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div class="row">
        <div class="col-xl-12">
            <div class="card custom-card">
                <div class="card-header" style="justify-content: space-between;">
                    <div class="card-title">
                    </div>
                    <a href="{{ route('add-new') }}" class="btn btn-sm btn-primary btn-wave waves-light">
                        <i class="ri-add-line fw-semibold align-middle me-1"></i> Thêm Tin Tức
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <div id="hidden-columns_wrapper" class="dataTables_wrapper dt-bootstrap5">
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="table-new" style="padding: 10px 0px 10px 0px;"
                                        class="table table-bordered text-nowrap w-100 dataTable"
                                        aria-describedby="hidden-columns_info" style="width: 1210px;">
                                        <thead>
                                            <tr>
                                                <th scope="col">STT</th>
                                                <th scope="col">Tên Tin Tức</th>
                                                <th scope="col">Danh Mục Tin Tức</th>
                                                <th scope="col">Hình</th>
                                                <th scope="col">Mô Tả</th>
                                                <th scope="col">Trạng thái</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        </tbody>
                                        <tfoot>
                                            <tr>

                                                <th scope="col">STT</th>
                                                <th scope="col">Tên Tin Tức</th>
                                                <th scope="col">Danh Mục Tin Tức</th>
                                                <th scope="col">Hình</th>
                                                <th scope="col">Mô Tả</th>
                                                <th scope="col">Trạng thái</th>
                                                <th scope="col">Action</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                    <script>
                                        $(document).ready(function() {
                                                var dataTable = $('#table-new').DataTable({
                                                    processing: true,
                                                    serverSide: true,
                                                    repornSive: true,
                                                    ajax: {
                                                        url: "{{ route('all-new') }}",
                                                        type:'GET',
                                                    },
                                                    columns: [
                                                        {
                                                            data: 'stt',
                                                            name: 'stt'
                                                        },
                                                        {
                                                            data: 'name',
                                                            name: 'name'
                                                        },
                                                        {
                                                            data: 'danh_muc_tin_tuc_id',
                                                            name: 'danh_muc_tin_tuc_id'
                                                        },
                                                        {
                                                            data: 'image',
                                                            name: 'image'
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
                                                $('#form-sub-new').on('submit', function(e) {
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
    document.getElementById('submit-btn-new').addEventListener('click', function(event) {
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
                document.getElementById('new-form').submit();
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
        url: '{{ route("toggle-new-status") }}',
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