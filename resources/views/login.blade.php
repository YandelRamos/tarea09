<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=devie=width,
    initial-scale=1.0">
    <title>Neon Login Form HTML CSS | Codehal</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <div class="wrapper">
        <form action="">
            <h2>Login</h2>
            <div class="input-box">
                <span class="icon"></span>
                <input type="text" placeholder="Username"
                required>
            </div>
            <div class="input-box">
                <span class="icon">
                    <ion-icon name="lock-closed"></ion-icon>
                </span>
                <input type="password"
                placeholder="Password" required>
            </div>
            <div class="forgot-pass">
                <a href="#">Forgot Password?</a>
            </div>
            <button type="submit">Login</button>
            <div class="register-link">
                <p>Don't have an account? <a
                href="#">Register</a></p>
            </div>
        </form>
    </div>
       
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <a href="/auth/google">
    <button>Ingresar con Google</button>
</a>
</body>

</html>