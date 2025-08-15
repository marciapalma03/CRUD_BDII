<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
if (!isset($_GET['id'])) {
    header('Location: lista_productos.php');
    exit();
}

$id_producto = $_GET['id'];

$host = "localhost";
$dbname = "postgres";
$user = "postgres";
$pass = "admin321";

try {
    $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $conn->prepare('DELETE FROM t_productos WHERE id_producto = :id');
    $stmt->bindParam(':id', $id_producto);
    $stmt->execute();

    header('Location: lista_productos.php');
    exit();

} catch (PDOException $e) {
    die("Error al eliminar el producto: " . $e->getMessage());
}
?>