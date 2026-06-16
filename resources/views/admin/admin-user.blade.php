<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Users</title>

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

.sidebar a.active{
    background:#fff;
    color:#000;
}

/* Main */
.main{
    margin-left:240px;
    width:100%;
    padding:30px;
}

.topbar{
    margin-bottom:30px;
}

/* Table */
.table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    border-radius:10px;
    overflow:hidden;
}

.table th, .table td{
    padding:12px;
    text-align:left;
}

.table th{
    background:rgba(255,255,255,0.1);
}

/* Buttons */
.btn{
    padding:6px 12px;
    border:none;
    cursor:pointer;
    border-radius:5px;
}

.edit{
    background:#fff;
    color:#000;
}

.delete{
    background:#444;
    color:#fff;
}

.btn:active{
    transform:scale(0.9);
}
</style>
</head>

<body>

<div class="container">

<!-- Sidebar -->
<div class="sidebar">
    <h2><i class="fa-solid fa-book"></i> Admin</h2>

    <a href="/admin/admin-home">Dashboard</a>
    <a href="/admin/add-book">Books</a>
    <a href="/admin/category">Categories</a>
   <a href="/admin/users">Users</a>
 <a href="/admin/logout">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <div class="topbar">
        <h2>Manage Users</h2>
    </div>

    <!-- Table -->
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>

        @foreach($users as $user)
        <tr>
            <td>{{ $user->id }}</td>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <a href="/admin/users/edit/{{ $user->id }}">
                    <button class="btn edit">Edit</button>
                </a>

                <form action="/admin/users/delete/{{ $user->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn delete" onclick="return confirm('Delete this user?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>

</div>

</div>

</body>
</html>