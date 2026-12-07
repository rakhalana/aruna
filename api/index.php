<?php

$isDebug = filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN);

ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('display_startup_errors', $isDebug ? '1' : '0');
error_reporting($isDebug ? E_ALL : (E_ALL & ~E_DEPRECATED & ~E_STRICT));

// Prepare writable temporary storage directories for Vercel Serverless
$storagePath = '/tmp/storage';
$requiredDirs = [
    $storagePath . '/framework/cache/data',
    $storagePath . '/framework/sessions',
    $storagePath . '/framework/views',
    $storagePath . '/logs',
];

foreach ($requiredDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}

$serverlessEnv = [
    'APP_STORAGE' => $storagePath,
    'VIEW_COMPILED_PATH' => $storagePath . '/framework/views',
    'SESSION_DRIVER' => getenv('SESSION_DRIVER') ?: 'cookie',
    'SESSION_DOMAIN' => '',
    'SESSION_SECURE_COOKIE' => 'true',
];

foreach ($serverlessEnv as $key => $value) {
    $_ENV[$key] = $value === '' ? null : $value;
    $_SERVER[$key] = $value === '' ? null : $value;
    putenv("{$key}={$value}");
}

// Forward Vercel requests to Laravel public front controller
try {
    require __DIR__ . '/../public/index.php';
} catch (\Throwable $e) {
    http_response_code(500);

    if ($isDebug) {
        echo '<h1>Application Error</h1>';
        echo '<pre>' . htmlspecialchars($e->getMessage() . "\n\n" . $e->getTraceAsString(), ENT_QUOTES, 'UTF-8') . '</pre>';
    } else {
        error_log('[Vercel PHP Fatal] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        echo '<h1>500 - Terjadi Gangguan Sistem</h1><p>Silakan coba kembali beberapa saat lagi atau hubungi Administrator Dinas.</p>';
    }
}
