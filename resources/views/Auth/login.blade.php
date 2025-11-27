<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    body {
        height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6a11cb, #2575fc);
        overflow: hidden;
        position: relative;
    }
    body::before, body::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        opacity: 0.7;
        animation: float 6s ease-in-out infinite alternate;
    }

    body::before {
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.15);
        top: -100px;
        left: -100px;
    }

    body::after {
        width: 400px;
        height: 400px;
        background: rgba(255, 255, 255, 0.1);
        bottom: -150px;
        right: -150px;
        animation-duration: 8s;
    }

    @keyframes float {
        0% { transform: translateY(0) translateX(0); }
        100% { transform: translateY(20px) translateX(20px); }
    }

    .login-card {
        position: relative;
        z-index: 1;
        background: #ffffff;
        border-radius: 20px;
        box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        padding: 50px 40px;
        width: 100%;
        max-width: 400px;
        text-align: center;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .login-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.25);
    }

    .login-card h3 {
        margin-bottom: 40px;
        font-weight: 700;
        color: #333;
    }

    .form-control {
        border-radius: 50px;
        border: 1px solid #ddd;
        padding: 12px 20px;
        transition: all 0.3s ease;
    }

    .form-control:focus {
        border-color: #6a11cb;
        box-shadow: 0 0 10px rgba(106,17,203,0.3);
        outline: none;
    }

    .btn-login {
        border-radius: 50px;
        padding: 12px 0;
        font-weight: 600;
        background: linear-gradient(to right, #6a11cb, #2575fc);
        color: #fff;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-login:hover {
        background: linear-gradient(to right, #2575fc, #6a11cb);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border: none;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    /* Small floating animation on labels */
    .form-floating-label {
        position: relative;
        margin-bottom: 20px;
    }

    .form-floating-label input {
        width: 100%;
        border-radius: 50px;
        border: 1px solid #ddd;
        padding: 12px 20px;
        transition: all 0.3s ease;
    }

    .form-floating-label label {
        position: absolute;
        top: 12px;
        left: 20px;
        color: #aaa;
        pointer-events: none;
        transition: all 0.3s ease;
    }
    .form-floating-label input:focus + label,
    .form-floating-label input:not(:placeholder-shown) + label {
        top: -10px;
        left: 15px;
        font-size: 12px;
        color: #6a11cb;
        background: #fff;
        padding: 0 5px;
    }
</style>
</head>
<body>
<div class="login-card">
    <h3>LOGIN</h3>
    @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif
    <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="form-floating-label">
            <input type="email" name="email" placeholder=" " required>
            <label>Email</label>
        </div>
        <div class="form-floating-label">
            <input type="password" name="password" placeholder=" " required>
            <label>Password</label>
        </div>
        <button type="submit" class="btn btn-login w-100 mt-3">Login</button>
    </form>
</div>
<script>
    @if ($errors->any())
    const card = document.querySelector('.login-card');
    card.style.animation = 'shake 0.5s';
    card.addEventListener('animationend', () => card.style.animation = '');
    @endif
</script>

<style>
@keyframes shake {
    0% { transform: translateX(0px); }
    25% { transform: translateX(-5px); }
    50% { transform: translateX(5px); }
    75% { transform: translateX(-5px); }
    100% { transform: translateX(0px); }
}
</style>

</body>
</html>
