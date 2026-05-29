<?php
require_once 'config.php';
requireLogin();

$user  = currentUser();
$appId = (int)($_GET['id'] ?? 0);
if (!$appId) { header('Location: ' . APP_URL . '/dashboard.php'); exit; }

$stmt = db()->prepare('SELECT * FROM apps WHERE id = ? AND user_id = ? AND status = ?');
$stmt->execute([$appId, $user['id'], 'generated']);
$app = $stmt->fetch();

if (!$app) {
    http_response_code(404);
    die('App not found or not yet built. <a href="dashboard.php">Return to dashboard</a>');
}

// Determine file path and type (APK takes priority over ZIP)
$apkRel  = $app['apk_path']  ?? null;
$zipRel  = $app['zip_path']  ?? null;
$fileRel = $apkRel ?: $zipRel;

if (!$fileRel) {
    http_response_code(404);
    die('No downloadable file found.');
}

$filePath = ROOT_PATH . '/' . $fileRel;
if (!file_exists($filePath) || !is_readable($filePath)) {
    http_response_code(404);
    die('File not found on disk.');
}

// Path traversal protection
$realFile      = realpath($filePath);
$realGenerated = realpath(GENERATED_PATH);
if (!$realFile || strpos($realFile, $realGenerated) !== 0) {
    http_response_code(403); die('Access denied.');
}

// Log
$logStmt = db()->prepare(
    'INSERT INTO generation_log (user_id, app_id, action, ip_address) VALUES (?, ?, ?, ?)'
);
$logStmt->execute([$user['id'], $appId, 'apk_downloaded', $_SERVER['REMOTE_ADDR'] ?? '']);

// Stream the file
$slug = preg_replace('/[^a-z0-9_\-]/', '_', strtolower($app['app_name']));
$ext  = pathinfo($filePath, PATHINFO_EXTENSION);

$contentType = $ext === 'apk'
    ? 'application/vnd.android.package-archive'
    : 'application/zip';

header('Content-Type: ' . $contentType);
header('Content-Disposition: attachment; filename="' . $slug . '.' . $ext . '"');
header('Content-Length: ' . filesize($filePath));
header('Cache-Control: no-cache, must-revalidate');
if (ob_get_level()) ob_end_clean();
readfile($filePath);
exit;
