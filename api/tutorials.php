<?php
require_once '../includes/db.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $category = isset($_GET['category']) ? $_GET['category'] : null;
        $search = isset($_GET['search']) ? $_GET['search'] : null;
        
        if ($id) {
            $stmt = $pdo->prepare("SELECT * FROM tutorials WHERE id = ?");
            $stmt->execute([$id]);
            $tutorial = $stmt->fetch();
            
            if ($tutorial) {
                echo json_encode(['success' => true, 'data' => $tutorial]);
            } else {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Tutorial not found']);
            }
        } else {
            $sql = "SELECT * FROM tutorials WHERE 1=1";
            $params = [];
            
            if ($category) {
                $sql .= " AND category = ?";
                $params[] = $category;
            }
            if ($search) {
                $sql .= " AND (title LIKE ? OR content LIKE ?)";
                $params[] = "%$search%";
                $params[] = "%$search%";
            }
            $sql .= " ORDER BY created_at DESC";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute($params);
            $tutorials = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'data' => $tutorials]);
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Server error']);
    }
}
?>
