<?php
session_start();

// Si el usuario ya está logueado, redirige a panel.php
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: panel.php");
    exit();
}

// Conexión a la base de datos (ajusta los datos según tu entorno)
$host = 'mattprofe.com.ar';
$user = '10093';
$pass = 'buey.arce.guante';
$db = '10093';
$conn = new mysqli($host, $user, $pass, $db);

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $repeat_password = $_POST['repeat_password'] ?? '';

    // Validar que las contraseñas sean iguales
    if ($password !== $repeat_password) {
        $message = 'Las contraseñas no coinciden.';
    } else {
        // Verificar si el email ya existe
        $stmt = $conn->prepare("SELECT idUsuario FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $message = 'El email ya está registrado.';
        } else {
            // Insertar nuevo usuario con fecha de registro
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $fechaRegistro = date('Y-m-d H:i:s');
            $insert = $conn->prepare("INSERT INTO usuarios (email, password, fechaRegistro) VALUES (?, ?, ?)");
            $insert->bind_param("sss", $email, $hashed_password, $fechaRegistro);
            if ($insert->execute()) {
                $message = 'Registro exitoso. Redirigiendo a login...';
                header("refresh:2;url=login.php");
            } else {
                $message = 'Error al registrar usuario.';
            }
            $insert->close();
        }
        $stmt->close();
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrarte es simple</title>
</head>
<body>
    <?php if ($message): ?>
        <p style="color:red;"><?php echo $message; ?></p>
    <?php endif; ?>
    <form action="" method="post">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Contraseña:</label>
        <input type="password" id="password" name="password" required><br><br>

        <label for="repeat_password">Repetir Contraseña:</label>
        <input type="password" id="repeat_password" name="repeat_password" required><br><br>

        <button type="submit">Registrarse</button>
    </form>
    <a href="login.php">Volver a login</a>
</body>
</html>
