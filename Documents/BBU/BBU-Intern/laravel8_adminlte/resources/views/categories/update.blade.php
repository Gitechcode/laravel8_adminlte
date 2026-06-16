@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Update Categories</h1>
@stop
@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card card-custom">
            <div class="header">
                <h2>
                    Update Category
                </h2>
                <ul class="header-dropdown m-r--5" style="list-style: none; margin: 0; padding: 0;">
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle1" data-toggle="dropdown" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="material-icons">more_vert</i>
                        </a>
                        <ul class="dropdown-menu pull-right">
                            <li class="dropdown-item"><a href="{{ route('categories.list') }}">List</a></li>
                        </ul>
                    </li>

                </ul>

            </div>
            <div class="body">
                <div class="table-responsive">
                    <!-- Success message -->
                    @if(Session::has('success'))
                        <div class="alert alert-success">
                            {{Session::get('success')}}
                        </div>
                    @endif
                    <form method="post" action="{{ route('categories.update', $oneItem->id) }}">
                        <!-- CROSS Site Request Forgery Protection -->
                        @csrf
                        <div class="form-group">
                            <label>Category Name</label>
                            <input value="{{ $oneItem->category_name }}" type="text"
                                class="form-control @error('category_name') is-invalid @enderror" name="category_name" id="category_name">
                            @error('category_name')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" name="send" class="btn btn-success btn-success">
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
