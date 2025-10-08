    </div>

    <!-- Mobile Footer Navigation -->
    <div class="mobile-footer">
        <a href="index.php" class="<?php echo $pageTitle == 'Dashboard' ? 'active' : ''; ?>">
            <i class="bi bi-house-door"></i>
            <span>Home</span>
        </a>
        <a href="view_students.php" class="<?php echo $pageTitle == 'View Students' ? 'active' : ''; ?>">
            <i class="bi bi-people"></i>
            <span>Students</span>
        </a>
        <a href="add_student.php">
            <i class="bi bi-person-plus"></i>
            <span>Add</span>
        </a>
        <a href="logout.php">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>

    <!-- Full Screen Button for Mobile -->
    <button class="fullscreen-btn d-lg-none" id="fullscreen-btn-mobile" title="Full Screen">
        <i class="bi bi-fullscreen"></i>
    </button>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/script.js"></script>
</body>
</html>