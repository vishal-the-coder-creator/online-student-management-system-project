<?php
require_once 'config.php';

$conn = getDBConnection();

echo "Updating database schema...\n";

// Add missing columns to classes table
$alter_queries = [
    "ALTER TABLE classes ADD COLUMN class_code VARCHAR(20) UNIQUE AFTER class_name",
    "ALTER TABLE classes ADD COLUMN room VARCHAR(50) AFTER schedule",
    "ALTER TABLE classes ADD COLUMN capacity INT DEFAULT 30 AFTER room"
];

foreach ($alter_queries as $query) {
    try {
        $conn->query($query);
        echo "✓ Executed: " . substr($query, 0, 50) . "...\n";
    } catch (Exception $e) {
        // Column might already exist, ignore error
        echo "⚠ Skipped (might already exist): " . substr($query, 0, 50) . "...\n";
    }
}

// Update existing classes to have class_code if they don't have one
try {
    $result = $conn->query("SELECT id, class_name FROM classes WHERE class_code IS NULL OR class_code = ''");
    if ($result->num_rows > 0) {
        while ($class = $result->fetch_assoc()) {
            $class_code = str_replace(' ', '-', $class['class_name']);
            $conn->query("UPDATE classes SET class_code = '$class_code' WHERE id = " . $class['id']);
        }
        echo "✓ Updated class codes for existing classes\n";
    }
} catch (Exception $e) {
    echo "⚠ Could not update class codes: " . $e->getMessage() . "\n";
}

echo "Database schema update completed!\n";
?>