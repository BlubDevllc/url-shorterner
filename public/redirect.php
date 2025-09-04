<?php
require_once '../src/bootstrap.php';
require_once '../src/UrlShortener.php';

$shortener = new UrlShortener($pdo);
$code = $_GET['code'] ?? '';
$longUrl = $shortener->getLongUrl($code);
if ($longUrl) {
    header("Location: $longUrl", true, 301);
    exit;
} else {
    http_response_code(404);
    echo "<h2>URL not found.</h2>";
}
