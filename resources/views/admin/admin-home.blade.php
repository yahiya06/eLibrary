<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>

<script src="https://kit.fontawesome.com/5f19d6a2ee.js"></script>

<style>
*{margin:0;padding:0;box-sizing:border-box;}

body{
    font-family:'Segoe UI',sans-serif;
    color:#fff;
    background:url('https://images.unsplash.com/photo-1495446815901-a7297e633e8d') no-repeat center/cover;
}

/* Overlay */
body::before{
    content:"";
    position:fixed;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.9);
    z-index:-1;
}

/* Layout */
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

.sidebar a:active{
    transform:scale(0.95);
}

/* Main */
.main{
    margin-left:240px;
    width:100%;
    padding:20px;
}

/* Topbar */
.topbar{
    display:flex;
    justify-content:space-between;
    margin-bottom:30px;
}

/* Cards */
.cards{
    display:flex;
    gap:20px;
    margin-bottom:30px;
}

.card{
    flex:1;
    padding:20px;
    border-radius:10px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
}

.card h3{
    margin-bottom:10px;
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
    padding:5px 10px;
    border:none;
    cursor:pointer;
    margin-right:5px;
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

    <!-- Topbar -->
    <div class="topbar">
        <h2>Dashboard</h2>
        <p>Welcome, Admin</p>
    </div>

    
    <div class="cards">
        <div class="card">
            <h3>Total Books</h3>
            <p>{{ $totalBooks }}</p>


        </div>
        <div class="card">
            <h3>Categories</h3>
            <p>{{ $totalCategories }}</p>
        </div>
        <div class="card">
            <h3>Users</h3>
            <p>{{ $totalUsers }}</p>
        </div>
    </div>

    
    <h2>Manage Books</h2>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Action</th>
        </tr>
        @foreach($books as $book)
<tr>
    <td>{{ $book->id }}</td>
    <td>{{ $book->title }}</td>
    <td>{{ $book->category->name ?? 'N/A' }}</td>

    <td>
        <!-- EDIT -->
       <a href="/admin/edit-book/{{ $book->id }}">
    <button class="btn edit">Edit</button>
</a>

        <!-- DELETE -->
        <form action="/admin/delete-book/{{ $book->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button class="btn delete" onclick="return confirm('Delete this book?')">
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