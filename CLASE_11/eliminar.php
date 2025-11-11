<?php
session_start();
if (!isset($_GET['dominio'])) exit('Falta dominio');

$dominio = basename($_GET['dominio']);
$folder = __DIR__ . "/$dominio";

// Conexión a DB
$host = 'mattprofe.com.ar';
$user = '10093';
$pass = 'buey.arce.guante';
$db = '10093';
$conn = new mysqli($host, $user, $pass, $db);

// Elimina registro
$stmt = $conn->prepare("DELETE FROM webs WHERE dominio = ?");
$stmt->bind_param("s", $dominio);
$stmt->execute();
$stmt->close();
$conn->close();

// Elimina carpeta física
function eliminarCarpeta($dir) {
    if (!is_dir($dir)) return;
    foreach (scandir($dir) as $item) {
        if ($item == '.' || $item == '..') continue;
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        if (is_dir($path)) eliminarCarpeta($path);
        else unlink($path);
    }
    rmdir($dir);
}
eliminarCarpeta($folder);

header("Location: panel.php");
exit();
?>
