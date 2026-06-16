<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Read Book</title>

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

/* Hero */

.hero{
    padding:160px 20px 50px;
    text-align:center;
}

.hero-badge{
    display:inline-block;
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
    max-width:700px;
    margin:auto;
    line-height:1.7;
}

/* Reader Section */

.reader-section{
    padding:20px 7% 100px;
}

/* Reader Card */

.reader-card{
    background:rgba(17,24,39,0.92);
    border:1px solid rgba(255,255,255,0.06);
    border-radius:28px;
    overflow:hidden;
    box-shadow:0 20px 60px rgba(0,0,0,0.35);
    backdrop-filter:blur(20px);
}

/* Reader Header */

.reader-header{
    padding:25px 30px;
    border-bottom:1px solid rgba(255,255,255,0.06);
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
}

.reader-title{
    display:flex;
    align-items:center;
    gap:15px;
}

.reader-title i{
    width:55px;
    height:55px;
    border-radius:16px;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    font-size:22px;
}

.reader-title h2{
    font-size:28px;
}

.reader-title p{
    color:#94a3b8;
    margin-top:5px;
}

/* Reader Buttons */

.reader-actions{
    display:flex;
    gap:15px;
}

.reader-actions a{
    text-decoration:none;
}

.reader-actions button{
    padding:14px 20px;
    border:none;
    border-radius:14px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    color:white;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}

.reader-actions button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(124,58,237,0.35);
}

/* Reader */

.reader-container{
    padding:30px;
}

.reader{
    width:100%;
    height:85vh;
    border:none;
    border-radius:20px;
    overflow:hidden;
    background:#fff;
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

    .reader-header{
        flex-direction:column;
        align-items:flex-start;
    }

    .reader{
        height:75vh;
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
        Digital Book Reader
    </div>

    <h1>Read Without Limits</h1>

    <p>
        Access books directly inside the platform
        with a smooth modern reading experience.
    </p>

</div>

<!-- Reader Section -->

<div class="reader-section">

    <div class="reader-card">

        <!-- Header -->

        <div class="reader-header">

            <div class="reader-title">

                <i class="fa-solid fa-book"></i>

                <div>

                    <h2>Online Book Reader</h2>

                    <p>
                        Embedded Internet Archive Reader
                    </p>

                </div>

            </div>

            <!-- Buttons -->

            <div class="reader-actions">

                <a href="/books">

                    <button>
                        Back to Books
                    </button>

                </a>

                <a href="https://archive.org/details/{{ $id }}"
                   target="_blank">

                    <button>
                        Open Source
                    </button>

                </a>

            </div>

        </div>

        <!-- Reader -->

        <div class="reader-container">

            <iframe
                class="reader"
                src="https://archive.org/embed/{{ $id }}"
                allowfullscreen>
            </iframe>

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

            <h3>Reader</h3>

            <a href="#">Embedded Reader</a>
            <a href="#">Digital Access</a>
            <a href="#">Online Reading</a>

        </div>

        <div class="footer-box">

            <h3>Resources</h3>

            <a href="#">Programming Books</a>
            <a href="#">Educational Content</a>
            <a href="#">Digital Learning</a>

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