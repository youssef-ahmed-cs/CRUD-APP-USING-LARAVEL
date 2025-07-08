<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create product</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="card mt-5">
        <div class="card-header">
            <h4>Products List</h4>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <a href="{{route('products.index')}}" class="btn btn-info btn-sm mb-3">Back</a>
                <form action="{{route('products.store')}}" method="post">
                    @csrf
                    <div class="mt-2">
                        <label for="">Name:</label>
                        <input type="text" name="name" class="form-control" placeholder="Enter Name">

                        @error('name')
                        <span class="text-danger">{{$message}}</span>
                        @enderror

                    </div>

                    <div class="mt-2">
                        <label for="">Detail:</label>
                        <textarea name="detail" class="form-control" placeholder="Enter Detail"></textarea>

                        @error('detail')
                        <span class="text-danger">{{$message}}</span>
                        @enderror

                    </div>

                    <div class="mt-2">
                        <button class="btn btn-success btn-sm" type="submit">Save Product</button>
                    </div>
                </form>
        </div>
    </div>

</body>
</html>

