<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register</title>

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
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    overflow-y:auto;
    overflow-x:hidden;
    position:relative;
    color:#fff;
    padding:40px 20px;
}

/* Background Glow */

.bg-glow{
    position:absolute;
    width:700px;
    height:700px;
    background:radial-gradient(circle,#7c3aed40,transparent 70%);
    top:-200px;
    left:-200px;
    z-index:-2;
}

.bg-glow2{
    position:absolute;
    width:700px;
    height:700px;
    background:radial-gradient(circle,#2563eb30,transparent 70%);
    bottom:-250px;
    right:-200px;
    z-index:-2;
}

/* Card */

.container{
   
    width:100%;
    max-width:430px;
    margin:40px 0;
    padding:45px;
    border-radius:28px;
    background:rgba(17,24,39,0.88);
    border:1px solid rgba(255,255,255,0.08);
    backdrop-filter:blur(20px);
    box-shadow:0 20px 60px rgba(0,0,0,0.4);
    position:relative;
    z-index:1;
}

/* Logo */

.logo{
    width:75px;
    height:75px;
    border-radius:20px;
    margin:auto auto 25px;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    font-size:30px;
}

.container h2{
    text-align:center;
    font-size:36px;
    margin-bottom:10px;
    font-weight:800;
}

.subtitle{
    text-align:center;
    color:#94a3b8;
    margin-bottom:35px;
    line-height:1.6;
}

/* Form */

.input-box{
    margin-bottom:24px;
}

.input-box label{
    display:block;
    margin-bottom:10px;
    font-size:14px;
    color:#cbd5e1;
    font-weight:500;
}

.input-box input{
    width:100%;
    padding:16px 18px;
    border-radius:16px;
    border:1px solid rgba(255,255,255,0.08);
    background:rgba(255,255,255,0.04);
    color:#fff;
    outline:none;
    font-size:15px;
    transition:0.3s;
}

.input-box input:focus{
    border-color:#7c3aed;
    box-shadow:0 0 0 4px rgba(124,58,237,0.15);
}

.input-box input::placeholder{
    color:#64748b;
}

/* Button */

button{
    width:100%;
    padding:16px;
    border:none;
    border-radius:16px;
    background:linear-gradient(135deg,#7c3aed,#2563eb);
    color:white;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
    margin-top:10px;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 12px 30px rgba(124,58,237,0.35);
}

/* Footer Text */

.bottom-text{
    text-align:center;
    margin-top:28px;
    color:#94a3b8;
}

.bottom-text a{
    color:#a5b4fc;
    text-decoration:none;
    font-weight:600;
}

/* Errors */

.error{
    color:#f87171;
    font-size:13px;
    margin-top:8px;
}

.success{
    background:rgba(34,197,94,0.15);
    border:1px solid rgba(34,197,94,0.3);
    color:#86efac;
    padding:14px;
    border-radius:14px;
    margin-bottom:25px;
    text-align:center;
}

/* Responsive */

@media(max-width:500px){

    .container{
        margin:20px;
        padding:35px 25px;
    }

    .container h2{
        font-size:30px;
    }

}

</style>
</head>

<body>

<div class="bg-glow"></div>
<div class="bg-glow2"></div>

<!-- Register Card -->

<div class="container">

    <div class="logo">

        <i class="fa-solid fa-book-open"></i>

    </div>

    <h2>Create Account</h2>

    <p class="subtitle">
        Join the modern digital learning platform
        and explore thousands of books.
    </p>

    @if(session('success'))

        <div class="success">
            {{ session('success') }}
        </div>

    @endif

    <form method="POST" action="/register">

        @csrf

        <!-- Name -->

        <div class="input-box">

            <label>Full Name</label>

            <input type="text"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Enter your full name">

            @error('name')

                <p class="error">
                    {{ $message }}
                </p>

            @enderror

        </div>

        <!-- Email -->

        <div class="input-box">

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email">

            @error('email')

                <p class="error">
                    {{ $message }}
                </p>

            @enderror

        </div>

        <!-- Password -->

        <div class="input-box">

            <label>Password</label>

            <input type="password"
                   name="password"
                   placeholder="Create password">

            @error('password')

                <p class="error">
                    {{ $message }}
                </p>

            @enderror

        </div>

        <!-- Confirm Password -->

        <div class="input-box">

            <label>Confirm Password</label>

            <input type="password"
                   name="password_confirmation"
                   placeholder="Confirm password">

        </div>

        <!-- Submit -->

        <button type="submit">

            Create Account

        </button>

    </form>

    <div class="bottom-text">

        Already have an account?

        <a href="/login">
            Login
        </a>

    </div>

</div>

</body>
</html>