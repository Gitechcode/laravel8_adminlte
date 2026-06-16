@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Create Category</h1>
@stop

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card card-primary">
            <div class="card-header">
                <a href="{{route('categories.list')}}" class="m-0">
                    <i class="nav-icon fas fa-angle-left"></i>
                    <i class="nav-icon fas fa-angle-left"></i> Back to List
                </a>
                <h3 class="card-title  float-right">Create Category</h3>


            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <!-- Success message -->
                    @if(Session::has('success'))
                        <div class="alert alert-success">
                            {{Session::get('success')}}
                        </div>
                    @endif
                    <form action="" method="post" action="{{ route('categories.createinsert') }}">
                        <!-- CROSS Site Request Forgery Protection -->
                        @csrf
                        <div class="form-group">
                            <label>Category Name</label>
                            <input type="text"
                                class="form-control form-control-lg @error('category_name') is-invalid @enderror"
                                name="category_name" id="category_name">
                            @error('category_name')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" name="send" class="btn btn-primary btn-primary">
                            <i class="material-icons">save</i> Submit
                        </button>
                        <a href="{{route('categories.list')}}" class="btn btn-secondary btn-secondary">
                            <i class="material-icons">arrow_back</i> Back to List
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@stop

@section('css')
<link rel="stylesheet" href="/css/custom.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@stop

@section('js')
<script> console.log('Dashboard loaded!'); </script>
@stop
