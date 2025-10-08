<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
 $pageTitle = 'Marksheet';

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

 $totalMaxMarks = 0;
 $totalObtainedMarks = 0;

foreach ($subjects as $subject) {
    $stmt = $pdo->prepare("SELECT * FROM marks WHERE student_id = ? AND subject_id = ?");
    $stmt->execute([$student_id, $subject['id']]);
    $mark = $stmt->fetch(PDO::FETCH_ASSOC);
    $marks[$subject['id']] = $mark;
    
    $totalMaxMarks += $subject['total_max_marks'];
    $totalObtainedMarks += $mark['total_obtained'];
}

 $percentage = $totalMaxMarks > 0 ? ($totalObtainedMarks / $totalMaxMarks) * 100 : 0;
 $overallGrade = calculateGrade($percentage);
?>

<div class="container">
    <div class="row no-print mb-3">
        <div class="col-md-12 text-end">
            <button onclick="printMarksheet()" class="btn btn-primary">
                <i class="bi bi-printer"></i> Print Marksheet
            </button>
            <a href="add_marks.php?id=<?php echo $student_id; ?>" class="btn btn-warning">
                <i class="bi bi-pencil-square"></i> Edit Marks
            </a>
            <a href="view_students.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Students
            </a>
        </div>
    </div>

    <div class="marksheet-container">
        <div class="school-header">
            <h1 class="school-name"><?php echo htmlspecialchars($school['school_name']); ?></h1>
            <p class="marksheet-title">ANNUAL EXAMINATION MARKSHEET</p>
        </div>

        <div class="student-info">
            <div class="info-left">
                <p><strong>Student Name:</strong> <?php echo htmlspecialchars($student['name']); ?></p>
                <p><strong>GR Number:</strong> <?php echo htmlspecialchars($student['gr_number']); ?></p>
                <p><strong>Standard:</strong> <?php echo htmlspecialchars($student['standard']); ?></p>
                <p><strong>Department:</strong> <?php echo htmlspecialchars($student['department']); ?></p>
            </div>
            <div class="info-right">
                <p><strong>Date:</strong> <?php echo date('d F Y'); ?></p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="marks-table">
                <thead>
                    <tr>
                        <th rowspan="2" class="subject-col">Subject</th>
                        <th colspan="2">Exam Marks</th>
                        <th colspan="2">Oral Marks</th>
                        <th colspan="2">Total Marks</th>
                        <th rowspan="2">Grade</th>
                    </tr>
                    <tr>
                        <th>Max</th>
                        <th>Obtained</th>
                        <th>Max</th>
                        <th>Obtained</th>
                        <th>Max</th>
                        <th>Obtained</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $subject): ?>
                        <?php $mark = $marks[$subject['id']]; ?>
                        <tr>
                            <td class="subject-col"><?php echo htmlspecialchars($subject['name']); ?></td>
                            <td><?php echo $subject['exam_max_marks']; ?></td>
                            <td><?php echo $mark['exam_obtained']; ?></td>
                            <td><?php echo $subject['oral_max_marks']; ?></td>
                            <td><?php echo $mark['oral_obtained']; ?></td>
                            <td><?php echo $subject['total_max_marks']; ?></td>
                            <td><?php echo $mark['total_obtained']; ?></td>
                            <td>
                                <span class="grade-badge grade-<?php echo $mark['grade']; ?>">
                                    <?php echo $mark['grade']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="result-summary">
            <div class="result-row">
                <span class="result-label">Total Maximum Marks:</span>
                <span class="result-value"><?php echo $totalMaxMarks; ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Total Obtained Marks:</span>
                <span class="result-value"><?php echo $totalObtainedMarks; ?></span>
            </div>
            <div class="result-row">
                <span class="result-label">Percentage:</span>
                <span class="result-value"><?php echo number_format($percentage, 2); ?>%</span>
            </div>
            <div class="result-row">
                <span class="result-label">Overall Grade:</span>
                <span class="result-value">
                    <span class="grade-badge grade-<?php echo $overallGrade; ?>">
                        <?php echo $overallGrade; ?> 
                        <?php echo $overallGrade == 'F' ? '(Fail)' : '(Pass)'; ?>
                    </span>
                </span>
            </div>
        </div>

        <div class="signature-section">
            <div class="signature-box">
                <p>Class Teacher</p>
                <div class="signature-line"></div>
                <p>Signature</p>
            </div>
            <div class="signature-box">
                <p>Principal</p>
                <div class="signature-line"></div>
                <p>Sign & Stamp</p>
            </div>
            <div class="signature-box">
                <p>Student</p>
                <div class="signature-line"></div>
                <p>Signature</p>
            </div>
        </div>
    </div>
</div>

<?php if (isset($_GET['updated'])): ?>
    <script>
        showToast('Marks updated successfully!');
    </script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>