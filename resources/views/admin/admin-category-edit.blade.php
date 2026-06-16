<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Category</title>

<script src="https://kit.fontawesome.com/5f19d6a2ee.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI',sans-serif;
    color:#fff;
    background:url('https://images.unsplash.com/photo-1495446815901-a7297e633e8d') no-repeat center/cover;
}

body::before{
    content:"";
    position:fixed;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.9);
    z-index:-1;
}

.container{
    display:flex;
}

.sidebar{
    width:220px;
    height:100vh;
    padding:20px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    position:fixed;
}

.sidebar a{
    display:block;
    color:#fff;
    margin:15px 0;
    text-decoration:none;
    padding:10px;
}

.main{
    margin-left:240px;
    padding:30px;
}

.form-container{
    max-width:400px;
    padding:25px;
    border-radius:10px;
    background:rgba(255,255,255,0.08);
}

.form-container input{
    width:100%;
    padding:10px;
    border:none;
    border-radius:5px;
    margin-bottom:15px;
}

.btn{
    padding:10px 20px;
    background:#fff;
    color:#000;
    border:none;
    cursor:pointer;
}
</style>
</head>

<body>

<div class="container">

<!-- Sidebar -->
<div class="sidebar">
    <h2>Admin</h2>
    <a href="/admin/admin-home">Dashboard</a>
    <a href="/admin/category">Categories</a>
    <a href="/admin/logout">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <h2>Edit Category</h2>

    <div class="form-container">
        <form method="POST" action="/admin/category/update/{{ $category->id }}">
            @csrf

            <input type="text" name="name" value="{{ $category->name }}" required>

            <button class="btn">Update</button>
        </form>
    </div>

</div>

</div>

</body>
</html>