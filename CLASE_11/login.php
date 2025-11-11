<?php
session_start();

// Si el usuario ya está logueado, redirige a panel.php
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header("Location: panel.php");
    exit();
}

// Conexión a la base de datos
$host = 'mattprofe.com.ar';
$user = '10093';
$pass = 'buey.arce.guante';
$db = '10093';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Consulta segura para obtener el usuario
    $stmt = $conn->prepare("SELECT idUsuario, email, password FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Si existe el usuario
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verifica el hash con password_verify()
        if (password_verify($password, $user['password'])) {
            $_SESSION['logged_in'] = true;
            $_SESSION['idUsuario'] = $user['idUsuario'];
            $_SESSION['email'] = $user['email'];

            header("Location: panel.php");
            exit();
        } else {
            $error = 'Contraseña incorrecta.';
        }
    } else {
        $error = 'No existe una cuenta con ese email.';
    }

    $stmt->close();
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>webgenerator Matias Moser</title>
</head>
<body>
    <h1>webgenerator Matias Moser</h1>

    <?php if ($error): ?>
        <p style="color:red;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form action="" method="post">
        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="password">Contraseña:</label><br>
        <input type="password" id="password" name="password" required><br><br>

        <a href="register.php">Registrarse</a><br><br>

        <button type="submit">Ingresar</button>
    </form>
</body>
</html>

