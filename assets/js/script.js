// Global variables
let currentTaskId = null;
let deleteUrl = null;

// DOM Content Loaded
document.addEventListener('DOMContentLoaded', function() {
    // Initialize components
    initFormValidation();
    initSearch();
    initMenuToggle();
    initSorting();
    
    // Set minimum date for deadline input
    const deadlineInput = document.getElementById('deadline');
    if (deadlineInput) {
        const today = new Date().toISOString().split('T')[0];
        deadlineInput.min = today;
        deadlineInput.value = today;
    }
});

// Form Validation
function initFormValidation() {
    const form = document.getElementById('taskForm');
    if (!form) return;
    
    const judulInput = document.getElementById('judul');
    const judulError = document.getElementById('judulError');
    
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Reset error
        judulError.style.display = 'none';
        judulInput.style.borderColor = '';
        
        // Validate title
        if (!judulInput.value.trim()) {
            judulError.textContent = 'Judul tugas tidak boleh kosong';
            judulError.style.display = 'block';
            judulInput.style.borderColor = '#f72585';
            judulInput.focus();
            return;
        }
        
        // Validate title length
        if (judulInput.value.length > 255) {
            judulError.textContent = 'Judul maksimal 255 karakter';
            judulError.style.display = 'block';
            judulInput.style.borderColor = '#f72585';
            judulInput.focus();
            return;
        }
        
        // If valid, submit form
        this.submit();
    });
    
    // Real-time validation
    judulInput.addEventListener('input', function() {
        if (this.value.trim()) {
            judulError.style.display = 'none';
            this.style.borderColor = '';
        }
    });
}

// Search Functionality
function initSearch() {
    const searchInput = document.getElementById('searchInput');
    if (!searchInput) return;
    
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase().trim();
        const taskCards = document.querySelectorAll('.task-card');
        
        taskCards.forEach(card => {
            const title = card.querySelector('.task-title h3').textContent.toLowerCase();
            const description = card.querySelector('.task-description')?.textContent.toLowerCase() || '';
            
            if (title.includes(searchTerm) || description.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// Menu Toggle for Mobile
function initMenuToggle() {
    const menuToggle = document.querySelector('.menu-toggle');
    const navLinks = document.querySelector('.nav-links');
    
    if (menuToggle && navLinks) {
        menuToggle.addEventListener('click', function() {
            navLinks.classList.toggle('show');
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!menuToggle.contains(e.target) && !navLinks.contains(e.target)) {
                navLinks.classList.remove('show');
            }
        });
    }
}

// Task Sorting
function initSorting() {
    // You can extend this function to handle different sorting options
    const sortBtns = document.querySelectorAll('[data-sort]');
    
    sortBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const sortBy = this.dataset.sort;
            sortTasks(sortBy);
        });
    });
}

function sortTasks(sortBy) {
    const container = document.querySelector('.tasks-grid');
    const taskCards = Array.from(container.querySelectorAll('.task-card'));
    
    taskCards.sort((a, b) => {
        const aDeadline = getTaskDeadline(a);
        const bDeadline = getTaskDeadline(b);
        
        switch(sortBy) {
            case 'deadline':
                return aDeadline - bDeadline;
            case 'title':
                const aTitle = a.querySelector('.task-title h3').textContent;
                const bTitle = b.querySelector('.task-title h3').textContent;
                return aTitle.localeCompare(bTitle);
            case 'status':
                const aStatus = a.querySelector('.status-badge').textContent;
                const bStatus = b.querySelector('.status-badge').textContent;
                return aStatus.localeCompare(bStatus);
            default:
                return 0;
        }
    });
    
    // Reorder tasks
    taskCards.forEach(card => container.appendChild(card));
}

function getTaskDeadline(card) {
    const deadlineEl = card.querySelector('.task-deadline');
    if (!deadlineEl) return Infinity;
    
    const dateText = deadlineEl.textContent.split(' ').slice(1).join(' ');
    return new Date(dateText).getTime() || Infinity;
}

// Toggle Task Status
function toggleStatus(taskId) {
    if (confirm('Apakah Anda yakin ingin mengubah status tugas ini?')) {
        window.location.href = `proses.php?action=toggle-status&id=${taskId}`;
    }
}

// Delete Confirmation
function confirmDelete(taskId, taskTitle) {
    currentTaskId = taskId;
    deleteUrl = `proses.php?action=delete&id=${taskId}`;
    
    document.getElementById('taskTitle').textContent = taskTitle;
    document.getElementById('deleteModal').style.display = 'flex';
    
    // Set up confirm button
    const confirmBtn = document.getElementById('confirmDeleteBtn');
    confirmBtn.onclick = executeDelete;
}

function executeDelete() {
    if (deleteUrl) {
        window.location.href = deleteUrl;
    }
}

function closeModal() {
    document.getElementById('deleteModal').style.display = 'none';
    currentTaskId = null;
    deleteUrl = null;
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('deleteModal');
    if (e.target === modal) {
        closeModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeModal();
    }
});

// Notification System
function showNotification(message, type = 'success') {
    const toast = document.getElementById('notification');
    
    // Set content and style
    toast.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
        <span>${message}</span>
    `;
    
    toast.className = `notification-toast ${type}`;
    toast.classList.add('show');
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        toast.classList.remove('show');
    }, 5000);
}

// Export/Print Functionality
function exportTasks(format = 'print') {
    if (format === 'print') {
        window.print();
    } else if (format === 'csv') {
        exportToCSV();
    }
}

function exportToCSV() {
    const tasks = [];
    document.querySelectorAll('.task-card').forEach(card => {
        tasks.push({
            title: card.querySelector('.task-title h3').textContent,
            description: card.querySelector('.task-description')?.textContent || '',
            category: card.querySelector('.task-category')?.textContent || '',
            deadline: card.querySelector('.task-deadline')?.textContent || '',
            status: card.querySelector('.status-badge').textContent
        });
    });
    
    // Convert to CSV format
    const csvContent = [
        ['Judul', 'Deskripsi', 'Kategori', 'Deadline', 'Status'],
        ...tasks.map(task => [
            `"${task.title}"`,
            `"${task.description}"`,
            `"${task.category}"`,
            `"${task.deadline}"`,
            `"${task.status}"`
        ])
    ].map(row => row.join(',')).join('\n');
    
    // Create download link
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'tugas-export.csv';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    window.URL.revokeObjectURL(url);
}

// Keyboard Shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + F to focus search
    if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
        e.preventDefault();
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.focus();
        }
    }
    
    // Ctrl/Cmd + N to go to add task form
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        document.getElementById('tambah').scrollIntoView({ behavior: 'smooth' });
        document.getElementById('judul').focus();
    }
});

// Responsive table conversion for mobile
function convertToMobileView() {
    if (window.innerWidth < 768) {
        document.querySelectorAll('.task-card').forEach(card => {
            // Already optimized for mobile with grid
        });
    }
}

window.addEventListener('resize', convertToMobileView);
convertToMobileView(); // Initial call