<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Iniciar Sesión – Asadero Juan Montalvo</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/estilos.css" rel="stylesheet">
  <script src="https://kit.fontawesome.com/a2e0c7483c.js" crossorigin="anonymous"></script>
  <style>
    body {
      background: linear-gradient(135deg, #d35400 0%, #2980b9 100%);
      display: flex; align-items: center; justify-content: center;
      height: 100vh;
      color: white;
    }
    .login-container {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      padding: 2rem;
      border-radius: 15px;
      width: 350px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      text-align: center;
    }
    .login-container h2 {
      margin-bottom: 1.5rem;
      font-weight: 600;
    }
    .login-container input {
      border-radius: 10px;
    }
    .btn-login {
      background-color: #f39c12;
      border: none;
      border-radius: 10px;
    }
    .btn-login:hover {
      background-color: #e67e22;
    }
    h1.brand {
      font-weight: 700;
      margin-bottom: 0.5rem;
    }
  </style>
</head>
<body>
  <div class="login-container">
    <h1 class="brand">🍗 Asadero Juan Montalvo</h1>
    <p>Bienvenido al sistema de pedidos y gestión</p>
    <hr>
    <h2>Iniciar Sesión</h2>
    <form action="../Model/MLogin.php" method="POST">
      <div class="mb-3">
        <input type="email" name="correo_usuario" class="form-control" placeholder="Correo" required>
      </div>
      <div class="mb-3">
        <input type="password" name="password_usuario" class="form-control" placeholder="Contraseña" required>
      </div>
      <button type="submit" class="btn btn-login w-100 text-white">Entrar</button>
    </form>
    <div class="mt-3">
      <a href="VRegister.php" class="text-white">¿No tienes cuenta? Regístrate</a>
    </div>
  </div>
</body>
</html>
