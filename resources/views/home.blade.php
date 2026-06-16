<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>E-Library</title>

<script src="https://kit.fontawesome.com/5f19d6a2ee.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

html{
    scroll-behavior:smooth;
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
    background:radial-gradient(circle,#7c3aed40,transparent 70%);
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
    font-weight:500;
    transition:0.3s;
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
    min-height:100vh;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    text-align:center;
    padding:140px 20px 80px;
    position:relative;
}

.hero-badge{
    padding:10px 18px;
    border-radius:999px;
    background:rgba(124,58,237,0.15);
    border:1px solid rgba(124,58,237,0.3);
    color:#c4b5fd;
    margin-bottom:25px;
    font-size:14px;
    font-weight:600;
}

.hero h1{
    font-size:72px;
    max-width:900px;
    line-height:1.1;
    margin-bottom:25px;
    font-weight:800;
    background:linear-gradient(to right,#ffffff,#a5b4fc);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

.hero p{
    font-size:20px;
    color:#94a3b8;
    max-width:700px;
    line-height:1.7;
    margin-bottom:40px;
}

/* Search */

.hero form{
    width:100%;
    display:flex;
    justify-content:center;
}

.search-wrapper{
    width:100%;
    max-width:950px;
    display:flex;
    align-items:center;
    padding:14px;
    border-radius:20px;
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    box-shadow:0 10px 40px rgba(0,0,0,0.25);
}

.search-wrapper i{
    margin:0 15px;
    color:#94a3b8;
    font-size:18px;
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

.search-wrapper input::placeholder{
    color:#64748b;
}

.search-wrapper input:-webkit-autofill,
.search-wrapper input:-webkit-autofill:hover,
.search-wrapper input:-webkit-autofill:focus,
.search-wrapper input:-webkit-autofill:active{

    -webkit-box-shadow:0 0 0 1000px transparent inset !important;
    -webkit-text-fill-color:#fff !important;
    transition:background-color 9999s ease-in-out 0s;
    caret-color:#fff;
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

/* Sections */

.section{
    padding:100px 7%;
}

.section-title{
    text-align:center;
    margin-bottom:60px;
}

.section-title h2{
    font-size:42px;
    margin-bottom:15px;
}

.section-title p{
    color:#94a3b8;
    font-size:18px;
}

/* Cards */

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:30px;
}

/* Book Card */

.card{
    background:rgba(17,24,39,0.9);
    border:1px solid rgba(255,255,255,0.06);
    border-radius:24px;
    overflow:hidden;
    transition:0.4s;
    position:relative;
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
    height:320px;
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
    transition:0.3s;
}

.card button:hover{
    opacity:0.9;
    transform:translateY(-2px);
}

/* Features */

.features-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

.feature-card{
    background:rgba(17,24,39,0.9);
    border:1px solid rgba(255,255,255,0.06);
    border-radius:24px;
    padding:35px 30px;
    transition:0.4s;
    position:relative;
    overflow:hidden;
}

.feature-card::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(
        135deg,
        rgba(124,58,237,0.15),
        rgba(37,99,235,0.15)
    );
    opacity:0;
    transition:0.4s;
}

.feature-card:hover::before{
    opacity:1;
}

.feature-card:hover{
    transform:translateY(-10px);
    border-color:#7c3aed80;
    box-shadow:0 20px 50px rgba(124,58,237,0.25);
}

.feature-icon{
    width:70px;
    height:70px;
    border-radius:18px;
    display:flex;
    justify-content:center;
    align-items:center;
    margin-bottom:25px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    font-size:28px;
    position:relative;
    z-index:1;
}

.feature-card h3{
    font-size:24px;
    margin-bottom:15px;
    position:relative;
    z-index:1;
}

.feature-card p{
    color:#94a3b8;
    line-height:1.8;
    position:relative;
    z-index:1;
}

/* Category Cards */

.category-card{
    background:rgba(17,24,39,0.9);
    border:1px solid rgba(255,255,255,0.06);
    border-radius:24px;
    padding:40px 25px;
    text-align:center;
    transition:0.4s;
    text-decoration:none;
    color:white;
    position:relative;
    overflow:hidden;
}

.category-card::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(135deg,#7c3aed20,#2563eb20);
    opacity:0;
    transition:0.4s;
}

.category-card:hover::before{
    opacity:1;
}

.category-card:hover{
    transform:translateY(-10px);
    border-color:#7c3aed80;
}

.category-icon{
    width:70px;
    height:70px;
    border-radius:18px;
    display:flex;
    justify-content:center;
    align-items:center;
    margin:auto auto 20px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    font-size:28px;
}

.category-card h3{
    position:relative;
    z-index:1;
}

/* Testimonials */

.testimonials{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:30px;
}

.testimonial-card{
    background:rgba(17,24,39,0.9);
    border:1px solid rgba(255,255,255,0.06);
    border-radius:24px;
    padding:35px;
    transition:0.4s;
}

.testimonial-card:hover{
    transform:translateY(-10px);
    border-color:#7c3aed80;
    box-shadow:0 20px 50px rgba(124,58,237,0.25);
}

.quote{
    font-size:50px;
    color:#7c3aed;
    margin-bottom:20px;
}

.testimonial-card p{
    color:#cbd5e1;
    line-height:1.9;
    margin-bottom:25px;
}

.user{
    display:flex;
    align-items:center;
    gap:15px;
}

.user-avatar{
    width:55px;
    height:55px;
    border-radius:50%;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    font-weight:700;
}

.user-info h4{
    margin-bottom:5px;
}

.user-info span{
    color:#94a3b8;
    font-size:14px;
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

/* Responsive */

@media(max-width:768px){

    .navbar{
        padding:16px 20px;
        width:95%;
    }

    .nav-links{
        gap:15px;
        flex-wrap:wrap;
        justify-content:flex-end;
    }

    .hero h1{
        font-size:48px;
    }

    .hero p{
        font-size:18px;
    }

    .section-title h2{
        font-size:34px;
    }

}

@media(max-width:500px){

    .hero h1{
        font-size:38px;
    }

    .search-wrapper{
        flex-direction:column;
        gap:10px;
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

<!-- Hero -->

<div class="hero">

    <div class="hero-badge">
        Modern Digital Learning Platform
    </div>

    <h1>
        Discover Knowledge Without Limits
    </h1>

    <p>
        Explore thousands of digital books, educational resources,
        and programming materials with a modern learning experience.
    </p>

    <form action="/search"
          method="GET"
          style="
            width:100%;
            display:flex;
            justify-content:center;
          ">

        <div class="search-wrapper">

            <i class="fa-solid fa-magnifying-glass"></i>

            <input type="text"
                   name="query"
                   placeholder="Search books, authors, technologies..."
                   required>

            <button type="submit">
                Search Books
            </button>

        </div>

    </form>

</div>

<!-- Featured Books -->

<div class="section">

    <div class="section-title">

        <h2>Featured Books</h2>

        <p>
            Handpicked books and resources for your learning journey
        </p>

    </div>

    <div class="cards">

        @foreach($books as $book)

        <div class="card">

            <div class="card-image">

                <img src="{{ asset('storage/' . $book->image) }}">

            </div>

            <div class="card-content">

                <h3>{{ $book->title }}</h3>

                <p>{{ $book->author }}</p>

                <a href="/book/{{ $book->id }}">

                    <button>
                        Read Book
                    </button>

                </a>

            </div>

        </div>

        @endforeach

    </div>

</div>

<!-- Why Choose Us -->

<div class="section">

    <div class="section-title">

        <h2>Why Choose E-Library?</h2>

        <p>
            A modern platform designed for seamless
            digital learning and book access.
        </p>

    </div>

    <div class="features-grid">

        <div class="feature-card">

            <div class="feature-icon">

                <i class="fa-solid fa-bolt"></i>

            </div>

            <h3>Instant Access</h3>

            <p>
                Read books immediately without waiting,
                downloads, or complicated setup.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">

                <i class="fa-solid fa-book-open"></i>

            </div>

            <h3>Massive Collection</h3>

            <p>
                Explore programming, educational,
                and technical books from multiple sources.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">

                <i class="fa-solid fa-magnifying-glass"></i>

            </div>

            <h3>Smart Search</h3>

            <p>
                Easily find books using powerful search
                and sorting functionality.
            </p>

        </div>

        <div class="feature-card">

            <div class="feature-icon">

                <i class="fa-solid fa-mobile-screen"></i>

            </div>

            <h3>Responsive Design</h3>

            <p>
                Enjoy a seamless reading experience
                across desktop, tablet, and mobile devices.
            </p>

        </div>

    </div>

</div>

<!-- Categories -->

<div class="section">

    <div class="section-title">

        <h2>Browse Categories</h2>

        <p>
            Explore books from different domains and technologies
        </p>

    </div>

    <div class="cards">

        @foreach($categories as $cat)

        <a href="/books/category/{{ $cat->id }}"
           style="text-decoration:none;">

            <div class="category-card">

                <div class="category-icon">

                    <i class="fa-solid fa-layer-group"></i>

                </div>

                <h3>{{ $cat->name }}</h3>

            </div>

        </a>

        @endforeach

    </div>

</div>

<!-- Testimonials -->

<div class="section">

    <div class="section-title">

        <h2>What Users Say</h2>

        <p>
            Trusted by students and learners worldwide.
        </p>

    </div>

    <div class="testimonials">

        <div class="testimonial-card">

            <div class="quote">“</div>

            <p>
                This platform completely changed the way
                I access programming books and study materials.
            </p>

            <div class="user">

                <div class="user-avatar">
                    A
                </div>

                <div class="user-info">

                    <h4>Alex Johnson</h4>

                    <span>Computer Science Student</span>

                </div>

            </div>

        </div>

        <div class="testimonial-card">

            <div class="quote">“</div>

            <p>
                The UI is modern, smooth, and very easy to use.
                Finding educational resources is incredibly fast.
            </p>

            <div class="user">

                <div class="user-avatar">
                    S
                </div>

                <div class="user-info">

                    <h4>Sarah Williams</h4>

                    <span>Software Developer</span>

                </div>

            </div>

        </div>

        <div class="testimonial-card">

            <div class="quote">“</div>

            <p>
                One of the best digital library experiences
                I’ve used for technical learning and research.
            </p>

            <div class="user">

                <div class="user-avatar">
                    M
                </div>

                <div class="user-info">

                    <h4>Michael Brown</h4>

                    <span>Engineering Student</span>

                </div>

            </div>

        </div>

    </div>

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
                A modern digital learning platform designed for
                students, developers, and knowledge seekers.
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

            <h3>Platform</h3>

            <a href="#">Digital Library</a>
            <a href="#">Educational Resources</a>
            <a href="#">Programming Books</a>

        </div>

    </div>

    <div class="footer-bottom">

        <p>
            © 2026 E-Library Management System. All Rights Reserved.
        </p>

    </div>

</div>

</body>
</html>