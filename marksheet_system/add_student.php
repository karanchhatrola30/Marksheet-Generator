<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
 $pageTitle = 'Add Student';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $gr_number = sanitizeInput($_POST['gr_number']);
    $name = sanitizeInput($_POST['name']);
    $standard = sanitizeInput($_POST['standard']);
    $department = sanitizeInput($_POST['department']);

    try {
        $stmt = $pdo->prepare("INSERT INTO students (gr_number, name, standard, department) VALUES (?, ?, ?, ?)");
        $stmt->execute([$gr_number, $name, $standard, $department]);
        
        // Initialize marks for all subjects
        $student_id = $pdo->lastInsertId();
        $subjects = getAllSubjects($pdo);
        
        foreach ($subjects as $subject) {
            $stmt = $pdo->prepare("INSERT INTO marks (student_id, subject_id) VALUES (?, ?)");
            $stmt->execute([$student_id, $subject['id']]);
        }
        
        redirect('view_students.php', 'Student added successfully!');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-container">
                <div class="form-header">
                    <h3 class="mb-0"><i class="bi bi-person-plus"></i> Add New Student</h3>
                </div>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" id="studentForm" onsubmit="return validateForm('studentForm')">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="gr_number" class="form-label">GR Number <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="gr_number" name="gr_number" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name" class="form-label">Student Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="standard" class="form-label">Standard <span class="text-danger">*</span></label>
                                <select class="form-select" id="standard" name="standard" required>
                                    <option value="">Select Standard</option>
                                    <?php for ($i = 1; $i <= 12; $i++): ?>
                                        <option value="<?php echo $i; ?>">Standard <?php echo $i; ?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                                <select class="form-select" id="department" name="department" required>
                                    <option value="">Select Department</option>
                                    <option value="Commerce">Commerce</option>
                                    <option value="Science">Science</option>
                                    <option value="Arts">Arts</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="view_students.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Add Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>