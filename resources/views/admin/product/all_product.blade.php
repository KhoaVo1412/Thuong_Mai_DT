@extends('welcome')
@section('admin_content')

<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Danh Sách Sản Phẩm</h1>
        <div class="ms-md-1 ms-0">

            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Sản Phẩm</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Danh Sách Sản Phẩm</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header d-flex justify-content-between align-items-center" style="grid-gap: 3px;">
                <form class="row g-6" action="{{ URL::to('/loc-product') }}" method="get" id="form-sub-product">
                    <div class="col-md-5">
                        <select class="form-control" name="ten_danh_muc">
                            <option value="">Chọn Danh Mục</option>
                            @foreach ($loc_danhmuc as $val)
                            <option value="{{ $val->id }}">{{ $val->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <select class="form-control" name="ten_hang">
                            <option value="">Chọn Hãng</option>
                            @foreach ($loc_hang as $val)
                            <option value="{{ $val->id }}">{{ $val->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-grid">
                        <button type="submit"
                            class="btn btn-primary-gradient rounded-pill btn-wave waves-effect waves-light"
                            style="width: 80px;">Lọc</button>
                    </div>
                </form>
                <a href="{{ route('add-product') }}" class="btn btn-sm btn-primary btn-wave waves-light">
                    <i class="ri-add-line fw-semibold align-middle me-1"></i> Thêm Sản Phẩm
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <div id="hidden-columns_wrapper" class="dataTables_wrapper dt-bootstrap5">
                        <div class="row">
                            <div class="col-sm-12">
                                <table id="table-product" style="padding: 10px 0px 10px 0px;"
                                    class="table table-bordered text-nowrap w-100 dataTable"
                                    aria-describedby="hidden-columns_info" style="width: 1210px;">
                                    <thead>
                                        <tr>

                                            <th scope="col">STT</th>
                                            <th scope="col">Tên Sản Phẩm</th>
                                            <!-- <th scope="col">Slug</th> -->
                                            <th scope="col">Hình</th>
                                            <th scope="col">Danh Mục</th>
                                            <th scope="col">Hãng</th>
                                            <!-- <th scope="col">Giá</th> -->
                                            <th scope="col">Giá Khuyến Mãi</th>
                                            <th scope="col">Trạng Thái</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th scope="col">STT</th>
                                            <th scope="col">Tên Sản Phẩm</th>
                                            <!-- <th scope="col">Slug</th> -->
                                            <th scope="col">Hình</th>
                                            <th scope="col">Danh Mục</th>
                                            <th scope="col">Hãng</th>
                                            <!-- <th scope="col">Giá</th> -->
                                            <th scope="col">Giá Khuyến Mãi</th>
                                            <th scope="col">Trạng Thái</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <script>
                                    $(document).ready(function() {
                                                var dataTable = $('#table-product').DataTable({
                                                    processing: true,
                                                    serverSide: true,
                                                    repornSive: true,
                                                    ajax: {
                                                        url: "{{ route('loc-product') }}",
                                                        data: function(d) {
                                                            d.ten_danh_muc = $('select[name="ten_danh_muc"]').val();
                                                            d.ten_hang = $('select[name="ten_hang"]').val();

                                                        }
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
                                                        // {
                                                        //     data: 'slug',
                                                        //     name: 'slug'
                                                        // },
                                                        {
                                                            data: 'image_main',
                                                            name: 'image_main'
                                                        },
                                                         {
                                                            data: 'category_id',
                                                            name: 'category_id'
                                                        },
                                                        {
                                                            data: 'brand_id',
                                                            name: 'brand_id'
                                                        },
                                                        // {
                                                        //     data: 'price',
                                                        //     name: 'price'
                                                        // },
                                                        {
                                                            data: 'price_sale',
                                                            name: 'price_sale'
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
                                                $('#form-sub-product').on('submit', function(e) {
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
        var productId = $(this).data('id');
        var $button = $(this);
    
        $.ajax({
            url: '{{ route("toggle-product-status") }}',
            type: 'POST',
            data: {
                id: productId,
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