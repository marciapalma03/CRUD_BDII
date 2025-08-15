<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
$usuario = $_SESSION['usuario'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <title>Menú Principal</title>
  <link rel="stylesheet" href="styles.css" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <style>
    .dashboard-container {
      text-align: center;
      width: 100%;
      max-width: 800px;
    }

    .welcome-message {
      margin-bottom: 40px;
      font-size: 2.5em;
      font-weight: 300;
    }
    
    .welcome-message strong {
        font-weight: 600;
    }

    .menu-grid {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 25px;
    }

    .menu-card {
      background: rgba(0, 0, 0, 0.2);
      border: 1px solid rgba(255, 255, 255, 0.2);
      border-radius: 15px;
      width: 180px;
      height: 160px;
      padding: 20px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: #fff;
      text-decoration: none;
      transition: all 0.3s ease;
    }

    .menu-card:hover {
      background: rgba(255, 255, 255, 0.2);
      transform: translateY(-8px);
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    .menu-card i {
      font-size: 4em;
      margin-bottom: 10px;
    }
    
    .menu-card span {
      font-size: 1.1em;
      font-weight: 500;
    }
    
    /* --- Estilos del botón Cerrar Sesión modificados --- */
    .logout-link {
        display: inline-block;
        margin-top: 40px;
        color: #e74c3c;
        text-decoration: none;
        font-weight: bold;
        padding: 8px 18px;
        border-radius: 20px;
        border: 2px solid #e74c3c;
        transition: all 0.3s ease;
    }
    
    .logout-link:hover {
        background-color: #e74c3c;
        color: #fff;
    }
  </style>
</head>
<body>
  <div class="container dashboard-container">
    <h1 class="welcome-message">¡Hola, <strong><?php echo htmlspecialchars($usuario); ?></strong>!</h1>
    
    <div class="menu-grid">
      <a href="lista_productos.php" class="menu-card">
        <i class='bx bxs-package'></i>
        <span>Productos</span>
      </a>
    </div>

    <form action="logout.php" method="post">
      <button type="submit" class="logout-link">Cerrar Sesión</button>
    </form>
  </div>
</body>
</html>