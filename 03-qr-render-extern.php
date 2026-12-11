<?php
$url = $_GET['url'] ?? '';
if ($url && !preg_match("~^https?://~i", $url)) {
    $url = "https://" . $url;
}
$urlValida = filter_var($url, FILTER_VALIDATE_URL) ? $url : '';

$qrSrc = '';
if ($urlValida) {
    $endpoint = 'https://' . 'api.qrserver.com' . '/v1/create-qr-code/';
    $qrSrc = $endpoint . '?size=150x150&data=' . urlencode($urlValida);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>QR</title>
</head>
<body>

    <form method="GET">
        <input type="text" name="url" placeholder="https://ejemplo.com" value="<?= htmlspecialchars($url) ?>" required>
        <button type="submit">Generar</button>
    </form>

    <?php if ($qrSrc): ?>
        <br>
        <img src="<?= htmlspecialchars($qrSrc) ?>" alt="Código QR">
    <?php elseif ($url): ?>
        <p>URL no válida.</p>
    <?php endif; ?>

</body>
</html>
