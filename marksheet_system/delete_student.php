<?php
require_once 'config/config.php';
require_once 'includes/functions.php';

if (!isset($_GET['id'])) {
    redirect('view_students.php');
}

 $student_id = $_GET['id'];

try {
    // Delete student (marks will be deleted automatically due to ON DELETE CASCADE)
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$student_id]);
    
    redirect('view_students.php', 'Student deleted successfully!', 'success');
} catch(PDOException $e) {
    redirect('view_students.php', 'Error deleting student: ' . $e->getMessage(), 'error');
}
?>