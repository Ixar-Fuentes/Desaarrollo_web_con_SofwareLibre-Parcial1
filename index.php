<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inicio de Sesión</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #007bff, #6f42c1);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .login-card {
      background: #fff;
      border-radius: 1rem;
      box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
      padding: 2rem;
      width: 100%;
      max-width: 400px;
    }
    .login-card h3 {
      text-align: center;
      margin-bottom: 1.5rem;
      font-weight: 600;
    }
    .form-control:focus {
      border-color: #6f42c1;
      box-shadow: 0 0 0 0.2rem rgba(111, 66, 193, 0.25);
    }
    .btn-custom {
      background: #6f42c1;
      border: none;
    }
    .btn-custom:hover {
      background: #56329a;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h3>Iniciar Sesión</h3>
    <form action="validacion.php" method="POST">
      <div class="mb-3">
        <label for="email" class="form-label">Correo electrónico</label>
        <input type="email" class="form-control" id="email" name="email" placeholder="ejemplo@correo.com" required>
      </div>
      <div class="mb-3">
        <label for="pwd" class="form-label">Contraseña</label>
        <input type="password" class="form-control" id="pwd" name="pwd" placeholder="••••••••" required>
      </div>
      <button type="submit" class="btn btn-custom w-100">Ingresar</button>
    </form>
    
  </div>

</body>
</html>
