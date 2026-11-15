<?php
// WAMP/XAMPP Database Settings
$host = 'localhost';
$dbname = 'medical_clinic';
$username = 'root';
$password = '';  // WAMP default = empty

// Create connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    // Test connection
    $pdo->query("SELECT 1");
    // echo "<!-- ✅ Database Connected Successfully -->";

    // Auto-migration for confirmed_at column if not exists
    try {
        $columnCheck = $pdo->query("SHOW COLUMNS FROM appointments LIKE 'confirmed_at'")->fetch();
        if (!$columnCheck) {
            $pdo->exec("ALTER TABLE appointments ADD COLUMN confirmed_at TIMESTAMP NULL DEFAULT NULL");
        }
    } catch (Exception $e) {
        // Suppress migration errors if table doesn't exist yet
    }

    // Auto-migration for video_calls table if not exists
    try {
        $tableCheck = $pdo->query("SHOW TABLES LIKE 'video_calls'")->fetch();
        if (!$tableCheck) {
            $pdo->exec("CREATE TABLE IF NOT EXISTS `video_calls` (
                `id` INT NOT NULL AUTO_INCREMENT,
                `doctor_id` INT NOT NULL,
                `patient_name` VARCHAR(255) NOT NULL,
                `patient_phone` VARCHAR(20) NOT NULL,
                `room_name` VARCHAR(255) NOT NULL,
                `status` ENUM('ringing', 'accepted', 'rejected', 'ended') NOT NULL DEFAULT 'ringing',
                `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
                `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`id`)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }
    } catch (Exception $e) {
        // Suppress migration errors
    }

    // Auto-cleanup confirmed appointments older than 24 hours
    try {
        $pdo->exec("DELETE FROM appointments WHERE status = 'Confirmed' AND confirmed_at IS NOT NULL AND confirmed_at < NOW() - INTERVAL 24 HOUR");
    } catch (Exception $e) {
        // Suppress cleanup errors
    }
} catch(PDOException $e) {
    // Detailed error for debugging
    die("
    <div style='padding: 2rem; background: #ffebee; color: #c62828; border-radius: 10px; margin: 2rem; text-align: center;'>
        <h2>❌ Database Connection Failed</h2>
        <p><strong>Error:</strong> " . htmlspecialchars($e->getMessage()) . "</p>
        <hr>
        <h3>🔧 Quick Fix:</h3>
        <ol>
            <li><a href='http://localhost/phpmyadmin' style='color: #1976d2;'>Create 'medical_clinic' database</a></li>
            <li>Run the SQL tables (see instructions)</li>
            <li>WAMP/XAMPP → Apache + MySQL GREEN?</li>
        </ol>
    </div>");
}
?>