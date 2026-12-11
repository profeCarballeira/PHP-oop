<?php
$url = $_GET['url'] ?? '';
if ($url && !preg_match("~^https?://~i", $url)) {
    $url = "https://" . $url;
}
$urlValida = filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>QR</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>

    <form method="GET">
        <input type="text" name="url" placeholder="https://ejemplo.com" value="<?= htmlspecialchars($url) ?>" required>
        <button type="submit">Generar</button>
    </form>

    <?php if ($urlValida): ?>
        <br>
        <div id="qrcode"></div>
        <script>
            new QRCode(document.getElementById("qrcode"), <?= json_encode($urlValida) ?>);
        </script>
    <?php elseif ($url): ?>
        <p>URL no válida.</p>
    <?php endif; ?>

</body>
</html>
