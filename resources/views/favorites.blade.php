<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Favorites</title>

<script src="https://kit.fontawesome.com/5f19d6a2ee.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:'Inter',sans-serif;
    background:#0f172a;
    color:#fff;
    overflow-x:hidden;
}

/* Background */

.bg-glow{
    position:fixed;
    width:700px;
    height:700px;
    background:radial-gradient(circle,#7c3aed35,transparent 70%);
    top:-200px;
    left:-200px;
    z-index:-2;
}

.bg-glow2{
    position:fixed;
    width:700px;
    height:700px;
    background:radial-gradient(circle,#2563eb30,transparent 70%);
    bottom:-250px;
    right:-200px;
    z-index:-2;
}

/* Navbar */

.navbar{
    position:fixed;
    top:20px;
    left:50%;
    transform:translateX(-50%);
    width:92%;
    padding:18px 35px;
    border-radius:18px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:rgba(15,23,42,0.75);
    backdrop-filter:blur(16px);
    border:1px solid rgba(255,255,255,0.08);
    z-index:1000;
}

.logo{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:24px;
    font-weight:700;
}

.logo i{
    color:#8b5cf6;
}

.nav-links{
    display:flex;
    align-items:center;
    gap:25px;
}

.nav-links a{
    color:#cbd5e1;
    text-decoration:none;
}

.user-badge{
    padding:10px 16px;
    border-radius:12px;
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.08);
}

/* Hero */

.hero{
    padding:170px 20px 60px;
    text-align:center;
}

.hero h1{
    font-size:58px;
    font-weight:800;
    margin-bottom:20px;
    background:linear-gradient(to right,#ffffff,#a5b4fc);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.hero p{
    color:#94a3b8;
    font-size:18px;
}

/* Books */

.section{
    padding:20px 7% 100px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:35px;
}

.card{
    background:rgba(17,24,39,0.92);
    border:1px solid rgba(255,255,255,0.06);
    border-radius:24px;
    overflow:hidden;
    transition:0.4s;
}

.card:hover{
    transform:translateY(-12px);
    border-color:#7c3aed80;
    box-shadow:0 20px 50px rgba(124,58,237,0.25);
}

.card img{
    width:100%;
    height:320px;
    object-fit:cover;
}

.card-content{
    padding:24px;
}

.card h3{
    margin-bottom:10px;
}

.card p{
    color:#94a3b8;
    margin-bottom:20px;
}

.card button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    color:white;
    font-weight:600;
    cursor:pointer;
    margin-bottom:10px;
}

/* Empty */

.empty{
    text-align:center;
    color:#94a3b8;
    font-size:22px;
    margin-top:50px;
}

/* Footer */

.footer{
    padding:80px 7% 40px;
    background:#020617;
    text-align:center;
    color:#64748b;
}

</style>

</head>

<body>

<div class="bg-glow"></div>
<div class="bg-glow2"></div>

<!-- Navbar -->

<div class="navbar">

    <div class="logo">

        <i class="fa-solid fa-book-open"></i>

        E-Library

    </div>

    <div class="nav-links">

        <a href="/">Home</a>
        <a href="/books">Books</a>
        <a href="/categories">Categories</a>
        <a href="/favorites">Favorites</a>

        @php
            $user = session('user');
        @endphp

        @if($user)

            <div class="user-badge">
                Hi, {{ $user['name'] }}
            </div>

            <a href="/logout">Logout</a>

        @else

            <a href="/login">Login</a>
            <a href="/register">Register</a>

        @endif

    </div>

</div>

<!-- Hero -->

<div class="hero">

    <h1>Your Favorite Books</h1>

    <p>
        All your saved books in one place.
    </p>

</div>

<!-- Books -->

<div class="section">

@if(count($favorites) == 0)

    <div class="empty">

        No favorite books added yet ❤️

    </div>

@endif

<div class="cards">

@foreach($favorites as $fav)

    <!-- LOCAL BOOK -->

    @if(!$fav->is_api)

        @php

            $book = App\Models\Book::find($fav->book_id);

        @endphp

        @if($book)

        <div class="card">

            <img src="{{ asset('storage/'.$book->image) }}">

            <div class="card-content">

                <h3>{{ $book->title }}</h3>

                <p>{{ $book->author }}</p>

                <a href="/book/{{ $book->id }}">

                    <button>

                        Read Book

                    </button>

                </a>

                <a href="/favorite/remove/{{ $fav->id }}">

                    <button style="background:#ef4444;">

                        Remove Favorite

                    </button>

                </a>

            </div>

        </div>

        @endif

    @else

    <!-- API BOOK -->

    <div class="card">

        <img src="{{ $fav->api_cover ?? 'https://via.placeholder.com/300x400?text=No+Image' }}">

        <div class="card-content">

            <h3>{{ $fav->api_title }}</h3>

            <p>{{ $fav->api_author }}</p>

            <a href="/api/read/{{ $fav->api_link }}">

                <button>

                    Read Book

                </button>

            </a>

            <a href="/favorite/remove/{{ $fav->id }}">

                <button style="background:#ef4444;">

                    Remove Favorite

                </button>

            </a>

        </div>

    </div>

    @endif

@endforeach

</div>

</div>

<!-- Footer -->

<div class="footer">

    © 2026 E-Library Management System

</div>

</body>
</html>