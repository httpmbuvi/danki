<?php
require_once '../../includes/auth.php';
requireLogin();
require_once '../../includes/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Invalid method']);
    exit;
}

if (!empty($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Validate extensions
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_images = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
    $allowed_videos = ['mp4', 'mov', 'webm', 'avi'];
    $allowed_docs = ['pdf', 'doc', 'docx'];
    
    $type = 'unknown';
    if(in_array($ext, $allowed_images)) $type = 'image';
    else if(in_array($ext, $allowed_videos)) $type = 'video';
    else if(in_array($ext, $allowed_docs)) $type = 'document';
    
    if($type === 'unknown') {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid file type']);
        exit;
    }
    
    // Directory based on type
    $dir = '../../uploads/images/';
    if($type === 'video') $dir = '../../uploads/videos/';
    if($type === 'document') $dir = '../../uploads/pdfs/';
    
    $filename = time() . '_' . uniqid() . '.' . $ext;
    $targetPath = $dir . $filename;
    
    // Simple compression for images using GD (if not SVG or WebP which are already compressed/vector)
    if($type === 'image' && in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $source = imagecreatefromstring(file_get_contents($file['tmp_name']));
        if($source !== false) {
            if($ext === 'png') {
                imagepng($source, $targetPath, 8); // Compression level 0-9
            } else {
                imagejpeg($source, $targetPath, 80); // Quality 0-100
            }
            imagedestroy($source);
        } else {
            move_uploaded_file($file['tmp_name'], $targetPath);
        }
    } else {
        move_uploaded_file($file['tmp_name'], $targetPath);
    }
    
    // Insert into media library
    $dbPath = 'uploads/' . basename($dir) . '/' . $filename;
    $stmt = $pdo->prepare("INSERT INTO media_library (file_name, file_path, file_type, file_size, uploaded_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([
        $file['name'],
        $dbPath,
        $type,
        filesize($targetPath),
        $_SESSION['user_id']
    ]);
    
    echo json_encode([
        'success' => true,
        'file_path' => $dbPath,
        'type' => $type
    ]);
} else {
    http_response_code(400);
    echo json_encode(['error' => 'No file uploaded']);
}
?>
