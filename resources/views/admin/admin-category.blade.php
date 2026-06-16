<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Categories</title>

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

.sidebar a:hover,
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

/* Form */
.form-container{
    max-width:400px;
    padding:20px;
    border-radius:10px;
    background:rgba(255,255,255,0.08);
    margin-bottom:30px;
}

.form-container input{
    width:100%;
    padding:10px;
    border:none;
    border-radius:5px;
    margin-bottom:10px;
}

.btn{
    padding:8px 15px;
    border:none;
    cursor:pointer;
    border-radius:5px;
}

.add-btn{
    background:#fff;
    color:#000;
}

.delete{
    background:#444;
    color:#fff;
}

.edit{
    background:#fff;
    color:#000;
}

.btn:active{
    transform:scale(0.9);
}

/* Table (FIXED ALIGNMENT) */
.table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.08);
    border-radius:10px;
    overflow:hidden;
    table-layout:fixed;
}

.table th, .table td{
    padding:12px;
    text-align:left;
    word-wrap:break-word;
}

.table th{
    background:rgba(255,255,255,0.1);
}

/* Column widths */
.table th:nth-child(1),
.table td:nth-child(1){
    width:10%;
}

.table th:nth-child(2),
.table td:nth-child(2){
    width:40%;
}

.table th:nth-child(3),
.table td:nth-child(3){
    width:50%;
}

/* Action buttons alignment */
.table td:last-child{
    display:flex;
    gap:10px;
    align-items:center;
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
    <a href="/admin/category" class="active">Categories</a>
    <a href="/admin/users">Users</a>
    <a href="/admin/logout">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <h2>Manage Categories</h2>

    <!-- Add Category -->
    <div class="form-container">
        <form method="POST" action="/admin/category">
            @csrf
            <input type="text" name="name" placeholder="Enter category name" required>
            <button class="btn add-btn">Add Category</button>
        </form>
    </div>

    <!-- Table -->
    <table class="table">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Action</th>
        </tr>

        @foreach($categories as $cat)
        <tr>
            <td>{{ $cat->id }}</td>
            <td>{{ $cat->name }}</td>
            <td>
                <a href="/admin/category/edit/{{ $cat->id }}">
                    <button class="btn edit">Edit</button>
                </a>

                <form action="/admin/category/delete/{{ $cat->id }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="btn delete" onclick="return confirm('Delete category?')">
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