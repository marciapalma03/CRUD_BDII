<?php
$error = "";
$exito = "";
$campoError = "";

// Inicializar variables para mantener los valores en el formulario
$usuario = $nombre = $password = $direccion = $rol = $telefono = $genero = $estado = $correo = $observaciones = $fecha_nacimiento = $departamento = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST["usuario"] ?? "");
    $nombre = trim($_POST["nombre"] ?? "");
    $password = $_POST["password"] ?? "";
    $direccion = trim($_POST["direccion"] ?? "");
    $rol = trim($_POST["rol"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $genero = $_POST["genero"] ?? "";
    $estado = $_POST["estado"] ?? "Activo";
    $correo = trim($_POST["correo"] ?? "");
    $observaciones = trim($_POST["observaciones"] ?? "");
    $fecha_nacimiento = $_POST["fecha_nacimiento"] ?: null;
    $departamento = trim($_POST["departamento"] ?? "");

    // Validaciones
    if (empty($usuario)) { $error = "El nombre de usuario es obligatorio."; $campoError = "usuario"; }
    if (empty($nombre) && !$error) { $error = "El nombre completo es obligatorio."; $campoError = "nombre"; }
    if (empty($password) && !$error) { $error = "La contraseña es obligatoria."; $campoError = "password"; }
    if (empty($correo) && !$error) { $error = "El correo electrónico es obligatorio."; $campoError = "correo";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL) && !$error) { $error = "El correo electrónico no es válido."; $campoError = "correo"; }
    if (!empty($telefono) && !$error) { if (!preg_match('/^\d{4}-\d{4}$/', $telefono)) { $error = "El número de teléfono debe tener el formato 9999-9999."; $campoError = "telefono"; } }
    if (empty($genero) && !$error) { $error = "Debes seleccionar un género."; $campoError = "genero"; }

    if (!$error) {
        $host = "localhost";
        $dbname = "postgres";
        $user = "postgres";
        $pass = "admin321";

        try {
            $conn = new PDO("pgsql:host=$host;dbname=$dbname", $user, $pass);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare('SELECT 1 FROM t_usuarios WHERE usuario = :usuario');
            $stmt->bindParam(":usuario", $usuario);
            $stmt->execute();

            if ($stmt->fetch()) {
                $error = "El nombre de usuario ya está registrado.";
                $campoError = "usuario";
            } else {
                
                $stmt = $conn->prepare('INSERT INTO t_usuarios 
                    (usuario, nombre, password, direccion, rol, telefono, genero, estado, correo, observaciones, fecha_nacimiento, departamento)
                    VALUES (:usuario, :nombre, :password, :direccion, :rol, :telefono, :genero, :estado, :correo, :observaciones, :fecha_nacimiento, :departamento)');

                // Los bindParam se mantienen igual
                $stmt->bindParam(":usuario", $usuario);
                $stmt->bindParam(":nombre", $nombre);
                $stmt->bindParam(":password", $password);
                $stmt->bindParam(":direccion", $direccion);
                $stmt->bindParam(":rol", $rol);
                $stmt->bindParam(":telefono", $telefono);
                $stmt->bindParam(":genero", $genero);
                $stmt->bindParam(":estado", $estado);
                $stmt->bindParam(":correo", $correo);
                $stmt->bindParam(":observaciones", $observaciones);
                $stmt->bindParam(":fecha_nacimiento", $fecha_nacimiento);
                $stmt->bindParam(":departamento", $departamento);

                $stmt->execute();

                $exito = "Usuario registrado correctamente.";
                // Limpiar campos
                $usuario = $nombre = $password = $direccion = $rol = $telefono = $genero = $estado = $correo = $observaciones = $fecha_nacimiento = $departamento = "";
            }
        } catch (PDOException $e) {
            $error = "Error al registrar: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Registro de Usuario</title>
    <link rel="stylesheet" href="styles.css" />
    <style>
        .input-error { border-color: #ff4d4d !important; box-shadow: 0 0 6px #ff4d4d; }
        .input-error-msg { color: #ff4d4d; font-size: 13px; margin-top: -15px; margin-bottom: 10px; font-weight: 600; text-align: left; padding-left: 20px;}
        form { gap: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Registro</h1>

        <?php if ($exito): ?><div id="success-msg"><?php echo htmlspecialchars($exito); ?></div><?php endif; ?>
        <?php if ($error && $campoError === ""): ?><div class="error-box"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <form method="POST" action="registro.php" novalidate>
            <div class="input-box <?php if ($campoError === 'usuario') echo 'input-error'; ?>">
                <input type="text" name="usuario" placeholder="Nombre de usuario" required value="<?php echo htmlspecialchars($usuario ?? ''); ?>" />
            </div>
            <?php if ($campoError === "usuario"): ?><div class="input-error-msg"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <div class="input-box <?php if ($campoError === 'nombre') echo 'input-error'; ?>">
                <input type="text" name="nombre" placeholder="Nombre completo" required value="<?php echo htmlspecialchars($nombre ?? ''); ?>" />
            </div>
            <?php if ($campoError === "nombre"): ?><div class="input-error-msg"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            
            <div class="input-box <?php if ($campoError === 'password') echo 'input-error'; ?>">
                <input type="password" name="password" placeholder="Contraseña" required value="" />
            </div>
            <?php if ($campoError === "password"): ?><div class="input-error-msg"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <div class="input-box <?php if ($campoError === 'correo') echo 'input-error'; ?>">
                <input type="email" name="correo" placeholder="Correo electrónico" required value="<?php echo htmlspecialchars($correo ?? ''); ?>" />
            </div>
            <?php if ($campoError === "correo"): ?><div class="input-error-msg"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <div class="input-box <?php if ($campoError === 'telefono') echo 'input-error'; ?>">
                <input type="text" name="telefono" placeholder="Teléfono" maxlength="9" autocomplete="off" value="<?php echo htmlspecialchars($telefono ?? ''); ?>" />
            </div>
            <?php if ($campoError === "telefono"): ?><div class="input-error-msg"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

            <div class="input-box"><input type="text" name="direccion" placeholder="Dirección" value="<?php echo htmlspecialchars($direccion ?? ''); ?>" /></div>
            <div class="input-box"><input type="text" name="departamento" placeholder="Departamento" value="<?php echo htmlspecialchars($departamento ?? ''); ?>" /></div>
            <div class="input-box <?php if ($campoError === 'genero') echo 'input-error'; ?>">
                <select name="genero" required>
                    <option value="">Seleccionar género</option>
                    <option value="M" <?php if (($genero ?? '') === 'M') echo 'selected'; ?>>Masculino</option>
                    <option value="F" <?php if (($genero ?? '') === 'F') echo 'selected'; ?>>Femenino</option>
                </select>
            </div>
            <?php if ($campoError === "genero"): ?><div class="input-error-msg"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
            <div class="input-box"><select name="estado"><option value="Activo" <?php if (($estado ?? '') === 'Activo') echo 'selected'; ?>>Activo</option><option value="Inactivo" <?php if (($estado ?? '') === 'Inactivo') echo 'selected'; ?>>Inactivo</option></select></div>
            <div class="fecha-box"><label for="fecha_nacimiento">Nacimiento</label><input type="date" id="fecha_nacimiento" name="fecha_nacimiento" value="<?php echo htmlspecialchars($fecha_nacimiento ?? ''); ?>" /></div>
            <div class="input-box"><input type="text" name="rol" placeholder="Rol del usuario" value="<?php echo htmlspecialchars($rol ?? ''); ?>" /></div>
            <div class="input-box"><input type="text" name="observaciones" placeholder="Observaciones" value="<?php echo htmlspecialchars($observaciones ?? ''); ?>" /></div>
            <button class="btn" type="submit">Registrar</button>
            <p class="registrar-link">¿Ya tienes cuenta? <a href="login.php">Inicia sesión</a></p>
        </form>
    </div>

    <script>
        // Script para auto-enfocar el campo con error
        document.addEventListener("DOMContentLoaded", function() {
            const campoError = "<?php echo $campoError; ?>";
            if (campoError) {
                const campo = document.querySelector(`[name="${campoError}"]`);
                if (campo) campo.focus();
            }
        });
        // Script para formatear el teléfono
        document.addEventListener('DOMContentLoaded', () => {
            const telefonoInput = document.querySelector('input[name="telefono"]');
            telefonoInput.addEventListener('input', () => {
                let digits = telefonoInput.value.replace(/\D/g, '').substring(0, 8);
                telefonoInput.value = digits.length > 4 ? digits.substring(0, 4) + '-' + digits.substring(4) : digits;
            });
        });
    </script>
</body>
</html>