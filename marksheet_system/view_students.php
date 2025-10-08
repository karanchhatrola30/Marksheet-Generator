<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';
 $pageTitle = 'View Students';

// Pagination
 $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
 $perPage = 10;
 $offset = ($page - 1) * $perPage;

// Search
 $search = isset($_GET['search']) ? trim($_GET['search']) : '';

// Get total students count
if ($search) {
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM students WHERE name LIKE ? OR gr_number LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM students");
}
 $totalStudents = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
 $totalPages = ceil($totalStudents / $perPage);

// Get students
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM students WHERE name LIKE ? OR gr_number LIKE ? ORDER BY name LIMIT ? OFFSET ?");
    $stmt->execute(["%$search%", "%$search%", $perPage, $offset]);
} else {
    $stmt = $pdo->query("SELECT * FROM students ORDER BY name LIMIT $perPage OFFSET $offset");
}
 $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h2>Student Management</h2>
            <p class="text-muted">Manage student records and marksheets</p>
        </div>
    </div>

    <div class="search-box">
        <div class="row align-items-end">
            <div class="col-md-8">
                <div class="mb-0">
                    <label for="search" class="form-label">Search Students</label>
                    <div class="input-group">
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Search by name or GR number..." value="<?php echo htmlspecialchars($search); ?>">
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <a href="add_student.php" class="btn btn-success w-100">
                    <i class="bi bi-plus-circle"></i> Add New Student
                </a>
            </div>
        </div>
    </div>

    <div class="table-container">
        <?php showMessage(); ?>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>GR Number</th>
                        <th>Name</th>
                        <th>Standard</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted">No students found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($student['gr_number']); ?></td>
                                <td><?php echo htmlspecialchars($student['name']); ?></td>
                                <td><?php echo htmlspecialchars($student['standard']); ?></td>
                                <td><?php echo htmlspecialchars($student['department']); ?></td>
                                <td class="action-buttons">
                                    <a href="view_marksheet.php?id=<?php echo $student['id']; ?>" 
                                       class="btn btn-sm btn-primary" title="View Marksheet">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit_student.php?id=<?php echo $student['id']; ?>" 
                                       class="btn btn-sm btn-warning" title="Edit Student">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="add_marks.php?id=<?php echo $student['id']; ?>" 
                                       class="btn btn-sm btn-info" title="Enter Marks">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <button onclick="confirmDelete(<?php echo $student['id']; ?>, '<?php echo htmlspecialchars($student['name']); ?>')" 
                                            class="btn btn-sm btn-danger" title="Delete Student">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>