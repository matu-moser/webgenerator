<?php
// Debug: registrar en un log para investigar
function dbg($msg) {
    file_put_contents('/tmp/descargar_debug.log', date('[Y-m-d H:i:s] ') . $msg . PHP_EOL, FILE_APPEND);
}

// Forzar que no haya timeout
set_time_limit(0);
ini_set('display_errors', 1);
error_reporting(E_ALL);

dbg("Inicio descargar.php");

// comprobar parámetro
if (!isset($_GET['dominio'])) {
    dbg("Falta parametro dominio");
    exit('Falta dominio. Probar: descargar.php?dominio=mi_dominio');
}

$dominio = basename($_GET['dominio']);
dbg("Dominio recibido: $dominio");

// rutas absolutas
$baseDir = __DIR__; // carpeta donde está este script
$folder = $baseDir . DIRECTORY_SEPARATOR . $dominio;
$zip = $baseDir . DIRECTORY_SEPARATOR . $dominio . '.zip';

dbg("Folder calculado: $folder");
dbg("Zip calculado: $zip");

// existe carpeta?
if (!is_dir($folder)) {
    dbg("No existe carpeta: $folder");
    exit('No existe la carpeta: ' . htmlspecialchars($folder));
}

// Comprobar que ZipArchive está disponible
if (!class_exists('ZipArchive')) {
    dbg("ZipArchive no disponible");
    exit('ZipArchive no está disponible en este PHP. Habilitá la extensión zip.');
}

// crear zip
$zipFile = new ZipArchive();
if ($zipFile->open($zip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== TRUE) {
    dbg("No se pudo abrir/crear zip: $zip");
    exit('No se pudo crear el archivo ZIP (permisos o ruta).');
}

dbg("Creando contenido del ZIP...");
$files = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($folder, RecursiveDirectoryIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);

foreach ($files as $file) {
    if (!$file->isDir()) {
        $filePath = $file->getRealPath();
        $relativePath = substr($filePath, strlen($folder) + 1);
        $zipFile->addFile($filePath, $relativePath);
        dbg("Añadido: $relativePath");
    }
}

$zipFile->close();
dbg("ZIP creado: $zip");

// Enviar cabeceras y leer archivo en bloques
if (!file_exists($zip)) {
    dbg("Zip no existe despues de crearlo");
    exit('Error: zip no creado.');
}

$filesize = filesize($zip);
dbg("Tamaño zip: $filesize bytes");

// Limpiar buffers para evitar problemas de "headers already sent"
if (ob_get_level()) {
    ob_end_clean();
}

header('Content-Description: File Transfer');
header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . basename($zip) . '"');
header('Content-Transfer-Encoding: binary');
header('Content-Length: ' . $filesize);
header('Cache-Control: must-revalidate');
flush();

// Leer en trozos (evita problemas con archivos grandes)
$chunkSize = 8192;
$handle = fopen($zip, 'rb');
if ($handle === false) {
    dbg("No se pudo abrir zip para lectura");
    exit('No se pudo abrir el ZIP para lectura.');
}

while (!feof($handle)) {
    echo fread($handle, $chunkSize);
    flush();
}
fclose($handle);
dbg("Envio completado");

// borrar zip temporal
@unlink($zip);
dbg("Zip borrado: $zip");
exit;
?>

