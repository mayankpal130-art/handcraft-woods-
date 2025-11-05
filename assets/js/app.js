// HandCraft Woods - Main JavaScript

// Global variables
let cartCount = 0;
let isLoading = false;

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Initialize application
function initializeApp() {
    // Initialize theme
    initializeTheme();
    
    // Initialize cart
    updateCartCount();
    
    // Initialize tooltips
    initializeTooltips();
    
    // Initialize FAQ accordion
    initializeFAQ();
    
    // Initialize product filters
    initializeFilters();
    
    // Initialize forms
    initializeForms();
    
    // Initialize lazy loading
    initializeLazyLoading();
    
    // Add smooth scrolling
    addSmoothScrolling();
}

// Theme Management
function initializeTheme() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcons(savedTheme);
    
    // Add theme toggle listeners
    const themeToggles = document.querySelectorAll('#theme-toggle, #mobile-theme-toggle');
    themeToggles.forEach(toggle => {
        toggle.addEventListener('click', toggleTheme);
    });
}

function toggleTheme() {
    const currentTheme = document.documentElement.getAttribute('data-theme');
    const newTheme = currentTheme === 'light' ? 'dark' : 'light';
    
    document.documentElement.setAttribute('data-theme', newTheme);
    localStorage.setItem('theme', newTheme);
    updateThemeIcons(newTheme);
    
    // Add transition class for smooth theme change
    document.body.classList.add('theme-transition');
    setTimeout(() => {
        document.body.classList.remove('theme-transition');
    }, 300);
}

function updateThemeIcons(theme) {
    const icons = document.querySelectorAll('#theme-icon, #mobile-theme-icon');
    icons.forEach(icon => {
        icon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
    });
}

// Cart Management
function updateCartCount() {
    fetch('api/cart.php?action=count')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                cartCount = data.count;
                updateCartCountDisplay(cartCount);
            }
        })
        .catch(error => console.error('Error updating cart count:', error));
}

function updateCartCountDisplay(count) {
    const cartCountElements = document.querySelectorAll('#cart-count, #mobile-cart-count, #bottom-nav-cart-count');
    cartCountElements.forEach(element => {
        element.textContent = count;
        element.style.display = count > 0 ? 'inline' : 'none';
    });
}

function addToCart(productId, quantity = 1) {
    if (isLoading) return;
    
    isLoading = true;
    showLoading();
    
    const formData = new FormData();
    formData.append('action', 'add');
    formData.append('product_id', productId);
    formData.append('quantity', quantity);
    
    fetch('api/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartCount();
            showToast('Product added to cart!', 'success');
            
            // Add visual feedback
            const button = document.querySelector(`[data-product-id="${productId}"]`);
            if (button) {
                const originalText = button.innerHTML;
                button.innerHTML = '<i class="fas fa-check"></i> Added!';
                button.classList.add('btn-success');
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.classList.remove('btn-success');
                }, 2000);
            }
        } else {
            showToast(data.message || 'Failed to add product to cart', 'error');
        }
    })
    .catch(error => {
        console.error('Error adding to cart:', error);
        showToast('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        isLoading = false;
        hideLoading();
    });
}

function removeFromCart(cartId) {
    if (isLoading) return;
    
    if (!confirm('Are you sure you want to remove this item from your cart?')) {
        return;
    }
    
    isLoading = true;
    showLoading();
    
    const formData = new FormData();
    formData.append('action', 'remove');
    formData.append('cart_id', cartId);
    
    fetch('api/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Remove item from DOM
            const cartItem = document.querySelector(`[data-cart-id="${cartId}"]`);
            if (cartItem) {
                cartItem.style.animation = 'fadeOut 0.3s ease-out';
                setTimeout(() => {
                    cartItem.remove();
                    updateCartTotal();
                }, 300);
            }
            
            updateCartCount();
            showToast('Item removed from cart', 'info');
        } else {
            showToast(data.message || 'Failed to remove item', 'error');
        }
    })
    .catch(error => {
        console.error('Error removing from cart:', error);
        showToast('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        isLoading = false;
        hideLoading();
    });
}

function updateCartQuantity(cartId, quantity) {
    if (isLoading || quantity < 1) return;
    
    isLoading = true;
    
    const formData = new FormData();
    formData.append('action', 'update');
    formData.append('cart_id', cartId);
    formData.append('quantity', quantity);
    
    fetch('api/cart.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateCartTotal();
            updateCartCount();
        } else {
            showToast(data.message || 'Failed to update quantity', 'error');
        }
    })
    .catch(error => {
        console.error('Error updating cart:', error);
        showToast('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        isLoading = false;
    });
}

function updateCartTotal() {
    fetch('api/cart.php?action=total')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const totalElements = document.querySelectorAll('.cart-total');
                totalElements.forEach(element => {
                    element.textContent = data.total;
                });
            }
        })
        .catch(error => console.error('Error updating cart total:', error));
}

// Product Filters
function initializeFilters() {
    const filterForm = document.getElementById('filter-form');
    if (filterForm) {
        filterForm.addEventListener('submit', handleFilterSubmit);
    }
    
    const searchInput = document.getElementById('search-input');
    if (searchInput) {
        let searchTimeout;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                applyFilters();
            }, 500);
        });
    }
    
    const categoryPills = document.querySelectorAll('.category-pill');
    categoryPills.forEach(pill => {
        pill.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Update active state
            categoryPills.forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            
            // Apply filter
            const category = this.dataset.category;
            document.getElementById('category-filter').value = category;
            applyFilters();
        });
    });
    
    const sortSelect = document.getElementById('sort-select');
    if (sortSelect) {
        sortSelect.addEventListener('change', applyFilters);
    }
}

function handleFilterSubmit(e) {
    e.preventDefault();
    applyFilters();
}

function applyFilters() {
    if (isLoading) return;
    
    isLoading = true;
    showLoading();
    
    const formData = new FormData();
    
    // Get filter values
    const search = document.getElementById('search-input')?.value || '';
    const category = document.getElementById('category-filter')?.value || '';
    const minPrice = document.getElementById('min-price')?.value || '';
    const maxPrice = document.getElementById('max-price')?.value || '';
    const sort = document.getElementById('sort-select')?.value || '';
    
    formData.append('search', search);
    formData.append('category', category);
    formData.append('min_price', minPrice);
    formData.append('max_price', maxPrice);
    formData.append('sort', sort);
    
    fetch('api/products.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateProductGrid(data.products);
        } else {
            showToast('Failed to load products', 'error');
        }
    })
    .catch(error => {
        console.error('Error applying filters:', error);
        showToast('An error occurred while filtering products', 'error');
    })
    .finally(() => {
        isLoading = false;
        hideLoading();
    });
}

function updateProductGrid(products) {
    const productGrid = document.getElementById('product-grid');
    if (!productGrid) return;
    
    if (products.length === 0) {
        productGrid.innerHTML = `
            <div class="col-12 text-center py-5">
                <i class="fas fa-search fa-3x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your search criteria</p>
            </div>
        `;
        return;
    }
    
    let html = '';
    products.forEach(product => {
        html += createProductCard(product);
    });
    
    productGrid.innerHTML = html;
    
    // Reinitialize lazy loading for new images
    initializeLazyLoading();
}

function createProductCard(product) {
    const isMobile = window.innerWidth < 992;
    
    if (isMobile) {
        return `
            <div class="col-12">
                <div class="card mobile-product-card fade-in">
                    <div class="row g-0">
                        <div class="col-4">
                            <img src="assets/uploads/products/${product.featured_image}" 
                                 class="card-img-top lazy" 
                                 alt="${product.title}"
                                 loading="lazy">
                        </div>
                        <div class="col-8">
                            <div class="card-body">
                                <h6 class="card-title">${product.title}</h6>
                                <p class="card-text small">${product.short_description}</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price">₹${product.price}</span>
                                    <button class="btn btn-primary btn-sm" 
                                            onclick="addToCart(${product.id})"
                                            data-product-id="${product.id}">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    } else {
        return `
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card product-card h-100 fade-in">
                    <img src="assets/uploads/products/${product.featured_image}" 
                         class="card-img-top lazy" 
                         alt="${product.title}"
                         loading="lazy">
                    <div class="card-body">
                        <h5 class="card-title">${product.title}</h5>
                        <p class="card-text">${product.short_description}</p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="price">₹${product.price}</span>
                                ${product.featured ? '<span class="badge bg-warning">Featured</span>' : ''}
                            </div>
                            <div class="d-grid gap-2">
                                <a href="?page=product-detail&slug=${product.slug}" class="btn btn-outline-primary btn-sm">
                                    View Details
                                </a>
                                <button class="btn btn-primary btn-sm" 
                                        onclick="addToCart(${product.id})"
                                        data-product-id="${product.id}">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
}

// FAQ Accordion
function initializeFAQ() {
    const faqQuestions = document.querySelectorAll('.faq-question');
    faqQuestions.forEach(question => {
        question.addEventListener('click', function() {
            const answer = this.nextElementSibling;
            const isOpen = answer.classList.contains('show');
            
            // Close all other answers
            document.querySelectorAll('.faq-answer').forEach(a => {
                a.classList.remove('show');
            });
            
            // Toggle current answer
            if (!isOpen) {
                answer.classList.add('show');
            }
        });
    });
}

// Form Handling
function initializeForms() {
    const forms = document.querySelectorAll('form[data-ajax="true"]');
    forms.forEach(form => {
        form.addEventListener('submit', handleAjaxForm);
    });
    
    // Password strength indicator
    const passwordInputs = document.querySelectorAll('input[type="password"]');
    passwordInputs.forEach(input => {
        if (input.id === 'password' || input.id === 'new-password') {
            input.addEventListener('input', checkPasswordStrength);
        }
    });
    
    // Confirm password validation
    const confirmPasswordInput = document.getElementById('confirm-password');
    if (confirmPasswordInput) {
        confirmPasswordInput.addEventListener('input', validatePasswordMatch);
    }
}

function handleAjaxForm(e) {
    e.preventDefault();
    
    if (isLoading) return;
    
    const form = e.target;
    const formData = new FormData(form);
    const submitButton = form.querySelector('button[type="submit"]');
    
    isLoading = true;
    showLoading();
    
    // Disable submit button
    if (submitButton) {
        submitButton.disabled = true;
        submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Processing...';
    }
    
    fetch(form.action, {
        method: 'POST',
        body: formData,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            showToast(data.message || 'Operation completed successfully!', 'success');
            
            if (data.redirect) {
                setTimeout(() => {
                    window.location.href = data.redirect;
                }, 1500);
            } else if (data.reload) {
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
        } else {
            showToast(data.message || 'An error occurred. Please try again.', 'error');
            
            // Show field-specific errors
            if (data.errors) {
                Object.keys(data.errors).forEach(field => {
                    const fieldElement = form.querySelector(`[name="${field}"]`);
                    if (fieldElement) {
                        fieldElement.classList.add('is-invalid');
                        
                        // Remove existing error message
                        const existingError = fieldElement.parentNode.querySelector('.invalid-feedback');
                        if (existingError) {
                            existingError.remove();
                        }
                        
                        // Add new error message
                        const errorDiv = document.createElement('div');
                        errorDiv.className = 'invalid-feedback';
                        errorDiv.textContent = data.errors[field];
                        fieldElement.parentNode.appendChild(errorDiv);
                    }
                });
            }
        }
    })
    .catch(error => {
        console.error('Form submission error:', error);
        showToast('An error occurred. Please try again.', 'error');
    })
    .finally(() => {
        isLoading = false;
        hideLoading();
        
        // Re-enable submit button
        if (submitButton) {
            submitButton.disabled = false;
            submitButton.innerHTML = submitButton.dataset.originalText || 'Submit';
        }
    });
}

function checkPasswordStrength(e) {
    const password = e.target.value;
    const strengthIndicator = document.getElementById('password-strength');
    
    if (!strengthIndicator) return;
    
    let strength = 0;
    let feedback = [];
    
    if (password.length >= 8) strength++;
    else feedback.push('At least 8 characters');
    
    if (/[a-z]/.test(password)) strength++;
    else feedback.push('Lowercase letter');
    
    if (/[A-Z]/.test(password)) strength++;
    else feedback.push('Uppercase letter');
    
    if (/[0-9]/.test(password)) strength++;
    else feedback.push('Number');
    
    if (/[^A-Za-z0-9]/.test(password)) strength++;
    else feedback.push('Special character');
    
    const strengthLevels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const strengthColors = ['danger', 'warning', 'info', 'primary', 'success'];
    
    strengthIndicator.innerHTML = `
        <div class="progress mb-2" style="height: 5px;">
            <div class="progress-bar bg-${strengthColors[strength - 1] || 'danger'}" 
                 style="width: ${(strength / 5) * 100}%"></div>
        </div>
        <small class="text-${strengthColors[strength - 1] || 'danger'}">
            ${strengthLevels[strength - 1] || 'Very Weak'}
            ${feedback.length > 0 ? ` - Missing: ${feedback.join(', ')}` : ''}
        </small>
    `;
}

function validatePasswordMatch() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm-password').value;
    const confirmInput = document.getElementById('confirm-password');
    
    if (confirmPassword && password !== confirmPassword) {
        confirmInput.classList.add('is-invalid');
        
        let feedback = confirmInput.parentNode.querySelector('.invalid-feedback');
        if (!feedback) {
            feedback = document.createElement('div');
            feedback.className = 'invalid-feedback';
            confirmInput.parentNode.appendChild(feedback);
        }
        feedback.textContent = 'Passwords do not match';
    } else {
        confirmInput.classList.remove('is-invalid');
        const feedback = confirmInput.parentNode.querySelector('.invalid-feedback');
        if (feedback) {
            feedback.remove();
        }
    }
}

// Lazy Loading
function initializeLazyLoading() {
    const lazyImages = document.querySelectorAll('img.lazy');
    
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.remove('lazy');
                    imageObserver.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    } else {
        // Fallback for older browsers
        lazyImages.forEach(img => {
            img.src = img.dataset.src || img.src;
            img.classList.remove('lazy');
        });
    }
}

// Tooltips
function initializeTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-mdb-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new mdb.Tooltip(tooltipTriggerEl);
    });
}

// Smooth Scrolling
function addSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Utility Functions
function showLoading() {
    document.getElementById('loading-spinner').classList.remove('d-none');
}

function hideLoading() {
    document.getElementById('loading-spinner').classList.add('d-none');
}

function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toast-container');
    const toastId = 'toast-' + Date.now();
    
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
    
    // Remove toast element after it's hidden
    toastElement.addEventListener('hidden.mdb.toast', function() {
        toastElement.remove();
    });
}

function formatCurrency(amount, currency = 'INR') {
    const formatter = new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: currency,
        minimumFractionDigits: 2
    });
    return formatter.format(amount);
}

function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Export functions for global use
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
window.updateCartQuantity = updateCartQuantity;
window.showToast = showToast;
window.showLoading = showLoading;
window.hideLoading = hideLoading;
