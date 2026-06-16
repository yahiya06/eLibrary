<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Register</title>

<script src="https://kit.fontawesome.com/5f19d6a2ee.js"></script>

<style>
body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66') no-repeat center/cover;
}

body::before {
    content: "";
    position: absolute;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.75);
}

.container {
    position: relative;
    background: #fff;
    padding: 40px;
    width: 350px;
    border-radius: 8px;
    text-align: center;
}

.input-box {
    position: relative;
    margin: 20px 0;
}

.input-box input {
    width: 100%;
    padding: 10px 5px;
    border: none;
    border-bottom: 2px solid #ccc;
    outline: none;
    background: transparent;
}

.input-box label {
    position: absolute;
    top: 10px;
    left: 5px;
    color: #888;
    transition: 0.3s;
}

.input-box input:focus ~ label,
.input-box input:not(:placeholder-shown) ~ label {
    top: -10px;
    font-size: 12px;
}

button {
    width: 100%;
    padding: 10px;
    background: #000;
    color: #fff;
    border: none;
    border-radius: 5px;
}

.error { color:red; font-size:13px; }
.success { color:green; }
</style>
</head>

<body>

<div class="container">
    <h2><i class="fa-solid fa-book"></i> Admin Register</h2>

    {{-- Success message --}}
    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    {{-- Validation errors --}}
    

    <form method="POST" action="/admin/admin-register">
        @csrf

        <div class="input-box">
            <input type="text" name="name" value="{{ old('name') }}"  placeholder=" ">
            <label>Name</label>
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="input-box">
            <input type="email" name="email" value="{{ old('email') }}"  placeholder=" ">
            <label>Email</label>
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="input-box">
            <input type="password" name="password"  placeholder=" ">
            <label>Password</label>
            @error('password') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="input-box">
            <input type="password" name="password_confirmation"  placeholder=" ">
            <label>Confirm Password</label>
        </div>

        <button>Register Admin</button>
    </form>

    <p>Already have an account? <a href="/admin/admin-login">Login</a></p>
</div>

</body>
</html>