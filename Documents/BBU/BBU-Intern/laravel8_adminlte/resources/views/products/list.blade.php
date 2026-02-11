@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>List Products</h1>
@stop
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <a href="{{route('products.create')}}" class="btn btn-success btn-success">Add</a>
                <h3 class="card-title m-0 float-right">List Product</h3>
            </div>
            {{-- .card-header --}}
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>NAME ENGLISH</th>
                            <th>NAEM KHMER</th>
                            <th style="width: 100px">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>[ NAME ENGLISH ]</th>
                            <th>[ NAEM KHMER ]</th>
                            <th>[ ACTION ]</th>

                        </tr>
                    </tfoot>
                    <tbody>
                        @php($i = 0)
                        @foreach($product_list as $item)
                        @php($i++)
                        <tr>
                            <td>{{$i}}</td>
                            <td>{{$item->name_en}}</td>
                            <td>{{$item->name_kh}}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        Action <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li class="dropdown-item"><a
                                                href="{{route('products.update', $item->id)}}">Edit</a></li>
                                        <li class="dropdown-item"><a href="{{route('products.delete', $item->id)}}"
                                                onclick="return confirm('are you sure delete?');">Delete</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
            {{-- /.card-body --}}
            <div class="card-footer clearfix">
                {{ $product_list->links() }}
                {{-- <ul class="pagination pagination-sm m-0 float-right">
                    <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                </ul> --}}
            </div>
        </div>
        <!-- /.card -->
    </div>
</div>

@stop

@section('css')
<link rel="stylesheet" href="/css/custom.css">
@stop

@section('js')
<script> console.log('Dashboard loaded!'); </script>
@stop