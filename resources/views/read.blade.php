<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $book->title }}</title>

<style>
body{
    margin:0;
    font-family:'Segoe UI',sans-serif;
    background:#000;
    color:#fff;
}

/* Top bar */
.topbar{
    padding:15px 30px;
    background:#111;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.topbar a{
    color:#fff;
    text-decoration:none;
}

/* Viewer */
.viewer{
    height:90vh;
}

iframe{
    width:100%;
    height:100%;
    border:none;
}
</style>
</head>

<body>

<div class="topbar">
    <h2>{{ $book->title }}</h2>
    <a href="/books">⬅ Back</a>
</div>

<div class="viewer">
    <iframe src="{{ asset('storage/'.$book->file) }}"></iframe>
</div>

</body>
</html>