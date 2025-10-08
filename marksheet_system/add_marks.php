<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
 $pageTitle = 'Enter Marks';

if (!isset($_GET['id'])) {
    redirect('view_students.php');
}

 $student_id = $_GET['id'];

// Get student data
 $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
 $stmt->execute([$student_id]);
 $student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    redirect('view_students.php');
}

// Get subjects and marks
 $subjects = getAllSubjects($pdo);
 $marks = [];

foreach ($subjects as $subject) {
    $stmt = $pdo->prepare("SELECT * FROM marks WHERE student_id = ? AND subject_id = ?");
    $stmt->execute([$student_id, $subject['id']]);
    $mark = $stmt->fetch(PDO::FETCH_ASSOC);
    $marks[$subject['id']] = $mark;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        foreach ($subjects as $subject) {
            $exam_obtained = $_POST['exam_' . $subject['id']] ?? 0;
            $oral_obtained = $_POST['oral_' . $subject['id']] ?? 0;
            $total_obtained = $exam_obtained + $oral_obtained;
            $percentage = ($total_obtained / $subject['total_max_marks']) * 100;
            $grade = calculateGrade($percentage);

            $stmt = $pdo->prepare("UPDATE marks SET exam_obtained = ?, oral_obtained = ?, total_obtained = ?, percentage = ?, grade = ? WHERE student_id = ? AND subject_id = ?");
            $stmt->execute([$exam_obtained, $oral_obtained, $total_obtained, $percentage, $grade, $student_id, $subject['id']]);
        }
        
        redirect('view_marksheet.php?id=' . $student_id, 'Marks updated successfully!');
    } catch(PDOException $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="form-container">
                <div class="form-header">
                    <h3 class="mb-0"><i class="bi bi-pencil-square"></i> Enter Marks</h3>
                </div>
                
                <div class="student-info-box">
                    <h5><?php echo htmlspecialchars($student['name']); ?></h5>
                    <p class="mb-0">
                        <strong>GR Number:</strong> <?php echo htmlspecialchars($student['gr_number']); ?> | 
                        <strong>Standard:</strong> <?php echo htmlspecialchars($student['standard']); ?> | 
                        <strong>Department:</strong> <?php echo htmlspecialchars($student['department']); ?>
                    </p>
                </div>

                <?php if (isset($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>

                <form method="POST" id="marksForm">
                    <div class="table-responsive">
                        <table class="table table-bordered marks-table">
                            <thead>
                                <tr>
                                    <th>Subject</th>
                                    <th colspan="2">Exam Marks</th>
                                    <th colspan="2">Oral Marks</th>
                                    <th>Total</th>
                                    <th>Grade</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <th>Max</th>
                                    <th>Obtained</th>
                                    <th>Max</th>
                                    <th>Obtained</th>
                                    <th>Max/Obtained</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($subjects as $subject): ?>
                                    <?php $mark = $marks[$subject['id']]; ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($subject['name']); ?></td>
                                        <td><?php echo $subject['exam_max_marks']; ?></td>
                                        <td>
                                            <input type="number" class="form-control marks-input" 
                                                   name="exam_<?php echo $subject['id']; ?>" 
                                                   value="<?php echo $mark['exam_obtained']; ?>" 
                                                   min="0" max="<?php echo $subject['exam_max_marks']; ?>">
                                        </td>
                                        <td><?php echo $subject['oral_max_marks']; ?></td>
                                        <td>
                                            <input type="number" class="form-control marks-input" 
                                                   name="oral_<?php echo $subject['id']; ?>" 
                                                   value="<?php echo $mark['oral_obtained']; ?>" 
                                                   min="0" max="<?php echo $subject['oral_max_marks']; ?>">
                                        </td>
                                        <td>
                                            <span class="total-display">
                                                <?php echo $subject['total_max_marks']; ?>/<?php echo $mark['total_obtained']; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="grade-display badge <?php echo $mark['grade'] == 'F' ? 'bg-danger' : 'bg-success'; ?>">
                                                <?php echo $mark['grade']; ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="view_students.php" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Save Marks
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>