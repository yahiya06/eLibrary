<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Book</title>

<style>
body{
    font-family:sans-serif;
    background:#111;
    color:#fff;
    padding:40px;
}

.form{
    max-width:400px;
    margin:auto;
}

input, select{
    width:100%;
    padding:10px;
    margin-bottom:15px;
}

button{
    padding:10px;
    width:100%;
    background:#fff;
    border:none;
    cursor:pointer;
}
</style>
</head>

<body>

<h2 style="text-align:center;">Edit Book</h2>

<div class="form">
<form method="POST" action="/admin/update-book/{{ $book->id }}" enctype="multipart/form-data">
    @csrf

    <input type="text" name="title" value="{{ $book->title }}" required>

    <input type="text" name="author" value="{{ $book->author }}" required>

    <!-- Category -->
    <select name="category_id" required>
        @foreach($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ $book->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>

    <!-- Image -->
    <input type="file" name="image">

    <!-- PDF -->
    <input type="file" name="file">

    <button>Update Book</button>
</form>
</div>

</body>
</html>