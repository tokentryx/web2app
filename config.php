<?php
/**
 * Web2App AI Lite — Core Configuration
 * Edit values below before uploading. server-setup.sh sets DB_ automatically.
 */

// ─── Database ────────────────────────────────────────────────────────────────
define('DB_HOST', 'localhost');
define('DB_NAME', 'web2app');
define('DB_USER', 'your_db_user');    // auto-set by server-setup.sh
define('DB_PASS', 'your_db_password'); // auto-set by server-setup.sh
define('DB_CHARSET', 'utf8mb4');

// ─── Application ─────────────────────────────────────────────────────────────
define('APP_NAME', 'Web2App AI Lite');
define('APP_URL',  'https://yourdomain.com');  // No trailing slash
define('APP_VERSION', '2.0.0');

// ─── Paths ───────────────────────────────────────────────────────────────────
define('ROOT_PATH',      __DIR__);
define('UPLOAD_PATH',    ROOT_PATH . '/uploads/icons/');
define('GENERATED_PATH', ROOT_PATH . '/generated/');
define('UPLOAD_URL',     APP_URL . '/uploads/icons/');

// ─── Build tool paths (auto-detected, override if needed) ────────────────────
define('JAVAC_BIN',     findBin(['javac']));
define('AAPT2_BIN',     findBin(['aapt2', '/usr/bin/aapt2']));
define('ZIPALIGN_BIN',  findBin(['zipalign', '/usr/bin/zipalign']));
define('APKSIGNER_BIN', findBin(['apksigner', '/usr/bin/apksigner']));
define('DX_BIN',        findBin([
    '/usr/lib/android-sdk/build-tools/debian/dx',
    '/usr/lib/android-sdk/build-tools/29.0.3/dx',
]));
define('ANDROID_JAR',   ROOT_PATH . '/sdk/android.jar');
define('KEYSTORE_FILE', ROOT_PATH . '/keystore/app.keystore');
define('KEYSTORE_PASS', 'web2app123');  // auto-changed by server-setup.sh
define('KEYSTORE_ALIAS','web2app');

// ─── Plans / Limits ──────────────────────────────────────────────────────────
define('FREE_APP_LIMIT', 1);
define('PRO_APP_LIMIT',  9999);

// ─── Stripe (optional) ───────────────────────────────────────────────────────
define('STRIPE_ENABLED',        false);
define('STRIPE_PUBLIC_KEY',     'pk_live_XXXXXXXX');
define('STRIPE_SECRET_KEY',     'sk_live_XXXXXXXX');
define('STRIPE_PRICE_ID',       'price_XXXXXXXX');
define('STRIPE_WEBHOOK_SECRET', 'whsec_XXXXXXXX');

// ─── Session ─────────────────────────────────────────────────────────────────
define('SESSION_LIFETIME', 86400);
define('CSRF_TOKEN_NAME',  '_csrf');

// ════════════════════════════════════════════════════════════════════════════
// Helpers
// ════════════════════════════════════════════════════════════════════════════

function findBin(array $candidates): string {
    foreach ($candidates as $c) {
        if (str_contains($c, '/')) {
            if (is_executable($c)) return $c;
        } else {
            $path = trim(shell_exec('which ' . escapeshellarg($c) . ' 2>/dev/null') ?? '');
            if ($path && is_executable($path)) return $path;
        }
    }
    return '';
}

function buildToolsAvailable(): bool {
    return JAVAC_BIN && AAPT2_BIN && ZIPALIGN_BIN && APKSIGNER_BIN
        && DX_BIN && file_exists(ANDROID_JAR) && file_exists(KEYSTORE_FILE);
}

function buildToolsStatus(): array {
    return [
        'javac'      => ['path' => JAVAC_BIN,     'ok' => (bool)JAVAC_BIN],
        'aapt2'      => ['path' => AAPT2_BIN,     'ok' => (bool)AAPT2_BIN],
        'zipalign'   => ['path' => ZIPALIGN_BIN,  'ok' => (bool)ZIPALIGN_BIN],
        'apksigner'  => ['path' => APKSIGNER_BIN, 'ok' => (bool)APKSIGNER_BIN],
        'dx'         => ['path' => DX_BIN,        'ok' => (bool)DX_BIN],
        'android.jar'=> ['path' => ANDROID_JAR,   'ok' => file_exists(ANDROID_JAR)],
        'keystore'   => ['path' => KEYSTORE_FILE, 'ok' => file_exists(KEYSTORE_FILE)],
    ];
}

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('DB error: ' . $e->getMessage());
            die('Database connection error. Check config.php');
        }
    }
    return $pdo;
}

function startSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_samesite', 'Lax');
        session_set_cookie_params(['lifetime' => SESSION_LIFETIME]);
        session_start();
    }
}

function currentUser(): ?array { startSession(); return $_SESSION['user'] ?? null; }

function requireLogin(): void {
    if (!currentUser()) { header('Location: ' . APP_URL . '/login.php'); exit; }
}

function requireGuest(): void {
    if (currentUser()) { header('Location: ' . APP_URL . '/dashboard.php'); exit; }
}

function csrfToken(): string {
    startSession();
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function verifyCsrf(): void {
    startSession();
    if (!hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', $_POST[CSRF_TOKEN_NAME] ?? '')) {
        http_response_code(403); die('Invalid CSRF token.');
    }
}

function flash(string $type, string $msg): void {
    startSession(); $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function getFlash(): ?array {
    startSession(); $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}

function renderFlash(): string {
    $f = getFlash(); if (!$f) return '';
    $color = $f['type']==='error' ? 'red' : ($f['type']==='success' ? 'emerald' : 'blue');
    $icon  = $f['type']==='error' ? '✕'   : ($f['type']==='success' ? '✓'       : 'ℹ');
    return '<div class="flash flash-'.$color.'"><span class="flash-icon">'.
           $icon.'</span>'.htmlspecialchars($f['msg'], ENT_QUOTES, 'UTF-8').'</div>';
}

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
function redirect(string $url): never { header('Location: '.$url); exit; }

function userAppCount(int $userId): int {
    $s = db()->prepare('SELECT COUNT(*) FROM apps WHERE user_id = ?');
    $s->execute([$userId]);
    return (int)$s->fetchColumn();
}

function canCreateApp(array $user): bool {
    $limit = $user['plan'] === 'pro' ? PRO_APP_LIMIT : FREE_APP_LIMIT;
    return userAppCount((int)$user['id']) < $limit;
}
