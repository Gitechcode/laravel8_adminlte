@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>Update Products</h1>
@stop
@section('content')
<div class="row clearfix">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="card card-custom">
            <div class="header">
                <h2>
                    Update Product
                </h2>
                <ul class="header-dropdown m-r--5" style="list-style: none; margin: 0; padding: 0;">
                    <li class="dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle1" data-toggle="dropdown" role="button"
                            aria-haspopup="true" aria-expanded="false">
                            <i class="material-icons">more_vert</i>
                        </a>
                        <ul class="dropdown-menu pull-right">
                            <li class="dropdown-item"><a href="{{ route('products.list') }}">List</a></li>
                            {{-- <li class="dropdown-item"><a href="javascript:void(0);">Another action</a></li>
                            <li class="dropdown-item"><a href="javascript:void(0);">Something else here</a></li> --}}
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
                    <form action="" method="post" action="{{ route('products.update', $oneItem->id) }}">
                        <!-- CROSS Site Request Forgery Protection -->
                        @csrf
                        <div class="form-group">
                            <label>Name in English</label>
                            <input value="{{ $oneItem->name_en }}" type="text"
                                class="form-control @error('name_en') is-invalid @enderror" name="name_en" id="name_en">
                            @error('name_en')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Name in Khmer</label>
                            <input value="{{ $oneItem->name_kh }}" type="text"
                                class="form-control @error('name_kh') is-invalid @enderror" name="name_kh" id="name_kh">
                            @error('name_kh')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <input value="{{ $oneItem->category_id }}" type="number"
                                class="form-control @error('category_id') is-invalid @enderror" name="category_id"
                                id="category_id">
                            @error('category_id')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Qty</label>
                            <input value="{{ $oneItem->qty }}" type="number"
                                class="form-control @error('qty') is-invalid @enderror" name="qty" id="qty">
                            @error('qty')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>Unit Price</label>
                            <input value="{{ $oneItem->unit_price }}" type="number"
                                class="form-control @error('unit_price') is-invalid @enderror" name="unit_price"
                                id="unit_price" step="0.01">
                            @error('unit_price')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label>description</label>
                            <textarea class="form-control" name="description" id="description"
                                rows="4">{{ $oneItem->description }}</textarea>
                        </div>
                        <button type="submit" name="send" class="btn btn-success btn-success">
                            <i class="material-icons">save</i> Submit
                        </button>
                        <a href="{{route('products.list')}}" class="btn btn-secondary btn-secondary">
                            <i class="material-icons">arrow_back</i> Back to List
                        </a>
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
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
@stop

@section('js')
<script> console.log('Dashboard loaded!'); </script>
@stop
