<?php
session_start();
require_once '../../includes/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'list') {
    $projects = $pdo->query("SELECT * FROM projects ORDER BY sort_order ASC, created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['data' => $projects]);
    exit;
}

if ($action === 'delete' && isset($_GET['id'])) {
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    echo json_encode(['success' => true]);
    exit;
}

if ($action === 'add' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $category = $_POST['category'] ?? '';
    $short_description = $_POST['short_description'] ?? '';
    $status = $_POST['status'] ?? 'published';
    $featured = isset($_POST['featured']) && $_POST['featured'] == 'true' ? 1 : 0;
    
    // We expect an array of media file paths from the form (if any)
    $mediaStr = $_POST['media_paths'] ?? ''; 
    $media = $mediaStr ? explode(',', $mediaStr) : [];
    
    $thumbnail = $media[0] ?? '';

    $stmt = $pdo->prepare("INSERT INTO projects (title, category, short_description, status, featured, thumbnail) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$title, $category, $short_description, $status, $featured, $thumbnail]);
    $pid = $pdo->lastInsertId();
    
    if (!empty($media)) {
        $mStmt = $pdo->prepare("INSERT INTO project_media (project_id, file_path, media_type) VALUES (?, ?, ?)");
        foreach($media as $mPath) {
            $type = (preg_match('/\.(mp4|mov|avi|webm)$/i', $mPath)) ? 'video' : 'image';
            $mStmt->execute([$pid, $mPath, $type]);
        }
    }
    
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Invalid action']);
?>
