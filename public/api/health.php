<?php

declare(strict_types=1);

// GET api/health.php -> {"status":"ok","commit":"3f2a9c1"}
// Railway and Render put the deployed commit in these variables.

$commit = getenv('RAILWAY_GIT_COMMIT_SHA') ?: getenv('RENDER_GIT_COMMIT') ?: 'local';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
echo json_encode(['status' => 'ok', 'commit' => substr($commit, 0, 7)]);
