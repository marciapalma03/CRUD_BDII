<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
$host = "localhost";
$dbname = "postgres";
$user = "postgres";
$pass = "admin321";
$productos = [];
$error = "";

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare('SELECT id_producto, nombre, precio, cantidad_en_stock, estado FROM t_productos ORDER BY id_producto ASC');
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $error = "Error de conexión: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body { align-items: flex-start; padding-top: 50px; }
        .container-table { border: 2px solid rgba(255, 255, 255, 0.2); width: 90%; max-width: 1200px; padding: 30px 40px; border-radius: 10px; color: #fff; backdrop-filter: blur(20px); box-shadow: 0 0 10px rgba(0, 0, 0, 0.2); }
        .page-header { text-align: center; margin-bottom: 30px; }
        .page-header h1 { margin-bottom: 15px; }
        .header-actions { display: flex; justify-content: center; gap: 15px; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 12px 15px; border-bottom: 1px solid rgba(255, 255, 255, 0.2); }
        th { background-color: rgba(0, 0, 0, 0.2); }
        .btn-accion { padding: 5px 10px; margin-right: 5px; border-radius: 5px; text-decoration: none; color: #fff; font-weight: bold; }
        .btn-modificar { background-color: #2980b9; }
        .btn-eliminar { background-color: #c0392b; }
        .btn-registrar { padding: 10px 15px; border-radius: 5px; text-decoration: none; color: #fff; background-color: #27ae60; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container-table">
        
        <div class="page-header">
            <h1>Gestión de Productos</h1>
            <div class="header-actions">
                <a href="productos.php" class="btn-registrar">Registrar Nuevo Producto</a>
                <a href="dashboard.php" class="btn-registrar" style="background-color: #34495e;">🏠 Volver al Menú</a>
            </div>
        </div>

        <?php if ($error): ?>
            <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($productos)): ?>
                        <tr><td colspan="6" style="text-align: center;">No hay productos registrados.</td></tr>
                    <?php else: ?>
                        <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($producto['id_producto']); ?></td>
                                <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                                <td>L. <?php echo htmlspecialchars(number_format($producto['precio'], 2)); ?></td>
                                <td><?php echo htmlspecialchars($producto['cantidad_en_stock']); ?></td>
                                <td><?php echo htmlspecialchars($producto['estado']); ?></td>
                                <td>
                                    <a href="productos.php?id=<?php echo $producto['id_producto']; ?>" class="btn-accion btn-modificar">Modificar</a>
                                    <a href="eliminar_producto.php?id=<?php echo $producto['id_producto']; ?>" class="btn-accion btn-eliminar" onclick="return confirm('¿Estás seguro?');">Eliminar</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>