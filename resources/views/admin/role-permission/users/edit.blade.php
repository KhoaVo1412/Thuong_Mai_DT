@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Chỉnh Sửa Tài Khoản Quản Trị</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Role</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Task Role</li>
                </ol>
            </nav>
        </div>
    </div>
    <!-- Delete Confirmation Modal -->
</div>
<div class="row">
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-header" style="justify-content: space-between;">
                <div class="card-title">
                    Thông Tin Tài Khoản
                </div>

                <button class="btn btn-sm btn-primary btn-wave waves-light">
                    <a href="{{route('all.users')}}" style="color: white">
                        <i class="bi bi-arrow-left"></i> Quay Về</a>
                </button>
            </div>
        </div>
    </div>
</div>
<form action="" method="POST">
    @csrf
    <div class="col-xl-12">
        <div class="card custom-card">
            <div class="card-body">
                <div class="row gy-4">
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <p class="mb-2 text-muted">Tên Người Dùng</p>
                        <input type="text" name="name" class="form-control" value="{{ $user->name }}">
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <label for="input-label" class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="{{ $user->email }}">
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <label for="input-placeholder" class="form-label">Mật Khẩu</label>
                        <input type="text" name="password" class="form-control">
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 col-sm-12">
                        <select class="form-control" name="farm_id">
                            <option value="{{ $user->farm_id }}">-{{ $user->don_vi_name }}-</option>
                            @foreach ($farm as $val)
                            <option value="{{ $val->id }}">{{ $val->farm_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="">
                        <label for="input-text" class="form-label">Roles</label>
                        <select name="roles[]" class="form-control" multiple>
                            @foreach ($roles as $role)
                            <option value="{{ $role }}" {{ in_array($role, $userRoles) ? 'selected' : '' }}>
                                {{$role}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row" data-select2-id="select2-data-61-jrea">
                        <div class="col-xl-6" data-select2-id="select2-data-60-d6pt">
                            <div class="card custom-card">
                                <div class="card-header">
                                    <div class="card-title">
                                        Max Selections Limiting
                                    </div>
                                </div>
                                <div class="card-body">
                                    <select
                                        class="js-example-basic-multiple-limit-max form-control select2-hidden-accessible"
                                        multiple="" data-select2-id="select2-data-20-d972" tabindex="-1"
                                        aria-hidden="true">
                                        <option value="p-1" selected="" data-select2-id="select2-data-22-iukf">Andrew
                                        </option>
                                        <option value="p-2" selected="" data-select2-id="select2-data-23-y8ke">Maya
                                        </option>
                                        <option value="p-3" data-select2-id="select2-data-62-j7wh">Brodus Axel</option>
                                        <option value="p-4" data-select2-id="select2-data-63-yw50">Goldhens</option>
                                        <option value="p-5" data-select2-id="select2-data-64-qjgt">Angelina</option>
                                    </select><span
                                        class="select2 select2-container select2-container--default select2-container--below"
                                        dir="ltr" data-select2-id="select2-data-21-ylbh" style="width: 448px;"><span
                                            class="selection"><span
                                                class="select2-selection select2-selection--multiple" role="combobox"
                                                aria-haspopup="true" aria-expanded="false" tabindex="-1"
                                                aria-disabled="false">
                                                <ul class="select2-selection__rendered" id="select2-40ky-container">
                                                    <li class="select2-selection__choice" title="Andrew"
                                                        data-select2-id="select2-data-67-mxbw"><button type="button"
                                                            class="select2-selection__choice__remove" tabindex="-1"
                                                            title="Remove item" aria-label="Remove item"
                                                            aria-describedby="select2-40ky-container-choice-w8ba-p-1"><span
                                                                aria-hidden="true">×</span></button><span
                                                            class="select2-selection__choice__display"
                                                            id="select2-40ky-container-choice-w8ba-p-1">Andrew</span>
                                                    </li>
                                                </ul><span class="select2-search select2-search--inline"><textarea
                                                        class="select2-search__field" type="search" tabindex="0"
                                                        autocorrect="off" autocapitalize="none" spellcheck="false"
                                                        role="searchbox" aria-autocomplete="list" autocomplete="off"
                                                        aria-label="Search" aria-describedby="select2-40ky-container"
                                                        placeholder="" style="width: 0.75em;"></textarea></span>
                                            </span></span><span class="dropdown-wrapper"
                                            aria-hidden="true"></span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Save</button>

    </div>
</form>
@endsection