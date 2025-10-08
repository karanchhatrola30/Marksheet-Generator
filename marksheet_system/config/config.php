<?php
 $host = 'localhost';
 $dbname = 'marksheet_system';
 $username = 'root';
 $password = 'root';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get school settings
function getSchoolSettings($pdo) {
    $stmt = $pdo->query("SELECT * FROM school_settings WHERE id = 1");
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get all subjects
function getAllSubjects($pdo) {
    $stmt = $pdo->query("SELECT * FROM subjects ORDER BY name");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Calculate grade based on percentage
function calculateGrade($percentage) {
    if ($percentage >= 80) return 'A';
    if ($percentage >= 60) return 'B';
    if ($percentage >= 50) return 'C';
    if ($percentage >= 40) return 'D';
    if ($percentage >= 33) return 'E';
    return 'F';
}
?>