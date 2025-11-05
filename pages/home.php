<?php
$page_title = 'Home';

// Get featured products
$featured_products = getProducts(['featured' => true, 'limit' => 8]);

// Get categories
$stmt = $pdo->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
$stmt->execute();
$categories = $stmt->fetchAll();

// Get testimonials (you can add a testimonials table later)
$testimonials = [
    [
        'name' => 'Sarah Johnson',
        'text' => 'Amazing quality wood textures! Perfect for my architectural projects.',
        'rating' => 5,
        'image' => 'testimonial1.jpg'
    ],
    [
        'name' => 'Mike Chen',
        'text' => 'The furniture designs are incredibly detailed. Saved me hours of work!',
        'rating' => 5,
        'image' => 'testimonial2.jpg'
    ],
    [
        'name' => 'Emma Davis',
        'text' => 'Great collection of woodworking patterns. Highly recommended!',
        'rating' => 5,
        'image' => 'testimonial3.jpg'
    ]
];
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6">
                <div class="hero-content">
                    <h1 class="display-4 fw-bold mb-4 fade-in">
                        Premium <span class="text-warning">Wood Craft</span> Products
                    </h1>
                    <p class="lead mb-4 fade-in">
                        Discover our collection of high-quality digital wood craft products, 
                        perfect for designers, architects, and woodworking enthusiasts.
                    </p>
                    <div class="d-flex flex-column flex-sm-row gap-3 fade-in">
                        <a href="?page=products" class="btn btn-warning btn-lg">
                            <i class="fas fa-search me-2"></i>Explore Products
                        </a>
                        <a href="?page=faq" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-question-circle me-2"></i>Learn More
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image fade-in">
                    <i class="fas fa-tree fa-10x text-warning opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold text-wood mb-3">Why Choose HandCraft Woods?</h2>
                <p class="lead text-muted">Premium quality digital products for all your woodworking needs</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center border-0 shadow-wood">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-download fa-3x text-wood"></i>
                        </div>
                        <h5 class="card-title">Instant Download</h5>
                        <p class="card-text text-muted">
                            Get immediate access to your purchased products. No waiting, no delays.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center border-0 shadow-wood">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-award fa-3x text-wood"></i>
                        </div>
                        <h5 class="card-title">Premium Quality</h5>
                        <p class="card-text text-muted">
                            High-resolution textures, detailed blueprints, and professional-grade patterns.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center border-0 shadow-wood">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-headset fa-3x text-wood"></i>
                        </div>
                        <h5 class="card-title">24/7 Support</h5>
                        <p class="card-text text-muted">
                            Our dedicated support team is here to help you with any questions.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center border-0 shadow-wood">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-shield-alt fa-3x text-wood"></i>
                        </div>
                        <h5 class="card-title">Secure Payments</h5>
                        <p class="card-text text-muted">
                            Multiple payment options with bank-level security for your peace of mind.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center border-0 shadow-wood">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-mobile-alt fa-3x text-wood"></i>
                        </div>
                        <h5 class="card-title">Mobile Friendly</h5>
                        <p class="card-text text-muted">
                            Access your purchases from any device, anywhere, anytime.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="card h-100 text-center border-0 shadow-wood">
                    <div class="card-body p-4">
                        <div class="feature-icon mb-3">
                            <i class="fas fa-sync-alt fa-3x text-wood"></i>
                        </div>
                        <h5 class="card-title">Regular Updates</h5>
                        <p class="card-text text-muted">
                            New products added regularly to keep your collection fresh and current.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold text-wood mb-3">Browse Categories</h2>
                <p class="lead text-muted">Find exactly what you're looking for</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($categories as $category): ?>
            <div class="col-lg-3 col-md-6">
                <a href="?page=products&category=<?php echo $category['slug']; ?>" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm category-card">
                        <div class="card-body text-center p-4">
                            <div class="category-icon mb-3">
                                <i class="fas fa-<?php 
                                    echo $category['slug'] === 'wood-crafts' ? 'hammer' : 
                                        ($category['slug'] === 'furniture' ? 'chair' : 
                                        ($category['slug'] === 'decorative-items' ? 'star' : 'tools')); 
                                ?> fa-3x text-wood"></i>
                            </div>
                            <h5 class="card-title text-wood"><?php echo htmlspecialchars($category['name']); ?></h5>
                            <p class="card-text text-muted"><?php echo htmlspecialchars($category['description']); ?></p>
                            <div class="mt-3">
                                <span class="btn btn-outline-wood btn-sm">Explore <i class="fas fa-arrow-right ms-1"></i></span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<?php if (!empty($featured_products)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold text-wood mb-3">Featured Products</h2>
                <p class="lead text-muted">Our most popular and highest-rated products</p>
            </div>
        </div>
        
        <div class="row g-4" id="featured-products">
            <?php foreach ($featured_products as $product): ?>
            <div class="col-lg-3 col-md-6">
                <div class="card product-card h-100 border-0 shadow-sm">
                    <div class="position-relative">
                        <img src="assets/uploads/products/<?php echo $product['featured_image']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($product['title']); ?>"
                             style="height: 200px; object-fit: cover;">
                        <span class="badge bg-warning position-absolute top-0 end-0 m-2">Featured</span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h6>
                        <p class="card-text text-muted small flex-grow-1">
                            <?php echo htmlspecialchars($product['short_description']); ?>
                        </p>
                        <div class="mt-auto">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="price fw-bold text-wood">
                                    <?php echo formatCurrency($product['price']); ?>
                                </span>
                                <div class="text-warning">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <i class="fas fa-star"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="d-grid gap-2">
                                <a href="?page=product-detail&slug=<?php echo $product['slug']; ?>" 
                                   class="btn btn-outline-wood btn-sm">
                                    View Details
                                </a>
                                <button class="btn btn-wood btn-sm" 
                                        onclick="addToCart(<?php echo $product['id']; ?>)"
                                        data-product-id="<?php echo $product['id']; ?>">
                                    <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="?page=products" class="btn btn-wood btn-lg">
                View All Products <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Testimonials Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center mb-5">
            <div class="col-12">
                <h2 class="display-5 fw-bold text-wood mb-3">What Our Customers Say</h2>
                <p class="lead text-muted">Join thousands of satisfied customers</p>
            </div>
        </div>
        
        <div class="row g-4">
            <?php foreach ($testimonials as $testimonial): ?>
            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="testimonial-avatar mb-3">
                            <div class="rounded-circle bg-wood text-white d-inline-flex align-items-center justify-content-center" 
                                 style="width: 60px; height: 60px;">
                                <i class="fas fa-user fa-lg"></i>
                            </div>
                        </div>
                        <div class="mb-3 text-warning">
                            <?php for ($i = 0; $i < $testimonial['rating']; $i++): ?>
                                <i class="fas fa-star"></i>
                            <?php endfor; ?>
                        </div>
                        <blockquote class="blockquote mb-3">
                            <p class="mb-0 fst-italic">"<?php echo htmlspecialchars($testimonial['text']); ?>"</p>
                        </blockquote>
                        <footer class="blockquote-footer">
                            <strong><?php echo htmlspecialchars($testimonial['name']); ?></strong>
                        </footer>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-wood text-white">
    <div class="container">
        <div class="row text-center">
            <div class="col-12">
                <h2 class="display-5 fw-bold mb-3">Ready to Get Started?</h2>
                <p class="lead mb-4">
                    Join our community of designers and craftsmen. Start exploring our premium collection today!
                </p>
                <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                    <?php if (!isLoggedIn()): ?>
                        <a href="?page=signup" class="btn btn-warning btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Sign Up Free
                        </a>
                        <a href="?page=products" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-eye me-2"></i>Browse Products
                        </a>
                    <?php else: ?>
                        <a href="?page=products" class="btn btn-warning btn-lg">
                            <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                        </a>
                        <a href="?page=profile" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user me-2"></i>My Account
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center g-4">
            <div class="col-lg-3 col-6">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-wood mb-0">500+</h3>
                    <p class="text-muted mb-0">Digital Products</p>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-wood mb-0">10K+</h3>
                    <p class="text-muted mb-0">Happy Customers</p>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-wood mb-0">50K+</h3>
                    <p class="text-muted mb-0">Downloads</p>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="stat-item">
                    <h3 class="display-4 fw-bold text-wood mb-0">24/7</h3>
                    <p class="text-muted mb-0">Support</p>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.btn-wood {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.btn-wood:hover {
    background-color: var(--secondary-color);
    border-color: var(--secondary-color);
    color: white;
}

.btn-outline-wood {
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.btn-outline-wood:hover {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.category-card {
    transition: all 0.3s ease;
}

.category-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.min-vh-50 {
    min-height: 50vh;
}

@media (max-width: 991.98px) {
    .hero-section {
        padding: 2rem 0;
    }
    
    .display-4 {
        font-size: 2rem;
    }
    
    .display-5 {
        font-size: 1.5rem;
    }
}
</style>
