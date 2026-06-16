<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Books</title>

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
    color:#f8fafc;
    overflow-x:hidden;
}

/* Background Glow */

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
    box-shadow:0 10px 40px rgba(0,0,0,0.25);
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
    transition:0.3s;
    font-weight:500;
}

.nav-links a:hover{
    color:#fff;
}

.user-badge{
    padding:10px 16px;
    border-radius:12px;
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.08);
}

/* Hero */

.hero{
    padding:180px 20px 60px;
    text-align:center;
}

.hero h1{
    font-size:62px;
    font-weight:800;
    margin-bottom:20px;
    background:linear-gradient(to right,#ffffff,#a5b4fc);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.hero p{
    color:#94a3b8;
    font-size:18px;
    margin-bottom:35px;
}

/* Search */

.search-form{
    display:flex;
    justify-content:center;
}

.search-wrapper{
    width:100%;
    max-width:650px;
    display:flex;
    align-items:center;
    padding:10px;
    border-radius:20px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    box-shadow:0 10px 40px rgba(0,0,0,0.25);
}

.search-wrapper i{
    margin:0 15px;
    color:#94a3b8;
}

.search-wrapper input{
    flex:1;
    background:transparent !important;
    border:none;
    outline:none;
    color:#fff;
    font-size:16px;
    box-shadow:none !important;
}

/* Fix white autofill background */

.search-wrapper input:-webkit-autofill,
.search-wrapper input:-webkit-autofill:hover,
.search-wrapper input:-webkit-autofill:focus,
.search-wrapper input:-webkit-autofill:active{

    -webkit-box-shadow:0 0 0 1000px transparent inset !important;

    -webkit-text-fill-color:#fff !important;

    transition:background-color 9999s ease-in-out 0s;

    caret-color:#fff;

}
.search-wrapper input::placeholder{
    color:#64748b;
}

.search-wrapper button{
    padding:14px 24px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.search-wrapper button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(124,58,237,0.35);
}

/* Sort */

.sort-box{
    display:flex;
    justify-content:center;
    margin-top:25px;
}

.sort-box select{
    padding:14px 18px;
    border:none;
    border-radius:14px;
    background:rgba(255,255,255,0.06);
    color:#fff;
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    cursor:pointer;
    outline:none;
}

/* Section */

.section{
    padding:70px 7%;
}

/* Cards */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:35px;
}

/* Card */

.card{
    background:rgba(17,24,39,0.92);
    border:1px solid rgba(255,255,255,0.06);
    border-radius:24px;
    overflow:hidden;
    transition:0.4s;
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
}

.card:hover{
    transform:translateY(-12px);
    border-color:#7c3aed80;
    box-shadow:0 20px 50px rgba(124,58,237,0.25);
}

.card-image{
    overflow:hidden;
}

.card img{
    width:100%;
    height:340px;
    object-fit:cover;
    transition:0.5s;
}

.card:hover img{
    transform:scale(1.08);
}

.card-content{
    padding:24px;
}

.card h3{
    font-size:22px;
    margin-bottom:12px;
    line-height:1.4;
}

.card p{
    color:#94a3b8;
    margin-bottom:12px;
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
    transition:0.3s;
    margin-top:15px;
}

.card button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(124,58,237,0.35);
}

/* Empty */

.empty{
    text-align:center;
    padding:80px 20px;
    color:#94a3b8;
    font-size:22px;
}

/* Pagination */

.pagination{
    display:flex;
    list-style:none;
    gap:10px;
}

.pagination li a,
.pagination li span{
    padding:12px 18px;
    border-radius:12px;
    text-decoration:none;
    background:rgba(255,255,255,0.06);
    color:#fff;
    border:1px solid rgba(255,255,255,0.08);
}

.pagination .active span{
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    border:none;
}

/* Footer */

.footer{
    padding:90px 7% 40px;
    background:#020617;
    border-top:1px solid rgba(255,255,255,0.06);
}

.footer-container{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:40px;
}

.footer-box h3{
    margin-bottom:20px;
    font-size:22px;
}

.footer-box p{
    color:#94a3b8;
    line-height:1.8;
}

.footer-box a{
    display:block;
    color:#94a3b8;
    text-decoration:none;
    margin-bottom:12px;
    transition:0.3s;
}

.footer-box a:hover{
    color:#fff;
}

.social{
    display:flex;
    gap:15px;
    margin-top:20px;
}

.social i{
    width:42px;
    height:42px;
    border-radius:12px;
    display:flex;
    justify-content:center;
    align-items:center;
    background:rgba(255,255,255,0.06);
    transition:0.3s;
    cursor:pointer;
}

.social i:hover{
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    transform:translateY(-4px);
}

.footer-bottom{
    margin-top:70px;
    padding-top:30px;
    border-top:1px solid rgba(255,255,255,0.06);
    text-align:center;
    color:#64748b;
}
/* Success Toast */

.toast{
    position:fixed;
    top:110px;
    right:30px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    color:white;
    padding:18px 24px;
    border-radius:16px;
    font-weight:600;
    z-index:99999;
    box-shadow:0 10px 30px rgba(124,58,237,0.35);
    animation:slideIn 0.5s ease;
}

@keyframes slideIn{

    from{
        opacity:0;
        transform:translateX(100px);
    }

    to{
        opacity:1;
        transform:translateX(0);
    }

}
/* Responsive */

@media(max-width:768px){

    .hero h1{
        font-size:42px;
    }

    .navbar{
        padding:18px 20px;
        width:95%;
    }

    .nav-links{
        gap:15px;
        flex-wrap:wrap;
    }

}

@media(max-width:500px){

    .search-wrapper{
        flex-direction:column;
        gap:12px;
    }

    .search-wrapper button{
        width:100%;
    }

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
@if(session('success'))

<div class="toast">

    {{ session('success') }}

</div>

<script>

setTimeout(() => {

    document.querySelector('.toast').style.display='none';

}, 3000);

</script>

@endif
<!-- Hero -->

<div class="hero">

    <h1>Discover Your Next Book</h1>

    <p>
        Browse digital books, educational resources,
        and programming materials instantly.
    </p>

    <!-- Search -->

    <form action="/search"
          method="GET"
          class="search-form">

        <div class="search-wrapper">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
                   name="query"
                   placeholder="Search books or authors..."
                   required>

            <button type="submit">
                Search
            </button>

        </div>

    </form>

    <!-- Sort -->

    <div class="sort-box">

        <form method="GET"
              action="{{ request()->is('search') ? '/search' : '/books' }}">

            @if(isset($query))

                <input type="hidden"
                       name="query"
                       value="{{ $query }}">

            @endif

            <select name="sort"
                    onchange="this.form.submit()">

                <option value="">
                    Sort By
                </option>

                <option value="newest"
                    {{ request('sort') == 'newest' ? 'selected' : '' }}>

                    Newest First

                </option>

                <option value="oldest"
                    {{ request('sort') == 'oldest' ? 'selected' : '' }}>

                    Oldest First

                </option>

                <option value="az"
                    {{ request('sort') == 'az' ? 'selected' : '' }}>

                    A - Z

                </option>

                <option value="za"
                    {{ request('sort') == 'za' ? 'selected' : '' }}>

                    Z - A

                </option>

            </select>

        </form>

    </div>

</div>

<!-- Books -->

<div class="section">

@if($books->isEmpty() && empty($apiBooks))

    <div class="empty">

        No books found

    </div>

@endif

<div class="cards">

    {{-- LOCAL DATABASE BOOKS --}}

    @foreach($books as $book)

    <div class="card">

        <div class="card-image">

            <img src="{{ asset('storage/'.$book->image) }}"
                 alt="book">

        </div>

        <div class="card-content">

            <h3>{{ $book->title }}</h3>

            <p>{{ $book->author }}</p>

            @if($book->external_link)

                <a href="{{ $book->external_link }}"
                   target="_blank">

                    <button>
                        Read Online
                    </button>

                </a>

            @else
@if(session('user'))

<form action="/favorite/add/{{ $book->id }}"
      method="POST">

    @csrf

    <button type="submit"
            style="
                margin-bottom:12px;
                background:rgba(255,255,255,0.05);
                border:1px solid rgba(255,255,255,0.08);
            ">

        ❤️ Add to Favorites

    </button>

</form>

@endif
                <a href="/book/{{ $book->id }}">

                    <button>
                        Read PDF
                    </button>

                </a>

            @endif

        </div>

    </div>

    @endforeach

    {{-- API BOOKS --}}

   {{-- API BOOKS --}}

@if(isset($apiBooks) && count($apiBooks) > 0)

    @foreach($apiBooks as $api)

    <div class="card">

        <div class="card-image">

            @if(isset($api['cover_i']))

                <img src="https://covers.openlibrary.org/b/id/{{ $api['cover_i'] }}-L.jpg">

            @else

                <img src="https://via.placeholder.com/250x300?text=No+Cover">

            @endif

        </div>

        <div class="card-content">

            <h3>
                {{ $api['title'] ?? 'No Title' }}
            </h3>

            <p>
                {{ $api['author_name'][0] ?? 'Unknown Author' }}
            </p>

            <p>
                Published:
                {{ $api['first_publish_year'] ?? 'N/A' }}
            </p>

            @if(session('user'))

            <form action="/favorite/api"
                  method="POST">

                @csrf

                <input type="hidden"
                       name="title"
                       value="{{ $api['title'] ?? 'No Title' }}">

                <input type="hidden"
                       name="author"
                       value="{{ $api['author_name'][0] ?? 'Unknown Author' }}">

                <input type="hidden"
                       name="cover"
                       value="@if(isset($api['cover_i']))https://covers.openlibrary.org/b/id/{{ $api['cover_i'] }}-L.jpg @else https://via.placeholder.com/300x400?text=No+Image @endif">

                <input type="hidden"
                       name="link"
                       value="{{ $api['ia'][0] ?? '' }}">

                <button type="submit"
                        style="
                            margin-bottom:12px;
                            background:rgba(255,255,255,0.05);
                            border:1px solid rgba(255,255,255,0.08);
                        ">

                    ❤️ Add to Favorites

                </button>

            </form>

            @endif

            @if(isset($api['ia'][0]))

                <a href="/api-read/{{ $api['ia'][0] }}">

                    <button>
                        Read Book
                    </button>

                </a>

            @else

                <button disabled
                        style="
                            opacity:0.6;
                            cursor:not-allowed;
                        ">

                    Preview Not Available

                </button>

            @endif

        </div>

    </div>

    @endforeach

@endif

</div>

<!-- Pagination -->

@if(method_exists($books, 'links'))

<div style="
    margin-top:60px;
    display:flex;
    justify-content:center;
">

    {{ $books->links() }}

</div>

@endif

</div>

<!-- Footer -->

<div class="footer">

    <div class="footer-container">

        <div class="footer-box">

            <h3>
                <i class="fa-solid fa-book-open"></i>
                E-Library
            </h3>

            <p>
                A modern digital platform for books,
                educational resources, and learning.
            </p>

            <div class="social">

                <i class="fa-brands fa-facebook-f"></i>
                <i class="fa-brands fa-instagram"></i>
                <i class="fa-brands fa-twitter"></i>
                <i class="fa-brands fa-github"></i>

            </div>

        </div>

        <div class="footer-box">

            <h3>Navigation</h3>

            <a href="/">Home</a>
            <a href="/books">Books</a>
            <a href="/categories">Categories</a>

        </div>

        <div class="footer-box">

            <h3>Account</h3>

            @if(session('user'))

                <a href="/logout">Logout</a>

            @else

                <a href="/login">Login</a>
                <a href="/register">Register</a>

            @endif

        </div>

        <div class="footer-box">

            <h3>Resources</h3>

            <a href="#">Programming Books</a>
            <a href="#">Digital Learning</a>
            <a href="#">Educational Content</a>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            © 2026 E-Library Management System.
            All Rights Reserved.
        </p>

    </div>

</div>

</body>
</html>