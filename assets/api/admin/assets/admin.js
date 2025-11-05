// Admin Panel JavaScript

// Global admin variables
let adminLoading = false;

// Initialize admin panel
document.addEventListener('DOMContentLoaded', function() {
    initializeAdminPanel();
});

function initializeAdminPanel() {
    // Initialize tooltips
    initializeAdminTooltips();
    
    // Initialize file uploads
    initializeFileUploads();
    
    // Initialize data tables
    initializeDataTables();
    
    // Initialize form validation
    initializeAdminForms();
    
    // Initialize sidebar toggle for mobile
    initializeSidebarToggle();
}

// Sidebar toggle for mobile
function initializeSidebarToggle() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.admin-sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 991 && 
                !sidebar.contains(e.target) && 
                !sidebarToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        });
    }
}

// Admin tooltips
function initializeAdminTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-mdb-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new mdb.Tooltip(tooltipTriggerEl);
    });
}

// File upload handling
function initializeFileUploads() {
    const fileUploadAreas = document.querySelectorAll('.file-upload-area');
    
    fileUploadAreas.forEach(area => {
        const input = area.querySelector('input[type="file"]');
        
        if (input) {
            // Click to upload
            area.addEventListener('click', () => input.click());
            
            // Drag and drop
            area.addEventListener('dragover', function(e) {
                e.preventDefault();
                area.classList.add('dragover');
            });
            
            area.addEventListener('dragleave', function(e) {
                e.preventDefault();
                area.classList.remove('dragover');
            });
            
            area.addEventListener('drop', function(e) {
                e.preventDefault();
                area.classList.remove('dragover');
                
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    input.files = files;
                    handleFileUpload(input, area);
                }
            });
            
            // File input change
            input.addEventListener('change', function() {
                handleFileUpload(input, area);
            });
        }
    });
}

function handleFileUpload(input, area) {
    const files = input.files;
    if (files.length === 0) return;
    
    const file = files[0];
    const maxSize = 10 * 1024 * 1024; // 10MB
    
    // Validate file size
    if (file.size > maxSize) {
        showAdminToast('File size must be less than 10MB', 'error');
        return;
    }
    
    // Show preview for images
    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = area.querySelector('.file-preview');
            if (preview) {
                preview.innerHTML = `
                    <img src="${e.target.result}" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 8px;">
                    <p class="mt-2 mb-0">${file.name}</p>
                `;
            }
        };
        reader.readAsDataURL(file);
    } else {
        const preview = area.querySelector('.file-preview');
        if (preview) {
            preview.innerHTML = `
                <i class="fas fa-file fa-3x text-muted mb-2"></i>
                <p class="mb-0">${file.name}</p>
            `;
        }
    }
    
    showAdminToast('File selected successfully', 'success');
}

// Data tables initialization
function initializeDataTables() {
    // Add search functionality to tables
    const searchInputs = document.querySelectorAll('.table-search');
    searchInputs.forEach(input => {
        input.addEventListener('input', function() {
            const table = document.querySelector(input.dataset.target);
            if (table) {
                filterTable(table, input.value);
            }
        });
    });
    
    // Add sorting to table headers
    const sortableHeaders = document.querySelectorAll('.sortable');
    sortableHeaders.forEach(header => {
        header.addEventListener('click', function() {
            const table = header.closest('table');
            const columnIndex = Array.from(header.parentNode.children).indexOf(header);
            sortTable(table, columnIndex);
        });
    });
}

function filterTable(table, searchTerm) {
    const rows = table.querySelectorAll('tbody tr');
    const term = searchTerm.toLowerCase();
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
}

function sortTable(table, columnIndex) {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    const isAscending = table.dataset.sortOrder !== 'asc';
    table.dataset.sortOrder = isAscending ? 'asc' : 'desc';
    
    rows.sort((a, b) => {
        const aText = a.children[columnIndex].textContent.trim();
        const bText = b.children[columnIndex].textContent.trim();
        
        // Try to parse as numbers
        const aNum = parseFloat(aText);
        const bNum = parseFloat(bText);
        
        if (!isNaN(aNum) && !isNaN(bNum)) {
            return isAscending ? aNum - bNum : bNum - aNum;
        }
        
        // Sort as strings
        return isAscending ? aText.localeCompare(bText) : bText.localeCompare(aText);
    });
    
    rows.forEach(row => tbody.appendChild(row));
    
    // Update sort indicators
    const headers = table.querySelectorAll('th.sortable');
    headers.forEach(h => h.classList.remove('sort-asc', 'sort-desc'));
    
    const currentHeader = table.querySelectorAll('th')[columnIndex];
    currentHeader.classList.add(isAscending ? 'sort-asc' : 'sort-desc');
}

// Admin form validation
function initializeAdminForms() {
    const adminForms = document.querySelectorAll('.admin-form form');
    
    adminForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateAdminForm(form)) {
                e.preventDefault();
            }
        });
    });
}

function validateAdminForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    // Clear previous errors
    form.querySelectorAll('.is-invalid').forEach(field => {
        field.classList.remove('is-invalid');
    });
    form.querySelectorAll('.invalid-feedback').forEach(feedback => {
        feedback.remove();
    });
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            showFieldError(field, 'This field is required');
            isValid = false;
        }
    });
    
    // Email validation
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !isValidEmail(field.value)) {
            showFieldError(field, 'Please enter a valid email address');
            isValid = false;
        }
    });
    
    // Password validation
    const passwordFields = form.querySelectorAll('input[type="password"]');
    passwordFields.forEach(field => {
        if (field.value && field.value.length < 8) {
            showFieldError(field, 'Password must be at least 8 characters long');
            isValid = false;
        }
    });
    
    return isValid;
}

function showFieldError(field, message) {
    field.classList.add('is-invalid');
    
    const feedback = document.createElement('div');
    feedback.className = 'invalid-feedback';
    feedback.textContent = message;
    
    field.parentNode.appendChild(feedback);
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Admin toast notifications
function showAdminToast(message, type = 'info') {
    const toastContainer = document.getElementById('admin-toast-container') || createToastContainer();
    const toastId = 'admin-toast-' + Date.now();
    
    const bgClass = type === 'error' ? 'bg-danger' : 
                   type === 'success' ? 'bg-success' : 
                   type === 'warning' ? 'bg-warning' : 'bg-primary';
    
    const toastHTML = `
        <div id="${toastId}" class="toast align-items-center text-white ${bgClass} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-${type === 'error' ? 'exclamation-triangle' : 
                                     type === 'success' ? 'check-circle' : 
                                     type === 'warning' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-mdb-dismiss="toast"></button>
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHTML);
    
    const toastElement = document.getElementById(toastId);
    const toast = new mdb.Toast(toastElement, {
        delay: type === 'error' ? 5000 : 3000
    });
    toast.show();
    
    toastElement.addEventListener('hidden.mdb.toast', function() {
        toastElement.remove();
    });
}

function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'admin-toast-container';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

// Admin loading states
function showAdminLoading() {
    if (adminLoading) return;
    
    adminLoading = true;
    const loadingOverlay = document.createElement('div');
    loadingOverlay.id = 'admin-loading-overlay';
    loadingOverlay.className = 'loading-overlay';
    loadingOverlay.innerHTML = `
        <div class="spinner-border spinner-border-admin" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    `;
    
    document.body.appendChild(loadingOverlay);
}

function hideAdminLoading() {
    adminLoading = false;
    const loadingOverlay = document.getElementById('admin-loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.remove();
    }
}

// AJAX helpers for admin
function adminAjaxRequest(url, data, method = 'POST') {
    return new Promise((resolve, reject) => {
        showAdminLoading();
        
        const options = {
            method: method,
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            }
        };
        
        if (method === 'POST' && data) {
            if (data instanceof FormData) {
                delete options.headers['Content-Type'];
                options.body = data;
            } else {
                options.body = new URLSearchParams(data).toString();
            }
        }
        
        fetch(url, options)
            .then(response => response.json())
            .then(data => {
                hideAdminLoading();
                resolve(data);
            })
            .catch(error => {
                hideAdminLoading();
                reject(error);
            });
    });
}

// Product management functions
function deleteProduct(productId) {
    if (!confirm('Are you sure you want to delete this product? This action cannot be undone.')) {
        return;
    }
    
    adminAjaxRequest('../api/admin/products.php', {
        action: 'delete',
        id: productId
    })
    .then(data => {
        if (data.success) {
            showAdminToast('Product deleted successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showAdminToast(data.message || 'Failed to delete product', 'error');
        }
    })
    .catch(error => {
        console.error('Error deleting product:', error);
        showAdminToast('An error occurred while deleting the product', 'error');
    });
}

function toggleProductStatus(productId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'inactive' : 'active';
    
    adminAjaxRequest('../api/admin/products.php', {
        action: 'toggle_status',
        id: productId,
        status: newStatus
    })
    .then(data => {
        if (data.success) {
            showAdminToast(`Product ${newStatus === 'active' ? 'activated' : 'deactivated'} successfully`, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showAdminToast(data.message || 'Failed to update product status', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating product status:', error);
        showAdminToast('An error occurred while updating the product', 'error');
    });
}

// User management functions
function deleteUser(userId) {
    if (!confirm('Are you sure you want to delete this user? This action cannot be undone.')) {
        return;
    }
    
    adminAjaxRequest('../api/admin/users.php', {
        action: 'delete',
        id: userId
    })
    .then(data => {
        if (data.success) {
            showAdminToast('User deleted successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showAdminToast(data.message || 'Failed to delete user', 'error');
        }
    })
    .catch(error => {
        console.error('Error deleting user:', error);
        showAdminToast('An error occurred while deleting the user', 'error');
    });
}

function toggleUserStatus(userId, currentStatus) {
    const newStatus = currentStatus === 'active' ? 'blocked' : 'active';
    
    adminAjaxRequest('../api/admin/users.php', {
        action: 'toggle_status',
        id: userId,
        status: newStatus
    })
    .then(data => {
        if (data.success) {
            showAdminToast(`User ${newStatus === 'active' ? 'activated' : 'blocked'} successfully`, 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showAdminToast(data.message || 'Failed to update user status', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating user status:', error);
        showAdminToast('An error occurred while updating the user', 'error');
    });
}

// Order management functions
function updateOrderStatus(orderId, newStatus) {
    adminAjaxRequest('../api/admin/orders.php', {
        action: 'update_status',
        id: orderId,
        status: newStatus
    })
    .then(data => {
        if (data.success) {
            showAdminToast('Order status updated successfully', 'success');
            setTimeout(() => location.reload(), 1500);
        } else {
            showAdminToast(data.message || 'Failed to update order status', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating order status:', error);
        showAdminToast('An error occurred while updating the order', 'error');
    });
}

// Export functions for global use
window.showAdminToast = showAdminToast;
window.showAdminLoading = showAdminLoading;
window.hideAdminLoading = hideAdminLoading;
window.deleteProduct = deleteProduct;
window.toggleProductStatus = toggleProductStatus;
window.deleteUser = deleteUser;
window.toggleUserStatus = toggleUserStatus;
window.updateOrderStatus = updateOrderStatus;
