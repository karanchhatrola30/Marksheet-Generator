<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
 $pageTitle = 'Dashboard';

// Get total students count
 $totalStudents = getStudentCount($pdo);

// Get recent students
 $recentStudents = getRecentStudents($pdo);
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Welcome to <?php echo htmlspecialchars($school['school_name']); ?></h1>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <h2><?php echo $totalStudents; ?></h2>
                <p>Total Students</p>
            </div>
        </div>
        <div class="col-md-9">
            <div class="row">
                <div class="col-md-4">
                    <a href="add_student.php" class="quick-action">
                        <i class="bi bi-person-plus"></i>
                        <h5>Add Student</h5>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="view_students.php" class="quick-action">
                        <i class="bi bi-list-ul"></i>
                        <h5>View Students</h5>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="add_marks.php" class="quick-action">
                        <i class="bi bi-pencil-square"></i>
                        <h5>Enter Marks</h5>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card dashboard-card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Students</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recentStudents)): ?>
                        <p class="text-muted">No students added yet.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>GR Number</th>
                                        <th>Name</th>
                                        <th>Standard</th>
                                        <th>Department</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentStudents as $student): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($student['gr_number']); ?></td>
                                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                                            <td><?php echo htmlspecialchars($student['standard']); ?></td>
                                            <td><?php echo htmlspecialchars($student['department']); ?></td>
                                            <td>
                                                <a href="view_marksheet.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-primary">
                                                    <i class="bi bi-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>