<?php
session_start();

// Si no hay sesión, redirige a login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit();
}

$host = 'localhost';
$user = 'adm_webgenerator';
$pass = 'webgenerator2024';
$db = 'webgenerator';
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$idUsuario = $_SESSION['idUsuario'];
$email = $_SESSION['email'];
$message = '';

// ... antes: conexión, verificación de sesión, etc.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['nombre_web'])) {
    $nombre_web = trim($_POST['nombre_web']);
    $dominio = $idUsuario . $nombre_web; // ej: 1000mattprofe

    // Verificar si ya existe ese dominio
    $stmt = $conn->prepare("SELECT idWeb FROM webs WHERE dominio = ?");
    $stmt->bind_param("s", $dominio);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $message = '⚠️ El dominio ya existe.';
    } else {
        // Insertar nuevo registro en BD
        $insert = $conn->prepare("INSERT INTO webs (idUsuario, dominio, fechaCreacion) VALUES (?, ?, NOW())");
        $insert->bind_param("is", $idUsuario, $dominio);
        if ($insert->execute()) {
            // Ejecutar wix.sh con el dominio como parámetro
            $dominio_safe = escapeshellarg($dominio);
            $script_path = __DIR__ . "/wix.sh"; // ruta absoluta del script
            $log_path = "/tmp/wix_" . $dominio . ".log";

            // Verificar que el script exista y sea ejecutable
            if (file_exists($script_path) && is_executable($script_path)) {
                // Ejecutar con bash explícitamente (en segundo plano)
                $command = "bash " . escapeshellarg($script_path) . " $dominio_safe > " . escapeshellarg($log_path) . " 2>&1 &";
                exec($command);
                $message = "✅ Web creada y script wix.sh ejecutado (revisá el log en $log_path).";
            } else {
                $message = "⚠️ No se pudo ejecutar wix.sh (verificá permisos o ubicación).";
            }
        } else {
            $message = '❌ Error al crear la web en la base de datos.';
        }
        $insert->close();
    }
    $stmt->close();
}

// =========================
// LISTAR WEBS
// =========================
if ($email === 'admin@server.com') {
    // El admin ve todas las webs
    $query = "SELECT w.*, u.email FROM webs w JOIN usuarios u ON w.idUsuario = u.idUsuario ORDER BY w.fechaCreacion DESC";
    $result = $conn->query($query);
} else {
    // Usuario normal ve solo las suyas
    $stmt = $conn->prepare("SELECT * FROM webs WHERE idUsuario = ? ORDER BY fechaCreacion DESC");
    $stmt->bind_param("i", $idUsuario);
    $stmt->execute();
    $result = $stmt->get_result();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido a tu panel</title>
</head>
<body>
    <h1>Bienvenido a tu panel</h1>

    <a href="logout.php">Cerrar sesión de <?php echo htmlspecialchars($idUsuario); ?></a>

    <hr>

    <form action="panel.php" method="post">
        <label for="nombre_web">Generar Web de:</label>
        <input type="text" id="nombre_web" name="nombre_web" required>
        <button type="submit">Crear web</button>
    </form>

    <?php if ($message): ?>
        <p><strong><?php echo $message; ?></strong></p>
    <?php endif; ?>

    <hr>

    <h3>Mis webs</h3>
    <?php if ($result && $result->num_rows > 0): ?>
        <ul>
            <?php while ($row = $result->fetch_assoc()): ?>
                <li>
                    <a href="<?php echo htmlspecialchars($row['dominio']); ?>/index.php" target="_blank">
                        <?php echo htmlspecialchars($row['dominio']); ?>
                    </a>
                    &nbsp;|&nbsp;
                    <a href="descargar.php?dominio=<?php echo urlencode($row['dominio']); ?>">Descargar web</a>
                    &nbsp;|&nbsp;
                    <a href="eliminar.php?dominio=<?php echo urlencode($row['dominio']); ?>"
                       onclick="return confirm('¿Seguro que deseas eliminar esta web?');">Eliminar</a>
                    <?php if ($email === 'admin@server.com'): ?>
                        (Usuario: <?php echo htmlspecialchars($row['email']); ?>)
                    <?php endif; ?>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No hay webs registradas.</p>
    <?php endif; ?>
</body>
</html>

