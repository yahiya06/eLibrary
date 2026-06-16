<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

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

/* Bottom Text */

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
    background:rgba(239,68,68,0.15);
    border:1px solid rgba(239,68,68,0.3);
    color:#fca5a5;
    padding:14px;
    border-radius:14px;
    margin-bottom:20px;
    font-size:14px;
}

.error p{
    margin:4px 0;
}

.field-error{
    color:#f87171;
    font-size:13px;
    margin-top:8px;
}

/* Responsive */

@media(max-width:500px){

    .container{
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

<!-- Login Card -->

<div class="container">

    <div class="logo">

        <i class="fa-solid fa-book-open"></i>

    </div>

    <h2>Welcome Back</h2>

    <p class="subtitle">
        Login to continue your digital learning journey
        and access your library.
    </p>

    <!-- Session Error -->

    @if(session('error'))

        <div class="error">
            {{ session('error') }}
        </div>

    @endif

    <!-- Validation Errors -->

    @if($errors->any())

        <div class="error">

            @foreach($errors->all() as $error)

                <p>{{ $error }}</p>

            @endforeach

        </div>

    @endif

    <!-- Form -->

    <form method="POST" action="/login">

        @csrf

        <!-- Email -->

        <div class="input-box">

            <label>Email Address</label>

            <input type="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Enter your email">

            @error('email')

                <p class="field-error">
                    {{ $message }}
                </p>

            @enderror

        </div>

        <!-- Password -->

        <div class="input-box">

            <label>Password</label>

            <input type="password"
                   name="password"
                   placeholder="Enter your password">

            @error('password')

                <p class="field-error">
                    {{ $message }}
                </p>

            @enderror

        </div>

        <!-- Button -->

        <button type="submit">

            Login

        </button>

    </form>

    <!-- Bottom -->

    <div class="bottom-text">

        Don't have an account?

        <a href="/register">
            Register
        </a>

    </div>

</div>

</body>
</html>