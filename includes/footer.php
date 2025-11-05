        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white mt-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-4 col-md-6 mb-4">
                    <h5 class="text-primary mb-3">
                        <i class="fas fa-tree me-2"></i>HandCraft Woods
                    </h5>
                    <p class="text-light">Premium digital wood craft products for designers, architects, and woodworking enthusiasts.</p>
                    <div class="social-links">
                        <a href="#" class="text-white me-3"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white me-3"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase mb-3">Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="?page=home" class="text-light text-decoration-none">Home</a></li>
                        <li><a href="?page=products" class="text-light text-decoration-none">Products</a></li>
                        <li><a href="?page=contact" class="text-light text-decoration-none">Contact</a></li>
                        <li><a href="?page=faq" class="text-light text-decoration-none">FAQ</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase mb-3">Categories</h6>
                    <ul class="list-unstyled">
                        <?php
                        $stmt = $pdo->prepare("SELECT name, slug FROM categories WHERE status = 'active' LIMIT 4");
                        $stmt->execute();
                        $categories = $stmt->fetchAll();
                        foreach ($categories as $category):
                        ?>
                        <li><a href="?page=products&category=<?php echo $category['slug']; ?>" class="text-light text-decoration-none"><?php echo $category['name']; ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase mb-3">Account</h6>
                    <ul class="list-unstyled">
                        <?php if (isLoggedIn()): ?>
                            <li><a href="?page=profile" class="text-light text-decoration-none">My Profile</a></li>
                            <li><a href="?page=orders" class="text-light text-decoration-none">My Orders</a></li>
                            <li><a href="?page=cart" class="text-light text-decoration-none">Shopping Cart</a></li>
                        <?php else: ?>
                            <li><a href="?page=login" class="text-light text-decoration-none">Login</a></li>
                            <li><a href="?page=signup" class="text-light text-decoration-none">Sign Up</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="col-lg-2 col-md-6 mb-4">
                    <h6 class="text-uppercase mb-3">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="?page=contact" class="text-light text-decoration-none">Contact Us</a></li>
                        <li><a href="?page=faq" class="text-light text-decoration-none">Help Center</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Privacy Policy</a></li>
                        <li><a href="#" class="text-light text-decoration-none">Terms of Service</a></li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0 text-light">&copy; <?php echo date('Y'); ?> HandCraft Woods. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="payment-methods">
                        <i class="fab fa-cc-visa text-light me-2"></i>
                        <i class="fab fa-cc-mastercard text-light me-2"></i>
                        <i class="fab fa-cc-paypal text-light me-2"></i>
                        <i class="fab fa-cc-stripe text-light"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Loading Spinner -->
    <div id="loading-spinner" class="d-none">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toast-container"></div>

    <!-- MDBootstrap JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/6.4.2/mdb.min.js"></script>
    <!-- Custom JS -->
    <script src="assets/js/app.js"></script>
    
    <!-- Page-specific scripts -->
    <?php if (isset($page_scripts)): ?>
        <?php foreach ($page_scripts as $script): ?>
            <script src="<?php echo $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>

    <script>
        // Initialize theme
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
            updateThemeIcons(savedTheme);
        });

        // Theme toggle functionality
        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            document.documentElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcons(newTheme);
        }

        function updateThemeIcons(theme) {
            const icons = document.querySelectorAll('#theme-icon, #mobile-theme-icon');
            icons.forEach(icon => {
                icon.className = theme === 'light' ? 'fas fa-moon' : 'fas fa-sun';
            });
        }

        // Add event listeners for theme toggles
        document.getElementById('theme-toggle')?.addEventListener('click', toggleTheme);
        document.getElementById('mobile-theme-toggle')?.addEventListener('click', toggleTheme);

        // Update cart counts
        function updateCartCounts(count) {
            document.querySelectorAll('#cart-count, #mobile-cart-count, #bottom-nav-cart-count').forEach(el => {
                el.textContent = count;
                el.style.display = count > 0 ? 'inline' : 'none';
            });
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const toastContainer = document.getElementById('toast-container');
            const toastId = 'toast-' + Date.now();
            
            const toastHTML = `
                <div id="${toastId}" class="toast align-items-center text-white bg-${type === 'error' ? 'danger' : type === 'success' ? 'success' : 'primary'} border-0" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">${message}</div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-mdb-dismiss="toast"></button>
                    </div>
                </div>
            `;
            
            toastContainer.insertAdjacentHTML('beforeend', toastHTML);
            
            const toastElement = document.getElementById(toastId);
            const toast = new mdb.Toast(toastElement);
            toast.show();
            
            // Remove toast element after it's hidden
            toastElement.addEventListener('hidden.mdb.toast', function() {
                toastElement.remove();
            });
        }

        // Show/hide loading spinner
        function showLoading() {
            document.getElementById('loading-spinner').classList.remove('d-none');
        }

        function hideLoading() {
            document.getElementById('loading-spinner').classList.add('d-none');
        }
    </script>
</body>
</html>
