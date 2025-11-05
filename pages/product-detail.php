<?php
$slug = sanitize($_GET['slug'] ?? '');

if (empty($slug)) {
    redirect('?page=products');
}

// Get product details
$product = getProduct($slug);

if (!$product) {
    redirect('?page=products');
}

$page_title = $product['title'];

// Increment view count
incrementProductViews($product['id']);

// Get related products
$related_products = getProducts([
    'category' => $product['category_id'],
    'limit' => 4
]);

// Remove current product from related products
$related_products = array_filter($related_products, function($p) use ($product) {
    return $p['id'] != $product['id'];
});

// Get product gallery (if exists)
$gallery = [];
if (!empty($product['gallery'])) {
    $gallery = json_decode($product['gallery'], true) ?: [];
}
?>

<div class="container">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="?page=home" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="?page=products" class="text-decoration-none">Products</a></li>
            <?php if ($product['category_name']): ?>
                <li class="breadcrumb-item">
                    <a href="?page=products&category=<?php echo $product['category_id']; ?>" class="text-decoration-none">
                        <?php echo htmlspecialchars($product['category_name']); ?>
                    </a>
                </li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['title']); ?></li>
        </ol>
    </nav>
    
    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-6 mb-4">
            <div class="product-images">
                <!-- Main Image -->
                <div class="main-image mb-3">
                    <img src="assets/uploads/products/<?php echo $product['featured_image']; ?>" 
                         class="img-fluid rounded shadow-sm" 
                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                         id="main-product-image"
                         style="width: 100%; height: 400px; object-fit: cover;">
                </div>
                
                <!-- Gallery Thumbnails -->
                <?php if (!empty($gallery)): ?>
                <div class="image-gallery">
                    <div class="row g-2">
                        <div class="col-3">
                            <img src="assets/uploads/products/<?php echo $product['featured_image']; ?>" 
                                 class="img-fluid rounded gallery-thumb active" 
                                 alt="Main image"
                                 onclick="changeMainImage(this.src)"
                                 style="height: 80px; object-fit: cover; cursor: pointer;">
                        </div>
                        <?php foreach ($gallery as $image): ?>
                        <div class="col-3">
                            <img src="assets/uploads/products/<?php echo $image; ?>" 
                                 class="img-fluid rounded gallery-thumb" 
                                 alt="Gallery image"
                                 onclick="changeMainImage(this.src)"
                                 style="height: 80px; object-fit: cover; cursor: pointer;">
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Product Details -->
        <div class="col-lg-6">
            <div class="product-details">
                <!-- Title and Category -->
                <div class="mb-3">
                    <?php if ($product['featured']): ?>
                        <span class="badge bg-warning mb-2">Featured</span>
                    <?php endif; ?>
                    <h1 class="h3 mb-2"><?php echo htmlspecialchars($product['title']); ?></h1>
                    <?php if ($product['category_name']): ?>
                        <p class="text-muted mb-0">
                            <i class="fas fa-tag me-1"></i>
                            <a href="?page=products&category=<?php echo $product['category_id']; ?>" class="text-decoration-none">
                                <?php echo htmlspecialchars($product['category_name']); ?>
                            </a>
                        </p>
                    <?php endif; ?>
                </div>
                
                <!-- Price -->
                <div class="price-section mb-4">
                    <?php if ($product['sale_price']): ?>
                        <div class="d-flex align-items-center gap-3">
                            <span class="h4 text-danger mb-0 fw-bold">
                                <?php echo formatCurrency($product['sale_price']); ?>
                            </span>
                            <span class="text-decoration-line-through text-muted">
                                <?php echo formatCurrency($product['price']); ?>
                            </span>
                            <span class="badge bg-danger">
                                <?php echo round((($product['price'] - $product['sale_price']) / $product['price']) * 100); ?>% OFF
                            </span>
                        </div>
                    <?php else: ?>
                        <span class="h4 text-wood mb-0 fw-bold">
                            <?php echo formatCurrency($product['price']); ?>
                        </span>
                    <?php endif; ?>
                </div>
                
                <!-- Short Description -->
                <?php if ($product['short_description']): ?>
                <div class="short-description mb-4">
                    <p class="lead"><?php echo htmlspecialchars($product['short_description']); ?></p>
                </div>
                <?php endif; ?>
                
                <!-- Product Stats -->
                <div class="product-stats mb-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-item text-center p-3 bg-light rounded">
                                <i class="fas fa-eye text-wood fa-lg mb-2"></i>
                                <div class="fw-bold"><?php echo number_format($product['views']); ?></div>
                                <small class="text-muted">Views</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-item text-center p-3 bg-light rounded">
                                <i class="fas fa-download text-wood fa-lg mb-2"></i>
                                <div class="fw-bold"><?php echo number_format($product['downloads']); ?></div>
                                <small class="text-muted">Downloads</small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- File Info -->
                <?php if ($product['file_size']): ?>
                <div class="file-info mb-4">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h6 class="card-title mb-2">
                                <i class="fas fa-file me-2"></i>File Information
                            </h6>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted">File Size:</small>
                                    <div class="fw-bold"><?php echo $product['file_size']; ?></div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Download Limit:</small>
                                    <div class="fw-bold"><?php echo $product['download_limit']; ?> times</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Add to Cart -->
                <div class="purchase-section mb-4">
                    <div class="row g-2">
                        <div class="col-12 col-sm-8">
                            <button class="btn btn-wood btn-lg w-100" 
                                    onclick="addToCart(<?php echo $product['id']; ?>)"
                                    data-product-id="<?php echo $product['id']; ?>">
                                <i class="fas fa-cart-plus me-2"></i>Add to Cart
                            </button>
                        </div>
                        <div class="col-12 col-sm-4">
                            <button class="btn btn-outline-wood btn-lg w-100" onclick="buyNow(<?php echo $product['id']; ?>)">
                                <i class="fas fa-bolt me-2"></i>Buy Now
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Social Share -->
                <div class="social-share">
                    <h6 class="mb-2">Share this product:</h6>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary btn-sm" onclick="shareProduct('facebook')">
                            <i class="fab fa-facebook-f"></i>
                        </button>
                        <button class="btn btn-outline-info btn-sm" onclick="shareProduct('twitter')">
                            <i class="fab fa-twitter"></i>
                        </button>
                        <button class="btn btn-outline-success btn-sm" onclick="shareProduct('whatsapp')">
                            <i class="fab fa-whatsapp"></i>
                        </button>
                        <button class="btn btn-outline-secondary btn-sm" onclick="copyProductLink()">
                            <i class="fas fa-link"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Product Description -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="product-description">
                <nav>
                    <div class="nav nav-tabs" id="nav-tab" role="tablist">
                        <button class="nav-link active" id="nav-description-tab" data-mdb-toggle="tab" data-mdb-target="#nav-description" type="button" role="tab">
                            Description
                        </button>
                        <button class="nav-link" id="nav-details-tab" data-mdb-toggle="tab" data-mdb-target="#nav-details" type="button" role="tab">
                            Details
                        </button>
                        <button class="nav-link" id="nav-reviews-tab" data-mdb-toggle="tab" data-mdb-target="#nav-reviews" type="button" role="tab">
                            Reviews
                        </button>
                    </div>
                </nav>
                <div class="tab-content" id="nav-tabContent">
                    <!-- Description Tab -->
                    <div class="tab-pane fade show active" id="nav-description" role="tabpanel">
                        <div class="p-4">
                            <?php if ($product['description']): ?>
                                <div class="product-description-content">
                                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                                </div>
                            <?php else: ?>
                                <p class="text-muted">No detailed description available.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Details Tab -->
                    <div class="tab-pane fade" id="nav-details" role="tabpanel">
                        <div class="p-4">
                            <div class="row">
                                <div class="col-md-6">
                                    <h6>Product Information</h6>
                                    <table class="table table-borderless">
                                        <tr>
                                            <td class="text-muted">Category:</td>
                                            <td><?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">File Size:</td>
                                            <td><?php echo $product['file_size'] ?? 'N/A'; ?></td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Download Limit:</td>
                                            <td><?php echo $product['download_limit']; ?> times</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Added:</td>
                                            <td><?php echo date('F j, Y', strtotime($product['created_at'])); ?></td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <h6>Features</h6>
                                    <ul class="list-unstyled">
                                        <li><i class="fas fa-check text-success me-2"></i>Instant Download</li>
                                        <li><i class="fas fa-check text-success me-2"></i>High Quality Files</li>
                                        <li><i class="fas fa-check text-success me-2"></i>Commercial License</li>
                                        <li><i class="fas fa-check text-success me-2"></i>24/7 Support</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reviews Tab -->
                    <div class="tab-pane fade" id="nav-reviews" role="tabpanel">
                        <div class="p-4">
                            <div class="text-center py-4">
                                <i class="fas fa-star fa-3x text-muted mb-3"></i>
                                <h5>No reviews yet</h5>
                                <p class="text-muted">Be the first to review this product!</p>
                                <?php if (isLoggedIn()): ?>
                                    <button class="btn btn-wood">Write a Review</button>
                                <?php else: ?>
                                    <a href="?page=login" class="btn btn-wood">Login to Review</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($related_products)): ?>
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="mb-4">Related Products</h3>
            <div class="row g-4">
                <?php foreach (array_slice($related_products, 0, 4) as $related): ?>
                <div class="col-lg-3 col-md-6">
                    <div class="card product-card h-100 shadow-sm">
                        <img src="assets/uploads/products/<?php echo $related['featured_image']; ?>" 
                             class="card-img-top" 
                             alt="<?php echo htmlspecialchars($related['title']); ?>"
                             style="height: 180px; object-fit: cover;">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title"><?php echo htmlspecialchars($related['title']); ?></h6>
                            <p class="card-text text-muted small flex-grow-1">
                                <?php echo htmlspecialchars(substr($related['short_description'], 0, 80)) . '...'; ?>
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-bold text-wood">
                                        <?php echo formatCurrency($related['price']); ?>
                                    </span>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="?page=product-detail&slug=<?php echo $related['slug']; ?>" 
                                       class="btn btn-outline-wood btn-sm">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<style>
.gallery-thumb {
    border: 2px solid transparent;
    transition: all 0.3s ease;
}

.gallery-thumb:hover,
.gallery-thumb.active {
    border-color: var(--primary-color);
    opacity: 0.8;
}

.product-stats .stat-item {
    transition: all 0.3s ease;
}

.product-stats .stat-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

.nav-tabs .nav-link {
    color: var(--text-primary);
    border-color: var(--border-color);
}

.nav-tabs .nav-link.active {
    color: var(--primary-color);
    border-color: var(--border-color) var(--border-color) var(--primary-color);
}

.tab-content {
    border: 1px solid var(--border-color);
    border-top: none;
    background-color: var(--card-bg);
}

@media (max-width: 991.98px) {
    .product-images .main-image {
        margin-bottom: 1rem;
    }
    
    .product-details {
        margin-top: 1rem;
    }
    
    .purchase-section .row {
        flex-direction: column;
    }
    
    .purchase-section .col-12 {
        margin-bottom: 0.5rem;
    }
}
</style>

<script>
function changeMainImage(src) {
    document.getElementById('main-product-image').src = src;
    
    // Update active thumbnail
    document.querySelectorAll('.gallery-thumb').forEach(thumb => {
        thumb.classList.remove('active');
    });
    event.target.classList.add('active');
}

function buyNow(productId) {
    // Add to cart and redirect to checkout
    addToCart(productId);
    setTimeout(() => {
        window.location.href = '?page=checkout';
    }, 1000);
}

function shareProduct(platform) {
    const url = encodeURIComponent(window.location.href);
    const title = encodeURIComponent(document.title);
    
    let shareUrl = '';
    
    switch(platform) {
        case 'facebook':
            shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}`;
            break;
        case 'twitter':
            shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${title}`;
            break;
        case 'whatsapp':
            shareUrl = `https://wa.me/?text=${title} ${url}`;
            break;
    }
    
    if (shareUrl) {
        window.open(shareUrl, '_blank', 'width=600,height=400');
    }
}

function copyProductLink() {
    navigator.clipboard.writeText(window.location.href).then(() => {
        showToast('Product link copied to clipboard!', 'success');
    }).catch(() => {
        showToast('Failed to copy link', 'error');
    });
}

// Initialize tabs
document.addEventListener('DOMContentLoaded', function() {
    // Auto-scroll to product on mobile after image load
    if (window.innerWidth < 992) {
        const mainImage = document.getElementById('main-product-image');
        if (mainImage) {
            mainImage.addEventListener('load', function() {
                setTimeout(() => {
                    document.querySelector('.product-details').scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }, 500);
            });
        }
    }
});
</script>
