<?php

// Ensure writable directories exist in /tmp for Vercel's read-only filesystem
$tmpDirs = [
    '/tmp/storage/app/public/scans',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/framework/views',
    '/tmp/storage/logs',
];

foreach ($tmpDirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
}

// Forward Vercel requests to Laravel's standard front controller
require __DIR__.'/../public/index.php';
