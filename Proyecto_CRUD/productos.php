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
$conn = null;

$error = "";
$exito = "";
$modo_edicion = false;

// Variables para el formulario simplificado
$id_producto = null;
$nombre = '';
$descripcion = '';
$precio = '';
$cantidad_en_stock = '';
$estado = 'Activo';

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // MODO EDICIÓN: Cargar datos del producto
    if (isset($_GET['id'])) {
        $modo_edicion = true;
        $id_producto = $_GET['id'];
        $stmt = $conn->prepare('SELECT * FROM t_productos WHERE id_producto = :id');
        $stmt->execute([':id' => $id_producto]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($producto) {
            $nombre = $producto['nombre'];
            $descripcion = $producto['descripcion'];
            $precio = $producto['precio'];
            $cantidad_en_stock = $producto['cantidad_en_stock'];
            $estado = $producto['estado'];
        }
    }

    // PROCESAR FORMULARIO (POST)
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $id_producto = $_POST['id_producto'] ?? null;
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);
        $precio = $_POST['precio'] ?: 0;
        $cantidad_en_stock = $_POST['cantidad_en_stock'] ?: 0;
        $estado = $_POST['estado'];

        if (empty($nombre)) {
            $error = "El nombre del producto es obligatorio.";
        }

        if (!$error) {
            if ($id_producto) { // MODO ACTUALIZAR
                $sql = 'UPDATE t_productos SET nombre = :nombre, descripcion = :descripcion, precio = :precio, cantidad_en_stock = :cantidad_en_stock, estado = :estado WHERE id_producto = :id_producto';
                $params = [':nombre' => $nombre, ':descripcion' => $descripcion, ':precio' => $precio, ':cantidad_en_stock' => $cantidad_en_stock, ':estado' => $estado, ':id_producto' => $id_producto];
            } else { // MODO CREAR
                $sql = 'INSERT INTO t_productos (nombre, descripcion, precio, cantidad_en_stock, estado) VALUES (:nombre, :descripcion, :precio, :cantidad_en_stock, :estado)';
                $params = [':nombre' => $nombre, ':descripcion' => $descripcion, ':precio' => $precio, ':cantidad_en_stock' => $cantidad_en_stock, ':estado' => $estado];
            }
            
            $stmt = $conn->prepare($sql);
            $stmt->execute($params);
            
            $exito = $id_producto ? "Producto actualizado." : "Producto registrado.";
            header("refresh:2;url=lista_productos.php");
        }
    }
} catch (PDOException $e) {
    $error = "Error de base de datos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title><?php echo $modo_edicion ? 'Modificar' : 'Registrar'; ?> Producto</title>
    <link rel="stylesheet" href="styles.css" />
    <style> 
        .container { max-width: 500px; } 
        .form-links {
            display: flex;
            justify-content: space-between;
            margin-top: 15px;
        }
        .btn-volver {
            color: #fff;
            text-decoration: none;
        }
        .btn-volver:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $modo_edicion ? 'Modificar' : 'Registrar'; ?> Producto</h1>
        <?php if ($error): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
        <?php if ($exito): ?><div id="success-msg"><?php echo htmlspecialchars($exito); ?></div><?php endif; ?>

        <form method="POST" action="productos.php<?php echo $modo_edicion ? '?id='.$_GET['id'] : ''; ?>">
            <?php if ($modo_edicion): ?><input type="hidden" name="id_producto" value="<?php echo htmlspecialchars($id_producto); ?>"><?php endif; ?>
            
            <div class="input-box"><input type="text" name="nombre" placeholder="Nombre del producto" required value="<?php echo htmlspecialchars($nombre); ?>"></div>
            <div class="input-box"><input type="number" step="0.01" name="precio" placeholder="Precio (L.)" value="<?php echo htmlspecialchars($precio); ?>"></div>
            <div class="input-box"><input type="number" name="cantidad_en_stock" placeholder="Cantidad en Stock" value="<?php echo htmlspecialchars($cantidad_en_stock); ?>"></div>
            <div class="input-box input-box-textarea"><textarea name="descripcion" placeholder="Descripción del producto"><?php echo htmlspecialchars($descripcion); ?></textarea></div>
            <div class="input-box">
                <select name="estado">
                    <option value="Activo" <?php if ($estado == 'Activo') echo 'selected'; ?>>Activo</option>
                    <option value="Inactivo" <?php if ($estado == 'Inactivo') echo 'selected'; ?>>Inactivo</option>
                </select>
            </div>

            <button class="btn" type="submit"><?php echo $modo_edicion ? 'Actualizar Producto' : 'Registrar Producto'; ?></button>
            
            <div class="form-links">
                <a href="lista_productos.php" class="btn-volver">← Volver a la lista</a>
                <a href="dashboard.php" class="btn-volver">🏠 Volver al Menú</a>
            </div>
        </form>
    </div>
</body>
</html>