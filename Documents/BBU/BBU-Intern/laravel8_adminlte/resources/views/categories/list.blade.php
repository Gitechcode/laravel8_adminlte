@extends('adminlte::page')

@section('title', 'Dashboard')

@section('content_header')
<h1>List Categories</h1>
@stop
@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <a href="{{route('categories.create')}}" class="btn btn-success btn-success">Add</a>
                <h3 class="card-title m-0 float-right">List Category</h3>
            </div>
            {{-- .card-header --}}
            <div class="card-body">
                <table class="table table-bordered table-striped table-hover js-basic-example dataTable">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>CATEGORY NAME</th>
                            <th style="width: 100px">Action</th>
                        </tr>
                    </thead>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>[ CATEGORY NAME ]</th>
                            <th>[ ACTION ]</th>

                        </tr>
                    </tfoot>
                    <tbody>
                        @php($i = 0)
                        @foreach($category_list as $item)
                        @php($i++)
                        <tr>
                            <td>{{$i}}</td>
                            <td>{{$item->category_name}}</td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown"
                                        aria-haspopup="true" aria-expanded="false">
                                        Action <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li class="dropdown-item"><a
                                                href="{{route('categories.update', $item->id)}}">Edit</a></li>
                                        <li class="dropdown-item"><a href="{{route('categories.delete', $item->id)}}"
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
                {{ $category_list->links() }}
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
<script> console.log('Category loaded!'); </script>
@stop
