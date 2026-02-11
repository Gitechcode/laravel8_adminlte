@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Dashboard</h1>
@stop

@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card card-primary">
            <div class="card-header">
                <a href="{{route('products.list')}}" class="m-0">
                    <i class="nav-icon fas fa-angle-left"></i>
                    <i class="nav-icon fas fa-angle-left"></i> Back to List
                </a>
                <h3 class="card-title  float-right">Create Product</h3>


            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <!-- Success message -->
                    @if(Session::has('success'))
                        <div class="alert alert-success">
                            {{Session::get('success')}}
                        </div>
                    @endif
                    <form action="" method="post" action="{{ route('products.createinsert') }}">
                        <!-- CROSS Site Request Forgery Protection -->
                        @csrf
                        <div class="form-group">
                            <label>Name in English</label>
                            <input type="text"
                                class="form-control form-control-lg @error('name_en') is-invalid @enderror"
                                name="name_en" id="name_en">
                            @error('name_en')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Name in Khmer</label>
                            <input type="text" class="form-control form-control @error('name_kh') is-invalid @enderror"
                                name="name_kh" id="name_kh">
                            @error('name_kh')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input type="number"
                                class="form-control form-control-lg @error('category_id') is-invalid @enderror"
                                name="category_id" id="category_id">
                            @error('category_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Qty</label>
                            <input type="number" class="form-control form-control-lg @error('qty') is-invalid @enderror"
                                name="qty" id="qty">
                            @error('qty')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Unit Price</label>
                            <input type="number"
                                class="form-control form-control-lg @error('unit_price') is-invalid @enderror"
                                name="unit_price" id="unit_price" step="0.01">
                            @error('unit_price')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>description</label>
                            <textarea class="form-control form-control-lg" name="description" id="description"
                                rows="4"></textarea>
                        </div>
                        <input type="submit" name="send" value="Submit" class="btn btn-success btn-success">

                    </form>
                    {{-- public $fillable = ['name_en', 'name_kh', 'category_id', 'qty', 'unit_price','description'];
                    --}}
                </div>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<link rel="stylesheet" href="/css/custom.css">
@stop

@section('js')
<script> console.log('Dashboard loaded!'); </script>
@stop