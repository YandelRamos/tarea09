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
      <form method="POST" action="/login">
            @csrf

            <h2>Login</h2>

            <div class="input-box">
                <span class="icon"></span>
                <input type="email" name="email" placeholder="Correo" required>
            </div>

            <div class="input-box">
                <span class="icon">
                    <ion-icon name="lock-closed"></ion-icon>
                </span>
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>

            <div class="forgot-pass">
                <a href="#">¿Olvidaste tu contraseña?</a>
            </div>

            <button type="submit">Iniciar sesión</button>

            <!-- GOOGLE -->
            <a href="/auth/google" class="google-btn">
                Ingresar con Google
            </a>

            <div class="register-link">
                <p>¿No tienes cuenta? 
                    <a href="#" onclick="mostrarRegistro()">Regístrate</a>
                </p>
            </div>

        </form>

        <form method="POST" action="/register" id="registroForm" style="display:none;">
            @csrf

            <h2>Registro</h2>

            <div class="input-box">
                <input type="text" name="name" placeholder="Nombre" required>
            </div>

            <div class="input-box">
                <input type="email" name="email" placeholder="Correo" required>
            </div>

            <div class="input-box">
                <input type="password" name="password" placeholder="Contraseña" required>
            </div>

            <button type="submit">Registrarse</button>

            <div class="register-link">
                <p>¿Ya tienes cuenta? 
                    <a href="#" onclick="mostrarLogin()">Inicia sesión</a>
                </p>
            </div>

        </form>

    </div>

    <script>
        function mostrarRegistro() {
            document.querySelector("form").style.display = "none";
            document.getElementById("registroForm").style.display = "block";
        }

        function mostrarLogin() {
            document.querySelector("form").style.display = "block";
            document.getElementById("registroForm").style.display = "none";
        }
    </script>
       
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <a href="/auth/google">
    <button>Ingresar con Google</button>
</a>
</body>

</html>