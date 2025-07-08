<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/water.css@2/out/water.css">
</head>
<body>
<form action="{{ url('category/' . $category->id) }}" method="post">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $category->name }}">
    <button type="submit">Update</button>
</form>


</body>
</html>
