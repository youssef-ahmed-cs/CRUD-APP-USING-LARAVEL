<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Show</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card mt-5">
        <div class="card-header">
            <h4>Product Show</h4>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif
                <a href="{{route('products.index')}}" class="btn btn-info btn-sm mb-3">Back</a>
                <div class="mt-4">
                    <p><strong>Name:</strong> {{$product->name}}</p>
                    <p><strong>Description:</strong> {{$product->detail}}</p>
                </div>
            </div>
        </div>

</body>
</html>

