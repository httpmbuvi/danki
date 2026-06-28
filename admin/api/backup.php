<?php
require_once '../includes/auth.php';
requireRole(['superadmin', 'admin']);
require_once '../includes/db.php';

// Backup Script (Simple Implementation using mysqldump)
// In production, this might need exec() with mysqldump, or a native PHP exporter.
// Here we provide a simple structure for it.

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['csrf_token']) && verifyCSRFToken($_POST['csrf_token'])) {
    
    $backupFile = '../uploads/backups/backup_' . date('Y-m-d_H-i-s') . '.sql';
    
    // Ensure backup dir exists
    if (!is_dir('../uploads/backups')) {
        mkdir('../uploads/backups', 0755, true);
    }
    
    // Because executing `mysqldump` relies on server configuration,
    // we use a simplified manual dump for standard shared hosting compatibility.
    try {
        $tables = [];
        $stmt = $pdo->query("SHOW TABLES");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }
        
        $sql = "-- Dankit-Pro DB Backup\n-- Date: " . date('Y-m-d H:i:s') . "\n\n";
        
        foreach ($tables as $table) {
            $stmt = $pdo->query("SELECT * FROM `$table`");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $stmt = $pdo->query("SHOW CREATE TABLE `$table`");
            $createTable = $stmt->fetch(PDO::FETCH_NUM);
            
            $sql .= "DROP TABLE IF EXISTS `$table`;\n";
            $sql .= $createTable[1] . ";\n\n";
            
            foreach ($rows as $row) {
                $cols = array_keys($row);
                $vals = array_map(function($val) use ($pdo) {
                    if ($val === null) return 'NULL';
                    return $pdo->quote($val);
                }, array_values($row));
                
                $sql .= "INSERT INTO `$table` (`" . implode("`, `", $cols) . "`) VALUES (" . implode(", ", $vals) . ");\n";
            }
            $sql .= "\n";
        }
        
        file_put_contents($backupFile, $sql);
        
        echo json_encode(['success' => true, 'message' => 'Backup created successfully!', 'file' => basename($backupFile)]);
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Backup failed: ' . $e->getMessage()]);
    }
}
?>
