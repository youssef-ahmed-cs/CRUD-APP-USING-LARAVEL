<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/dark.css">
    <title>Document</title>
</head>
<body>
    <table>
        <thead>
        <tr>

            <th>ID</th>
            <th>Name</th>
            <th>Delete</th>
            <th>Edit</th>

        </tr>
        </thead>
        <tbody>
        @foreach($categories as $category)
            <tr>
                <td>{{$category->id}}</td>
                <td>{{$category->name}}</td>
                <td>
                    <form action="{{url("category/$category->id")}}" method="post">
                        @csrf
                        @method("DELETE")
                        <input type="submit" value="Delete">
                    </form>
                </td>
                <a href="{{ route('category.edit', $category->id) }}">Edit</a>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
