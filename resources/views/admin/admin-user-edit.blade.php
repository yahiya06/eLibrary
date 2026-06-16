<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit User</title>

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

/* Sidebar */
.sidebar{
    width:220px;
    height:100vh;
    padding:20px;
    background:rgba(255,255,255,0.05);
    backdrop-filter:blur(10px);
    position:fixed;
}

.sidebar h2{
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:#fff;
    text-decoration:none;
    margin:15px 0;
    padding:10px;
    border-radius:6px;
}

.sidebar a:hover{
    background:#fff;
    color:#000;
}

/* Main */
.main{
    margin-left:240px;
    width:100%;
    padding:30px;
}

/* Form */
.form-container{
    max-width:500px;
    padding:30px;
    border-radius:10px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
}

.form-group{
    margin-bottom:20px;
}

.form-group label{
    display:block;
    margin-bottom:5px;
}

.form-group input{
    width:100%;
    padding:10px;
    border:none;
    border-radius:5px;
}

/* Button */
.btn{
    padding:10px 20px;
    border:none;
    background:#fff;
    color:#000;
    cursor:pointer;
    border-radius:6px;
}

.btn:active{
    transform:scale(0.95);
}
</style>
</head>

<body>

<div class="container">

<!-- Sidebar -->
<div class="sidebar">
    <h2><i class="fa-solid fa-book"></i> Admin</h2>

    <a href="/admin/admin-home">Dashboard</a>
    <a href="/admin/users" class="active">Users</a>
    <a href="/admin/logout">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <h2>Edit User</h2>

    <div class="form-container">

        <form method="POST" action="/admin/users/update/{{ $user->id }}">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="{{ $user->name }}">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ $user->email }}">
            </div>

            <button class="btn">Update User</button>

        </form>

    </div>

</div>

</div>

</body>
</html>