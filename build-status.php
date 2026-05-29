<?php
/**
 * Build status polling endpoint (AJAX)
 * Returns JSON: {"status":"building|done|failed","message":"...","apk_url":"..."}
 */
require_once 'config.php';
requireLogin();

header('Content-Type: application/json');

$user  = currentUser();
$appId = (int)($_GET['app_id'] ?? 0);

if (!$appId) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid app ID']);
    exit;
}

$stmt = db()->prepare('SELECT * FROM apps WHERE id = ? AND user_id = ?');
$stmt->execute([$appId, $user['id']]);
$app = $stmt->fetch();

if (!$app) {
    echo json_encode(['status' => 'error', 'message' => 'App not found']);
    exit;
}

// Check build status file
$buildDir    = GENERATED_PATH . 'build_' . $appId;
$statusFile  = $buildDir . '/status';
$logFile     = $buildDir . '/build.log';

if ($app['status'] === 'generated' && $app['apk_path'] && file_exists(ROOT_PATH . '/' . $app['apk_path'])) {
    echo json_encode([
        'status'   => 'done',
        'apk_url'  => APP_URL . '/download.php?id=' . $appId,
        'message'  => 'APK ready',
    ]);
    exit;
}

if ($app['status'] === 'failed') {
    $log = file_exists($logFile) ? file_get_contents($logFile) : 'No log available';
    echo json_encode(['status' => 'failed', 'message' => 'Build failed', 'log' => $log]);
    exit;
}

if (!file_exists($statusFile)) {
    echo json_encode(['status' => 'building', 'message' => 'Initializing build...']);
    exit;
}

$statusRaw = trim(file_get_contents($statusFile));

if ($statusRaw === 'done') {
    $apkFile = $buildDir . '/output.apk';
    if (file_exists($apkFile)) {
        // Move to permanent location
        $slug    = preg_replace('/[^a-z0-9_\-]/', '_', strtolower($app['app_name']));
        $apkName = $slug . '_' . $appId . '.apk';
        $apkDest = GENERATED_PATH . $apkName;
        rename($apkFile, $apkDest);

        $stmt = db()->prepare('UPDATE apps SET status = ?, apk_path = ? WHERE id = ?');
        $stmt->execute(['generated', 'generated/' . $apkName, $appId]);

        echo json_encode([
            'status'  => 'done',
            'apk_url' => APP_URL . '/download.php?id=' . $appId,
            'message' => 'APK ready!',
        ]);
    } else {
        echo json_encode(['status' => 'failed', 'message' => 'APK file missing after build']);
    }
    exit;
}

if (str_starts_with($statusRaw, 'failed:')) {
    $stmt = db()->prepare('UPDATE apps SET status = ? WHERE id = ?');
    $stmt->execute(['failed', $appId]);

    $log = file_exists($logFile) ? file_get_contents($logFile) : '';
    echo json_encode([
        'status'  => 'failed',
        'message' => substr($statusRaw, 7),
        'log'     => $log,
    ]);
    exit;
}

// Still building — get last log line for progress message
$msg = 'Building APK...';
if (file_exists($logFile)) {
    $lines = array_filter(explode("\n", file_get_contents($logFile)));
    if ($lines) $msg = trim(end($lines));
}

echo json_encode(['status' => 'building', 'message' => $msg]);
