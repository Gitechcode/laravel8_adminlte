<table class="table table-bordered">

    <thead>

    <tr>

        <th width="50">ID</th>

        <th>Name</th>

        <th width="120">Action</th>

    </tr>

    </thead>

    <tbody>

    @foreach ($categories as $category)

        <tr id="row_{{ $category->id }}">

            <td>{{ $category->id }}</td>

            <td>{{ $category->category_name }}</td>

            <td>

                <div class="btn-group">

                    <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown"

                            aria-haspopup="true" aria-expanded="false">

                        Action <span class="caret"></span>

                    </button>

                    <ul class="dropdown-menu">

                        <li class="dropdown-item  edit" data-id="{{ $category->id }}">

                            <button class="btn btn-primary btn-sm btn-edit" data-name="{{ $category->category_name }}">

                                <i class="fas fa-edit"></i> Edit&nbsp;&nbsp;&nbsp;</button>

                        </li>

                        <li class="dropdown-item  delete">

                            <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $category->id }}"

                                    data-name="{{ $category->category_name }}">

                                <i class="fas fa-trash"></i> Delete</button>

                        </li>

                    </ul>

                </div>

            </td>

        </tr>

    @endforeach

    </tbody>

</table>

<div class="d-flex justify-content-center">

    {!! $categories->links('pagination::bootstrap-4') !!}

</div> 
