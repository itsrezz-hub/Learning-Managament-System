<?php
// Root Entrypoint Adapter untuk Cloud & Shared Web Hosting (InfinityFree, cPanel, DirectAdmin)
if (file_exists(__DIR__ . '/public/index.php')) {
    require_once __DIR__ . '/public/index.php';
}
