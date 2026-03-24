@extends('welcome')
@section('admin_content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-md-flex d-block align-items-center justify-content-between my-4 page-header-breadcrumb">
        <h1 class="page-title fw-semibold fs-18 mb-0">Add permission to role</h1>
        <div class="ms-md-1 ms-0">
            <nav>
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="javascript:void(0);">Task</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Task List View</li>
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
                    Role: {{$role->name}}
                </div>

                <button class="btn btn-sm btn-primary btn-wave waves-light">
                    <a href="{{route('all.roles')}}" style="color: white">
                        <i class="ri-add-line fw-semibold align-middle me-1"></i> Quay Về</a>
                </button>
            </div>
            @if (session('status'))
            <div class="alert alert-success">{{session('status')}}</div>
            @endif
        </div>
    </div>
</div>
<form action="" method="POST">
    @csrf
    <div class="card-body">
        <p class="mb-2 text-muted">Select Permission</p>
        <div class="row">
            @foreach ($permissions as $permission)
            <div class="col-3">
                <label for="">
                    <input type="checkbox" name="permission[]" value="{{ $permission->name }}"
                        {{in_array($permission->id, $rolePermissions)?'checked':''}}
                    />
                    {{$permission->name}}
                </label>
            </div>
            @endforeach
        </div>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>
@endsection