<?php
// Incluimos la librería descargada en el servidor
require_once 'vendor/phpqrcode/qrlib.php';

$url = $_GET['url'] ?? '';
if ($url && !preg_match("~^https?://~i", $url)) {
    $url = "https://" . $url;
}
$urlValida = filter_var($url, FILTER_VALIDATE_URL) ? $url : '';

$qrBase64 = '';
if ($urlValida) {
    // Capturamos la salida binaria de la imagen en el búfer de PHP
    ob_start();
    QRcode::png($urlValida, null, QR_ECLEVEL_L, 5);
    $imagenBinaria = ob_get_clean();

    // Convertimos la imagen a Base64 para incrustarla en el HTML
    $qrBase64 = 'data:image/png;base64,' . base64_encode($imagenBinaria);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>QR en Servidor</title>
</head>
<body>

    <form method="GET">
        <input type="text" name="url" placeholder="https://ejemplo.com" value="<?= htmlspecialchars($url) ?>" required>
        <button type="submit">Generar</button>
    </form>

    <?php if ($qrBase64): ?>
        <br>
        <img src="<?= $qrBase64 ?>" alt="Código QR">
    <?php elseif ($url): ?>
        <p>URL no válida.</p>
    <?php endif; ?>

</body>
</html>
