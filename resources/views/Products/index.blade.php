<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CRUD SYS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card mt-5">
        <div class="card-header">
            <h4>Products List</h4>
            <div class="card-body">
                <a href="{{route('products.create')}}" class="btn btn-success btn-sm mb-3"> Create Product</a>
                <table class="table table-bordered table-striped">
                    <thead>
                    <tr>
                        <th width="50px">ID</th>
                        <th>Name</th>
                        <th>Detail</th>
                        <th width="200px">Action</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($products as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->detail }}</td>
                            <td>
                                <form method="post" action="{{route('products.destroy',$item->id)}}" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <a href="{{route('products.show',$item->id)}}" class="btn btn-primary btn-sm">View</a>
                                    <a href="{{route('products.edit',$item->id)}}" class="btn btn-info btn-sm">Edit</a>

                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
            </div>

            </table>

        </div>
    </div>

</body>
</html>

