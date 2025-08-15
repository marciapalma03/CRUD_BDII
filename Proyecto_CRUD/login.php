<?php
session_start();
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";

    $host = "localhost";
    $dbname = "postgres";
    $user = "postgres";
    $pass = "admin321";

    try {
        $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conn->prepare('SELECT * FROM t_usuarios WHERE usuario = :usuario');
        $stmt->bindParam(":usuario", $usuario);
        $stmt->execute();

        $userData = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($userData && $password === $userData['password']) {
            $_SESSION['usuario'] = $userData['usuario'];
            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos.";
        }

    } catch (PDOException $e) {
        $error = "Error de conexión: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
  <link rel="stylesheet" href="styles.css" />
  <link href="https://cdn.boxicons.com/fonts/basic/boxicons.min.css" rel="stylesheet" />
</head>
<body>
  <div class="container">
    <h1>INICIAR SESIÓN</h1>
    <form id="login-form" method="POST" action="login.php">
      <div class="input-box">
        <input type="text" name="username" placeholder="Nombre de usuario" required />
        <i class="bx bx-user"></i>
      </div>
      <div class="input-box">
        <input type="password" name="password" placeholder="Contraseña" required />
        <i class="bx bx-lock toggle-password"></i>
      </div>

      <?php if ($error): ?>
        <p id="error-msg" style="display:block;"><?php echo htmlspecialchars($error); ?></p>
      <?php endif; ?>

      <button class="btn" type="submit">Ingresar</button>

      <p class="registrar-link">
        ¿No tienes usuario? <a href="#" id="crear-usuario-link">Crear usuario</a>
      </p>
      
    </form>
  </div>

  <div id="modalClave" class="modal">
    <div class="modal-content">
      <h3>Contraseña requerida</h3>
      <input type="password" id="inputClave" placeholder="Contraseña de acceso" />
      <div class="modal-buttons">
        <button id="btnCancelar">Cancelar</button>
        <button id="btnAceptar">Aceptar</button>
      </div>
    </div>
  </div>

  <script src="script.js"></script>
</body>
</html>