<?php
require 'db.php';

try {
    $sql = file_get_contents('schema.sql');
    $pdo->exec($sql);
    
    // Hash password for admin
    $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
    
    // Check if admin exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin'");
    $stmt->execute();
    if ($stmt->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES ('admin', ?, 'admin')");
        $stmt->execute([$adminPassword]);
        echo "Admin user created successfully (admin/admin123).\n";
    }
    
    // Insert some default settings if empty
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM settings");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $defaultSettings = [
            ['site_name', 'Dankit-Pro'],
            ['site_email', 'info@dankit-pro.com'],
            ['site_phone', '+1234567890'],
            ['office_hours', 'Mon - Fri, 9am - 5pm'],
            ['facebook_url', 'https://facebook.com/dankitpro'],
            ['instagram_url', 'https://instagram.com/dankitpro'],
            ['linkedin_url', 'https://linkedin.com/company/dankitpro'],
            ['twitter_url', 'https://twitter.com/dankitpro'],
            ['mission', 'To deliver the best digital solutions.'],
            ['vision', 'To become the leading digital agency in the world.'],
            ['about_text', 'Dankit-Pro is a premium digital agency...']
        ];
        
        $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?)");
        foreach ($defaultSettings as $setting) {
            $stmt->execute($setting);
        }
    }
    
    echo "Database schema initialized successfully.";
} catch (PDOException $e) {
    die("Error initializing database: " . $e->getMessage());
}
?>
