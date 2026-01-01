@extends('layouts.master')
@section('css')
<!--Internal  Font Awesome -->
<link href="{{asset('assets/plugins/fontawesome-free/css/all.min.css')}}" rel="stylesheet">
<!--Internal  treeview -->
<link href="{{asset('assets/plugins/treeview/treeview-rtl.css')}}" rel="stylesheet" type="text/css" />
@section('title')
تعديل الصلاحيات - مورا سوفت للادارة القانونية
@stop
@endsection
@section('page-header')
<!-- breadcrumb -->
<div class="breadcrumb-header justify-content-between">
    <div class="my-auto">
        <div class="d-flex">
            <h4 class="content-title mb-0 my-auto">الصلاحيات</h4><span class="text-muted mt-1 tx-13 mr-2 mb-0">/ تعديل
                الصلاحيات</span>
        </div>
    </div>
</div>
<!-- breadcrumb -->
@endsection
@section('content')

@if (count($errors) > 0)
<div class="alert alert-danger">
    <button aria-label="Close" class="close" data-dismiss="alert" type="button">
        <span aria-hidden="true">&times;</span>
    </button>
    <strong>خطا</strong>
    <ul>
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif


<form action="{{ route('roles.update', $role->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <!-- Role Name -->
    <div class="form-group">
        <label>اسم الصلاحية :</label>
        <input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control" placeholder="Name" required>
    </div>

    <!-- Permissions -->
    <div class="form-group">
        <label>الصلاحيات:</label>
        <div>

            @foreach($permission as $perm)
                <label>
                    <input type="checkbox" name="permission[]" value="{{ $perm->name }}"
                        {{ in_array($perm->id, $rolePermissions) ? 'checked' : '' }}>
                    {{ $perm->name }}
                </label>
                <br>
            @endforeach
        </div>
    </div>

    <button type="submit" class="btn btn-main-primary">تحديث</button>
</form>

@endsection
@section('js')
<!-- Internal Treeview js -->
<script src="{{asset('assets/plugins/treeview/treeview.js')}}"></script>
@endsection
