<?php
// Simple front to the public front-controller.
// This file allows the project to be placed directly in Apache's site folder
// while keeping the real public entrypoint in /public/index.php.

// In development you can leave this as-is. For production it's better to
// point your virtual host DocumentRoot to the `public/` directory.

require_once __DIR__ . '/public/index.php';
