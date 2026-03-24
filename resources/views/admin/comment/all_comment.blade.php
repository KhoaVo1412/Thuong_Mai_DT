@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Danh sách bình luận</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Danh Sách Bình Luận</a></li>
                    <li class="breadcrumb-item active" aria-current="page"></li>
                </ol>
            </nav>
        </div>
    </div>


</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header d-flex justify-content-between align-items-center" style="grid-gap: 3px;">
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <div id="hidden-columns_wrapper" class="dataTables_wrapper dt-bootstrap5">
                        <div class="row">
                            <div class="col-sm-12">
                                <table id="table-comment" style="padding: 10px 0px 10px 0px;"
                                    class="table table-bordered text-nowrap w-100 dataTable"
                                    aria-describedby="hidden-columns_info" style="width: 1210px;">
                                    <thead>
                                        <tr>
                                            <th scope="col">STT</th>
                                            <th scope="col">Sản Phẩm</th>
                                            <th scope="col">Tên Người Bình Luận</th>
                                            <th scope="col">Thời Gian</th>
                                            <th scope="col">Nội Dung</th>
                                            <th scope="col">Trạng Thái</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th scope="col">STT</th>
                                            <th scope="col">Sản Phẩm</th>
                                            <th scope="col">Tên Người Bình Luận</th>
                                            <th scope="col">Thời Gian</th>
                                            <th scope="col">Nội Dung</th>
                                            <th scope="col">Trạng Thái</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <script>
                                    $(document).ready(function() {
                                        var dataTable = $('#table-comment').DataTable({
                                            processing: true,
                                            serverSide: true,
                                            responsive: true,
                                            ajax: {
                                                url: "{{ route('all-comment') }}",
                                            },
                                            columns: [
                                                { data: 'stt', name: 'stt' },
                                                { data: 'product_id', name: 'product_id' },
                                                { data: 'user_name', name: 'user_name' },
                                                { data: 'created_at', name: 'created_at' },
                                                { data: 'content', name: 'content' },
                                                { data: 'status', name: 'status' },
                                                { data: 'Action', name: 'Action' },
                                            ]
                                        });

                                        $('#form-sub-comment').on('submit', function(e) {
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
    $(document).on('click', '.toggle-status', function () {
        var categoryId = $(this).data('id');
        var $button = $(this);
    
        $.ajax({
            url: '{{ route("toggle-comment-status") }}',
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