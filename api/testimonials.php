<?php
require_once '../includes/db.php';
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->query("SELECT * FROM testimonials ORDER BY rating DESC, created_at DESC");
        $testimonials = $stmt->fetchAll();
        echo json_encode(['success' => true, 'data' => $testimonials]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Server error']);
    }
}
?>
