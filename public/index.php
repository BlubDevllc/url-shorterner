<?php
require_once '../src/bootstrap.php';
require_once '../src/UrlShortener.php';

$shortener = new UrlShortener($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['url'])) {
    $longUrl = trim($_POST['url']);
    $shortCode = $shortener->shorten($longUrl);
    $shortUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['SCRIPT_NAME']) . '/' . $shortCode;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortener</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>URL Shortener 🔗</h1>
        <form method="post">
            <input type="url" name="url" placeholder="Paste your long URL here..." required>
            <button type="submit">Shorten</button>
        </form>
        <?php if (isset($shortUrl)): ?>
            <div class="result">
                <label>Short URL:</label>
                <input type="text" value="<?php echo htmlspecialchars($shortUrl); ?>" readonly onclick="this.select();">
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
