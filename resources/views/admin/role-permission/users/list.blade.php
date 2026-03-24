@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Tài Khoản Quản Trị</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Tài Khoản</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Danh Sách Tài Khoản</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
    <div>
        <form id="account-form" action="{{ route('store.users') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal fade" id="create-task" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addModalLabel">Add New</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="errMess">

                            </div>
                            <div class="form-gr">
                                <label for="name">Name</label>
                                <input type="text" class="form-control" name="name" id="name">
                            </div>
                            <div class="form-gr">
                                <label for="name">Email</label>
                                <input type="text" class="form-control" name="email" id="email">
                            </div>
                            <div class="form-gr">
                                <label for="name">Password</label>
                                <input type="text" class="form-control" name="password" id="password">
                            </div>
                            <div class="form-gr">
                                <label for="name">Deparment</label>
                                <select class="form-control" name="farm_id" required>
                                    <option value="">Chọn đơn vị</option>
                                    @foreach ($farm as $val)
                                    <option value="{{ $val->id }}">{{ $val->farm_name }}</option>
                                    @endforeach
                                </select>
                                <span class="error" style="">Đơn vị là bắt buộc</span>
                            </div>
                            <div class="form-gr">
                                <label for="">Roles</label>
                                <select name="roles[]" class="form-control" multiple>
                                    <option value="">-- Select Role --</option>
                                    @foreach ($roles as $role)
                                    <option value="{{ $role }}">{{ $role }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary btn_add">Save</button>
                        </div>
                    </div>
                </div>
        </form>
    </div>
</div>
<div class="col-lg-12 stretch-card">
    <div class="card">
        <div class="card custom-card">
            <div class="card-header" style="justify-content: space-between;">
                <div class="card-title">
                    Danh Sách Tài Khoản Quản Trị
                </div>
                @include('admin.role-permission.nav_permission')
                <button class="btn btn-sm btn-primary btn-wave waves-light" data-bs-toggle="modal"
                    data-bs-target="#create-task">
                    <i class="ri-add-line fw-semibold align-middle me-1"></i> Add User
                </button>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <div id="hidden-columns_wrapper" class="dataTables_wrapper dt-bootstrap5">
                        <div class="row">
                            <div class="col-sm-12">

                                <table id="data-table" class="table table-bordered text-nowrap w-100 dataTable"
                                    aria-describedby="hidden-columns_info" style="width: 963px;">
                                    <thead>
                                        <tr>
                                            <th>
                                                Name
                                            </th>
                                            <th>
                                                Email
                                            </th>
                                            <th>
                                                PassWord
                                            </th>
                                            <th>
                                                Role
                                            </th>
                                            <th>
                                                Active
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <th>
                                                Name
                                            </th>
                                            <th>
                                                Email
                                            </th>
                                            <th>
                                                PassWord
                                            </th>
                                            <th>
                                                Role
                                            </th>
                                            <th>
                                                Active
                                            </th>
                                        </tr>
                                    </tfoot>
                                </table>
                                <script type="text/javascript">
                                    $(document).ready(function() {
                                        var dataTable = $('#data-table').DataTable({
                                            processing: true,
                                            serverSide: true,
                                            repornSive: true,
                                            ajax: {
                                                url: "{{ route('all.users') }}",    
                                                // data: function(d) {
                                                //     d.filter_select = $('select[name="filter_select"]').val();
                                                //     // d.lay_vu_loc = $('select[name="lay_vu_loc"]').val();
                                                //     // d.lay_ao_loc = $('select[name="lay_ao_loc"]').val();
                                                //     // d.lay_trang_thai = $('select[name="lay_trang_thai"]').val();
                                                // }
                                            },
                                            columns: [
                                                {data: 'name', name: 'name'},
                                                {data: 'email', name: 'email'},
                                                {data: 'password', name: 'password'},
                                                {data: 'role', name: 'role'},
                                                {data: 'action',name: 'action'},
                                            ]
                                        });
                                        // $('#table_email').on('submit', function(e) {
                                        //     e.preventDefault();
                                        //     dataTable.ajax.reload(); // Tải lại dữ liệu DataTables sau khi thay đổi lọc
                                        // });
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
@endsection