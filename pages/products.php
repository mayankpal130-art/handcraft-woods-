<?php
$page_title = 'Products';

// Get filter parameters
$search = sanitize($_GET['search'] ?? '');
$category = sanitize($_GET['category'] ?? '');
$min_price = (float)($_GET['min_price'] ?? 0);
$max_price = (float)($_GET['max_price'] ?? 0);
$sort = sanitize($_GET['sort'] ?? 'newest');
$page_num = (int)($_GET['page_num'] ?? 1);
$per_page = 12;

// Build filters array
$filters = [];
if (!empty($search)) $filters['search'] = $search;
if (!empty($category)) $filters['category'] = $category;
if ($min_price > 0) $filters['min_price'] = $min_price;
if ($max_price > 0) $filters['max_price'] = $max_price;
$filters['sort'] = $sort;
$filters['limit'] = $per_page;
$filters['offset'] = ($page_num - 1) * $per_page;

// Get products
$products = getProducts($filters);

// Get total count for pagination
$count_filters = $filters;
unset($count_filters['limit'], $count_filters['offset']);
$total_products = count(getProducts($count_filters));
$total_pages = ceil($total_products / $per_page);

// Get categories for filter
$stmt = $pdo->prepare("SELECT * FROM categories WHERE status = 'active' ORDER BY name");
$stmt->execute();
$categories = $stmt->fetchAll();

// Get price range
$stmt = $pdo->prepare("SELECT MIN(price) as min_price, MAX(price) as max_price FROM products WHERE status = 'active'");
$stmt->execute();
$price_range = $stmt->fetch();
?>

<div class="container-fluid">
    <div class="row">
        <!-- Desktop Sidebar Filters -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="filters-sidebar sticky-top" style="top: calc(var(--desktop-header-height) + 1rem);">
                <div class="filters-section">
                    <h5 class="mb-3">
                        <i class="fas fa-filter me-2"></i>Filters
                    </h5>
                    
                    <form id="filter-form" method="GET">
                        <input type="hidden" name="page" value="products">
                        
                        <!-- Search -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Search</label>
                            <div class="search-box">
                                <input type="text" 
                                       class="form-control" 
                                       id="search-input" 
                                       name="search" 
                                       value="<?php echo htmlspecialchars($search); ?>"
                                       placeholder="Search products...">
                                <i class="fas fa-search search-icon"></i>
                            </div>
                        </div>
                        
                        <!-- Categories -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Categories</label>
                            <div class="category-list">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="category" value="" id="cat-all" <?php echo empty($category) ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="cat-all">All Categories</label>
                                </div>
                                <?php foreach ($categories as $cat): ?>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="category" value="<?php echo $cat['id']; ?>" id="cat-<?php echo $cat['id']; ?>" <?php echo $category == $cat['id'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="cat-<?php echo $cat['id']; ?>">
                                        <?php echo htmlspecialchars($cat['name']); ?>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        
                        <!-- Price Range -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Price Range</label>
                            <div class="price-range">
                                <input type="number" 
                                       class="form-control form-control-sm" 
                                       name="min_price" 
                                       placeholder="Min" 
                                       value="<?php echo $min_price > 0 ? $min_price : ''; ?>"
                                       min="0" 
                                       max="<?php echo $price_range['max_price']; ?>">
                                <span class="mx-2">to</span>
                                <input type="number" 
                                       class="form-control form-control-sm" 
                                       name="max_price" 
                                       placeholder="Max" 
                                       value="<?php echo $max_price > 0 ? $max_price : ''; ?>"
                                       min="0" 
                                       max="<?php echo $price_range['max_price']; ?>">
                            </div>
                            <small class="text-muted">
                                Range: <?php echo formatCurrency($price_range['min_price']); ?> - <?php echo formatCurrency($price_range['max_price']); ?>
                            </small>
                        </div>
                        
                        <!-- Sort -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Sort By</label>
                            <select class="form-select" name="sort" id="sort-select">
                                <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                                <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                                <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                                <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                                <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                            </select>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-wood">Apply Filters</button>
                            <a href="?page=products" class="btn btn-outline-secondary">Clear All</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Mobile Filters Toggle -->
            <div class="d-lg-none mb-3">
                <button class="btn btn-outline-wood w-100" type="button" data-mdb-toggle="offcanvas" data-mdb-target="#mobileFilters">
                    <i class="fas fa-filter me-2"></i>Filters & Search
                </button>
            </div>
            
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">
                        <?php if (!empty($search)): ?>
                            Search Results for "<?php echo htmlspecialchars($search); ?>"
                        <?php elseif (!empty($category)): ?>
                            <?php
                            $cat_name = '';
                            foreach ($categories as $cat) {
                                if ($cat['id'] == $category) {
                                    $cat_name = $cat['name'];
                                    break;
                                }
                            }
                            echo htmlspecialchars($cat_name);
                            ?>
                        <?php else: ?>
                            All Products
                        <?php endif; ?>
                    </h1>
                    <p class="text-muted mb-0"><?php echo $total_products; ?> products found</p>
                </div>
                
                <!-- Quick Sort (Mobile) -->
                <div class="d-lg-none">
                    <select class="form-select form-select-sm" onchange="window.location.href='?page=products&sort=' + this.value + '<?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . $category : ''; ?>'">
                        <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest</option>
                        <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price ↑</option>
                        <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price ↓</option>
                        <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Popular</option>
                    </select>
                </div>
            </div>
            
            <!-- Active Filters -->
            <?php if (!empty($search) || !empty($category) || $min_price > 0 || $max_price > 0): ?>
            <div class="active-filters mb-3">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <span class="text-muted">Active filters:</span>
                    
                    <?php if (!empty($search)): ?>
                    <span class="badge bg-wood">
                        Search: <?php echo htmlspecialchars($search); ?>
                        <a href="<?php echo '?page=products' . (!empty($category) ? '&category=' . $category : '') . ($min_price > 0 ? '&min_price=' . $min_price : '') . ($max_price > 0 ? '&max_price=' . $max_price : ''); ?>" class="text-white ms-1">×</a>
                    </span>
                    <?php endif; ?>
                    
                    <?php if (!empty($category)): ?>
                    <span class="badge bg-wood">
                        Category: <?php echo htmlspecialchars($cat_name ?? 'Unknown'); ?>
                        <a href="<?php echo '?page=products' . (!empty($search) ? '&search=' . urlencode($search) : '') . ($min_price > 0 ? '&min_price=' . $min_price : '') . ($max_price > 0 ? '&max_price=' . $max_price : ''); ?>" class="text-white ms-1">×</a>
                    </span>
                    <?php endif; ?>
                    
                    <?php if ($min_price > 0 || $max_price > 0): ?>
                    <span class="badge bg-wood">
                        Price: <?php echo $min_price > 0 ? formatCurrency($min_price) : '0'; ?> - <?php echo $max_price > 0 ? formatCurrency($max_price) : '∞'; ?>
                        <a href="<?php echo '?page=products' . (!empty($search) ? '&search=' . urlencode($search) : '') . (!empty($category) ? '&category=' . $category : ''); ?>" class="text-white ms-1">×</a>
                    </span>
                    <?php endif; ?>
                    
                    <a href="?page=products" class="btn btn-outline-secondary btn-sm">Clear All</a>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Products Grid -->
            <?php if (empty($products)): ?>
            <div class="text-center py-5">
                <i class="fas fa-search fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No products found</h4>
                <p class="text-muted">Try adjusting your search criteria or browse all products.</p>
                <a href="?page=products" class="btn btn-wood">View All Products</a>
            </div>
            <?php else: ?>
            <div class="row g-4" id="product-grid">
                <?php foreach ($products as $product): ?>
                <!-- Desktop Product Card -->
                <div class="col-lg-4 col-md-6 d-none d-md-block">
                    <div class="card product-card h-100 shadow-sm">
                        <div class="position-relative">
                            <img src="assets/uploads/products/<?php echo $product['featured_image']; ?>" 
                                 class="card-img-top lazy" 
                                 alt="<?php echo htmlspecialchars($product['title']); ?>"
                                 style="height: 200px; object-fit: cover;">
                            <?php if ($product['featured']): ?>
                                <span class="badge bg-warning position-absolute top-0 end-0 m-2">Featured</span>
                            <?php endif; ?>
                            <?php if ($product['sale_price']): ?>
                                <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title"><?php echo htmlspecialchars($product['title']); ?></h6>
                            <p class="card-text text-muted small flex-grow-1">
                                <?php echo htmlspecialchars($product['short_description']); ?>
                            </p>
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div class="price">
                                        <?php if ($product['sale_price']): ?>
                                            <span class="text-decoration-line-through text-muted me-2">
                                                <?php echo formatCurrency($product['price']); ?>
                                            </span>
                                            <span class="fw-bold text-danger">
                                                <?php echo formatCurrency($product['sale_price']); ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="fw-bold text-wood">
                                                <?php echo formatCurrency($product['price']); ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <small class="text-muted">
                                        <i class="fas fa-eye me-1"></i><?php echo $product['views']; ?>
                                    </small>
                                </div>
                                <div class="d-grid gap-2">
                                    <a href="?page=product-detail&slug=<?php echo $product['slug']; ?>" 
                                       class="btn btn-outline-wood btn-sm">
                                        <i class="fas fa-eye me-1"></i>View Details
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
                
                <!-- Mobile Product Card -->
                <div class="col-12 d-md-none">
                    <div class="card mobile-product-card shadow-sm">
                        <div class="row g-0">
                            <div class="col-4">
                                <div class="position-relative">
                                    <img src="assets/uploads/products/<?php echo $product['featured_image']; ?>" 
                                         class="card-img-top lazy" 
                                         alt="<?php echo htmlspecialchars($product['title']); ?>"
                                         style="height: 120px; width: 100%; object-fit: cover;">
                                    <?php if ($product['featured']): ?>
                                        <span class="badge bg-warning position-absolute top-0 end-0 m-1" style="font-size: 0.6rem;">Featured</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-8">
                                <div class="card-body p-3">
                                    <h6 class="card-title mb-1"><?php echo htmlspecialchars($product['title']); ?></h6>
                                    <p class="card-text text-muted small mb-2" style="font-size: 0.8rem;">
                                        <?php echo htmlspecialchars(substr($product['short_description'], 0, 60)) . '...'; ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="price">
                                            <?php if ($product['sale_price']): ?>
                                                <small class="text-decoration-line-through text-muted me-1">
                                                    <?php echo formatCurrency($product['price']); ?>
                                                </small>
                                                <span class="fw-bold text-danger">
                                                    <?php echo formatCurrency($product['sale_price']); ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="fw-bold text-wood">
                                                    <?php echo formatCurrency($product['price']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted">
                                            <i class="fas fa-eye me-1"></i><?php echo $product['views']; ?>
                                        </small>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="?page=product-detail&slug=<?php echo $product['slug']; ?>" 
                                           class="btn btn-outline-wood btn-sm flex-fill">
                                            View
                                        </a>
                                        <button class="btn btn-wood btn-sm" 
                                                onclick="addToCart(<?php echo $product['id']; ?>)"
                                                data-product-id="<?php echo $product['id']; ?>">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
            <nav class="mt-5" aria-label="Products pagination">
                <ul class="pagination justify-content-center">
                    <?php if ($page_num > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=products&page_num=<?php echo $page_num - 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . $category : ''; ?><?php echo $min_price > 0 ? '&min_price=' . $min_price : ''; ?><?php echo $max_price > 0 ? '&max_price=' . $max_price : ''; ?>&sort=<?php echo $sort; ?>">
                                <i class="fas fa-chevron-left"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <?php
                    $start_page = max(1, $page_num - 2);
                    $end_page = min($total_pages, $page_num + 2);
                    
                    for ($i = $start_page; $i <= $end_page; $i++):
                    ?>
                        <li class="page-item <?php echo $i === $page_num ? 'active' : ''; ?>">
                            <a class="page-link" href="?page=products&page_num=<?php echo $i; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . $category : ''; ?><?php echo $min_price > 0 ? '&min_price=' . $min_price : ''; ?><?php echo $max_price > 0 ? '&max_price=' . $max_price : ''; ?>&sort=<?php echo $sort; ?>">
                                <?php echo $i; ?>
                            </a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($page_num < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=products&page_num=<?php echo $page_num + 1; ?><?php echo !empty($search) ? '&search=' . urlencode($search) : ''; ?><?php echo !empty($category) ? '&category=' . $category : ''; ?><?php echo $min_price > 0 ? '&min_price=' . $min_price : ''; ?><?php echo $max_price > 0 ? '&max_price=' . $max_price : ''; ?>&sort=<?php echo $sort; ?>">
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Mobile Filters Offcanvas -->
<div class="offcanvas offcanvas-start d-lg-none" tabindex="-1" id="mobileFilters">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Filters & Search</h5>
        <button type="button" class="btn-close" data-mdb-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form method="GET">
            <input type="hidden" name="page" value="products">
            
            <!-- Mobile Search -->
            <div class="mb-4">
                <label class="form-label fw-bold">Search</label>
                <input type="text" 
                       class="form-control" 
                       name="search" 
                       value="<?php echo htmlspecialchars($search); ?>"
                       placeholder="Search products...">
            </div>
            
            <!-- Mobile Categories -->
            <div class="mb-4">
                <label class="form-label fw-bold">Categories</label>
                <select class="form-select" name="category">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $category == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Mobile Price Range -->
            <div class="mb-4">
                <label class="form-label fw-bold">Price Range</label>
                <div class="row g-2">
                    <div class="col-6">
                        <input type="number" 
                               class="form-control" 
                               name="min_price" 
                               placeholder="Min Price" 
                               value="<?php echo $min_price > 0 ? $min_price : ''; ?>">
                    </div>
                    <div class="col-6">
                        <input type="number" 
                               class="form-control" 
                               name="max_price" 
                               placeholder="Max Price" 
                               value="<?php echo $max_price > 0 ? $max_price : ''; ?>">
                    </div>
                </div>
            </div>
            
            <!-- Mobile Sort -->
            <div class="mb-4">
                <label class="form-label fw-bold">Sort By</label>
                <select class="form-select" name="sort">
                    <option value="newest" <?php echo $sort === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                    <option value="price_low" <?php echo $sort === 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                    <option value="price_high" <?php echo $sort === 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                    <option value="popular" <?php echo $sort === 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                    <option value="name" <?php echo $sort === 'name' ? 'selected' : ''; ?>>Name A-Z</option>
                </select>
            </div>
            
            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-wood">Apply Filters</button>
                <a href="?page=products" class="btn btn-outline-secondary">Clear All</a>
            </div>
        </form>
    </div>
</div>

<style>
.filters-sidebar {
    padding-right: 1rem;
}

.category-list {
    max-height: 200px;
    overflow-y: auto;
}

.active-filters .badge a {
    text-decoration: none;
}

.active-filters .badge a:hover {
    opacity: 0.8;
}

.pagination .page-link {
    color: var(--primary-color);
    border-color: var(--border-color);
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.pagination .page-link:hover {
    color: var(--secondary-color);
    background-color: var(--bg-secondary);
}

@media (max-width: 991.98px) {
    .mobile-product-card {
        margin-bottom: 1rem;
    }
    
    .mobile-product-card .card-body {
        padding: 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-submit filters on change (desktop)
    const filterInputs = document.querySelectorAll('#filter-form input, #filter-form select');
    filterInputs.forEach(input => {
        if (input.type === 'text') {
            // Debounce text inputs
            let timeout;
            input.addEventListener('input', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    document.getElementById('filter-form').submit();
                }, 500);
            });
        } else {
            input.addEventListener('change', function() {
                document.getElementById('filter-form').submit();
            });
        }
    });
});
</script>
