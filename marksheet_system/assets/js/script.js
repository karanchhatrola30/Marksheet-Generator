// Common JavaScript functions

// Confirm delete action
function confirmDelete(id, name) {
    if (confirm(`Are you sure you want to delete ${name}? This action cannot be undone.`)) {
        window.location.href = `delete_student.php?id=${id}`;
    }
}

// Auto-submit search on enter
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                window.location.href = `?search=${encodeURIComponent(this.value)}`;
            }
        });
    }
    
    // Full screen functionality
    const fullscreenBtn = document.getElementById('fullscreen-btn');
    if (fullscreenBtn) {
        fullscreenBtn.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    alert(`Error attempting to enable full-screen mode: ${err.message}`);
                });
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        });
    }
});

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('is-invalid');
            isValid = false;
        } else {
            input.classList.remove('is-invalid');
        }
    });
    
    if (!isValid) {
        alert('Please fill in all required fields.');
    }
    
    return isValid;
}

// Auto-calculate totals and grades
function setupMarksCalculation() {
    const marksInputs = document.querySelectorAll('.marks-input');
    
    marksInputs.forEach(input => {
        input.addEventListener('input', function() {
            const row = this.closest('tr');
            if (!row) return;
            
            const examInput = row.querySelector('input[name^="exam_"]');
            const oralInput = row.querySelector('input[name^="oral_"]');
            const examMax = parseInt(row.cells[1].textContent);
            const oralMax = parseInt(row.cells[3].textContent);
            const totalMax = examMax + oralMax;
            
            const examObtained = parseInt(examInput.value) || 0;
            const oralObtained = parseInt(oralInput.value) || 0;
            const totalObtained = examObtained + oralObtained;
            
            // Update total display
            const totalDisplay = row.querySelector('.total-display');
            if (totalDisplay) {
                totalDisplay.textContent = `${totalMax}/${totalObtained}`;
            }
            
            // Calculate and update grade
            const percentage = totalMax > 0 ? (totalObtained / totalMax) * 100 : 0;
            let grade = 'F';
            if (percentage >= 80) grade = 'A';
            else if (percentage >= 60) grade = 'B';
            else if (percentage >= 50) grade = 'C';
            else if (percentage >= 40) grade = 'D';
            else if (percentage >= 33) grade = 'E';
            
            const gradeDisplay = row.querySelector('.grade-display');
            if (gradeDisplay) {
                gradeDisplay.textContent = grade;
                gradeDisplay.className = 'grade-display badge ' + (grade === 'F' ? 'bg-danger' : 'bg-success');
            }
        });
    });
}

// Initialize marks calculation when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    setupMarksCalculation();
});

// Print marksheet
function printMarksheet() {
    window.print();
}

// Format date
function formatDate(dateString) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(dateString).toLocaleDateString(undefined, options);
}

// Show toast notification
function showToast(message, type = 'success') {
    const toastContainer = document.createElement('div');
    toastContainer.className = 'position-fixed bottom-0 end-0 p-3';
    toastContainer.style.zIndex = '11';
    
    toastContainer.innerHTML = `
        <div class="toast show" role="alert">
            <div class="toast-header">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill text-success' : 'exclamation-triangle-fill text-danger'} me-2"></i>
                <strong class="me-auto">${type === 'success' ? 'Success' : 'Error'}</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    document.body.appendChild(toastContainer);
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        toastContainer.remove();
    }, 5000);
}