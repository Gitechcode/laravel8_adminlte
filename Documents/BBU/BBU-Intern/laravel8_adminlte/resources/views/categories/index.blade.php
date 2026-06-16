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

                    <!-- Button trigger modal -->

                    <button type="button" id="btn-add" class="btn btn-primary" data-toggle="modal"

                            data-target="#ajax-modalCategory">

                        Add Product

                    </button>

                    <h3 class="card-title m-0 float-right">List Category</h3>

                </div>

                {{-- .card-header --}}

                <div class="card-body">

                    <div id="table_data">

                        @include('categories.pagination')

                    </div>

                </div>

                {{-- /.card-body --}}

                <div class="card-footer clearfix">

                    {{-- {{ $categories->links() }} --}}



                </div>

            </div>

            <!-- /.card -->

        </div>

    </div>








    <!-- Modal -->

    <div class="modal fade" id="ajax-modalCategory" tabindex="-1" aria-labelledby="modalHeading" aria-hidden="true">

        <div class="modal-dialog">

            <div class="modal-content">

                <div class="modal-header bg-primary">

                    <h5 class="modal-title" id="modalHeading">Add Category</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <span class="text-danger">&times;</span>

                    </button>

                </div>

                <form id="categoryForm">

                    <div class="modal-body">

                        @csrf

                        <input type="hidden" name="category_id" id="category_id">

                        <div class="form-group">

                            <label for="name">Category Name <span class="text-danger">*</span></label>

                            <input type="text" id="category_name" name="category_name" class="form-control" required

                                   placeholder="Enter Category Name">



                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>

                        <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>

                    </div>

                </form>

            </div>

        </div>

    </div>









@stop

@section('css')

    <link rel="stylesheet" href="/css/custom.css">

@stop



@section('js')

    <script> console.log('Category loaded!'); </script>

    <script>

        $(document).ready(function () {



            // CSRF setup

            $.ajaxSetup({

                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }

            });







            // Add

            $('#btn-add').click(function () {

                $('#categoryForm')[0].reset();

                $('#category_id').val('');

                $('#modalHeading').text("Add Category");

                $('#ajax-modalCategory').modal('show');

            });



            // Save / Update

            $('#categoryForm').submit(function (e) {

                e.preventDefault();

                $.post("{{ route('categories.store') }}", $(this).serialize(), function () {

                    $('#ajax-modalCategory').modal('hide');

                    loadTable();

                });

            });



            // Edit categories.edit

            $(document).on('click', '.edit', function () {

                let id = $(this).data('id');

                $.get("{{ route('categories.edit', '') }}/" + id, function (data) {

                    $('#modalHeading').text("Edit Category");

                    $('#category_id').val(data.id);

                    $('#category_name').val(data.category_name);

                    $('#ajax-modalCategory').modal('show');

                });

            });



            // Delete

            $(document).on('click', '.delete', function () {

                if (!confirm('Are you sure?')) return;

                let id = $(this).data('id');

                $.ajax({

                    url: "{{ route('categories.destroy', '') }}/" + id,

                    type: 'DELETE',

                    success: function () { loadTable(); }

                });

            });



            // Pagination click

            $(document).on('click', '.pagination a', function (e) {

                e.preventDefault();

                let page = $(this).attr('href').split('page=')[1];

                loadTable(page);

            });



            function loadTable(page = 1) {

                $.get("?page=" + page, function (data) {

                    $('#table_data').html(data);

                });

            }



        });

    </script>

@stop
