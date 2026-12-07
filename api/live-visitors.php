<?php
// API - Live Visitors Heartbeat
header('Content-Type: application/json');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/live_announcement.php';

$count = track_and_count_live_visitors($pdo);

echo json_encode([
    'success' => true,
    'count' => $count,
    'text' => format_live_testers_text($count),
]);
