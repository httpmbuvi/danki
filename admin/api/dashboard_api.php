<?php
session_start();
require_once '../../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? 'stats';

if ($action === 'stats') {
    $stats = [
        'projects' => $pdo->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
        'videos' => $pdo->query("SELECT COUNT(*) FROM videos")->fetchColumn(),
        'tutorials' => $pdo->query("SELECT COUNT(*) FROM tutorials")->fetchColumn(),
        'clients' => $pdo->query("SELECT COUNT(*) FROM testimonials")->fetchColumn(),
        'messages' => $pdo->query("SELECT COUNT(*) FROM messages WHERE status='unread'")->fetchColumn(),
        'media_size' => $pdo->query("SELECT SUM(file_size) FROM media_library")->fetchColumn() ?? 0
    ];
    $stats['mediaMB'] = round($stats['media_size'] / 1048576, 2);

    $logins = $pdo->query("SELECT l.*, u.username FROM login_history l JOIN users u ON l.user_id = u.id ORDER BY login_time DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        'stats' => $stats,
        'recent_logins' => $logins
    ]);
}
?>
