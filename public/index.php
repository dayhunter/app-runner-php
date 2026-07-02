<?php

declare(strict_types=1);

/**
 * App Runner PHP - Application Entry Point
 *
 * A simple PHP application deployed on AWS App Runner.
 */

$appName = 'App Runner PHP';
$appVersion = '1.0.0';
$phpVersion = phpversion();
$serverSoftware = $_SERVER['SERVER_SOFTWARE'] ?? 'CLI';
$requestTime = date('Y-m-d H:i:s');

// Health check endpoint
if (isset($_SERVER['REQUEST_URI']) && $_SERVER['REQUEST_URI'] === '/health') {
    header('Content-Type: application/json');
    echo json_encode([
        'status' => 'healthy',
        'app' => $appName,
        'version' => $appVersion,
        'php_version' => $phpVersion,
        'timestamp' => $requestTime,
    ]);
    exit;
}

// PHP info endpoint (disable in production)
if (isset($_SERVER['REQUEST_URI']) && $_SERVER['REQUEST_URI'] === '/info') {
    phpinfo();
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($appName) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
        }
        h1 {
            color: #333;
            font-size: 2rem;
            margin-bottom: 8px;
        }
        .version {
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 24px;
        }
        .info {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 16px;
            margin-bottom: 16px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: #666; font-weight: 500; }
        .info-value { color: #333; font-family: monospace; }
        .badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .endpoints {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #eee;
        }
        .endpoints h3 { color: #555; margin-bottom: 12px; }
        .endpoint {
            display: block;
            color: #667eea;
            text-decoration: none;
            padding: 6px 0;
            font-family: monospace;
        }
        .endpoint:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1><?= htmlspecialchars($appName) ?></h1>
        <p class="version">v<?= htmlspecialchars($appVersion) ?> <span class="badge">Running</span></p>

        <div class="info">
            <div class="info-row">
                <span class="info-label">PHP Version</span>
                <span class="info-value"><?= htmlspecialchars($phpVersion) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Server</span>
                <span class="info-value"><?= htmlspecialchars($serverSoftware) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Time</span>
                <span class="info-value"><?= htmlspecialchars($requestTime) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Port</span>
                <span class="info-value"><?= htmlspecialchars($_SERVER['SERVER_PORT'] ?? '8080') ?></span>
            </div>
        </div>

        <div class="endpoints">
            <h3>Available Endpoints</h3>
            <a class="endpoint" href="/">/</a> &mdash; This page<br>
            <a class="endpoint" href="/health">/health</a> &mdash; Health check (JSON)<br>
            <a class="endpoint" href="/info">/info</a> &mdash; PHP info
        </div>
    </div>
</body>
</html>
