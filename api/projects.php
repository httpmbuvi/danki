<?php
require_once '../includes/db.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $category = isset($_GET['category']) ? $_GET['category'] : null;
        
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
            $stmt->execute([$id]);
            $project = $stmt->fetch();
            
            if ($project) {
                // Get media
                $mStmt = $pdo->prepare("SELECT * FROM project_media WHERE project_id = ?");
                $mStmt->execute([$id]);
                $project['media'] = $mStmt->fetchAll();
                
                echo json_encode(['success' => true, 'data' => $project]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Project not found']);
            }
        } else {
            $sql = "SELECT p.*, (SELECT file_path FROM project_media pm WHERE pm.project_id = p.id LIMIT 1) as thumbnail FROM projects p";
            $params = [];
            if ($category) {
                $sql .= " WHERE p.category = ?";
                $params[] = $category;
            }
            $sql .= " ORDER BY p.created_at DESC";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $projects = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'data' => $projects]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Server error']);
    }
}
?>
