<?php
$page_title = 'Frequently Asked Questions';
?>

<div class="container-fluid">
    <!-- Hero Section -->
    <div class="hero-section bg-wood text-white py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold mb-3">FAQ</h1>
                    <p class="lead mb-4">
                        Find answers to commonly asked questions about our wood craft products, 
                        downloads, and services.
                    </p>
                </div>
                <div class="col-lg-6 text-center">
                    <i class="fas fa-question-circle fa-5x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- FAQ Content -->
    <div class="container py-5">
        <div class="row">
            <!-- FAQ Categories -->
            <div class="col-lg-3 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Categories</h5>
                    </div>
                    <div class="list-group list-group-flush">
                        <a href="#general" class="list-group-item list-group-item-action">
                            <i class="fas fa-info-circle me-2"></i>General
                        </a>
                        <a href="#products" class="list-group-item list-group-item-action">
                            <i class="fas fa-box me-2"></i>Products
                        </a>
                        <a href="#downloads" class="list-group-item list-group-item-action">
                            <i class="fas fa-download me-2"></i>Downloads
                        </a>
                        <a href="#account" class="list-group-item list-group-item-action">
                            <i class="fas fa-user me-2"></i>Account
                        </a>
                        <a href="#payment" class="list-group-item list-group-item-action">
                            <i class="fas fa-credit-card me-2"></i>Payment
                        </a>
                        <a href="#support" class="list-group-item list-group-item-action">
                            <i class="fas fa-life-ring me-2"></i>Support
                        </a>
                    </div>
                </div>
                
                <!-- Contact Card -->
                <div class="card shadow-sm mt-4">
                    <div class="card-body text-center">
                        <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
                        <h5>Still have questions?</h5>
                        <p class="text-muted">Contact our support team for personalized help.</p>
                        <a href="?page=contact" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i>Contact Us
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- FAQ Content -->
            <div class="col-lg-9">
                <!-- Search Box -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" class="form-control" id="faq-search" placeholder="Search FAQ...">
                        </div>
                    </div>
                </div>
                
                <!-- General Questions -->
                <div id="general" class="faq-section mb-5">
                    <h2 class="section-title">
                        <i class="fas fa-info-circle text-primary me-2"></i>General Questions
                    </h2>
                    
                    <div class="accordion" id="generalAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-mdb-toggle="collapse" data-mdb-target="#general1">
                                    What is HandCraft Woods?
                                </button>
                            </h3>
                            <div id="general1" class="accordion-collapse collapse show" data-mdb-parent="#generalAccordion">
                                <div class="accordion-body">
                                    HandCraft Woods is a premium digital marketplace for wood craft products, designs, and templates. We provide high-quality digital files for woodworkers, designers, and craft enthusiasts to create amazing projects.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#general2">
                                    Do I need special software to use your products?
                                </button>
                            </h3>
                            <div id="general2" class="accordion-collapse collapse" data-mdb-parent="#generalAccordion">
                                <div class="accordion-body">
                                    Most of our products are compatible with popular design software like AutoCAD, SketchUp, Adobe Illustrator, and CorelDRAW. Each product listing specifies the file formats and compatible software.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#general3">
                                    Are your products suitable for beginners?
                                </button>
                            </h3>
                            <div id="general3" class="accordion-collapse collapse" data-mdb-parent="#generalAccordion">
                                <div class="accordion-body">
                                    Yes! We offer products for all skill levels. Each product is clearly labeled with difficulty level (Beginner, Intermediate, Advanced) and includes detailed instructions when applicable.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Products Questions -->
                <div id="products" class="faq-section mb-5">
                    <h2 class="section-title">
                        <i class="fas fa-box text-primary me-2"></i>Products
                    </h2>
                    
                    <div class="accordion" id="productsAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#products1">
                                    What types of products do you offer?
                                </button>
                            </h3>
                            <div id="products1" class="accordion-collapse collapse" data-mdb-parent="#productsAccordion">
                                <div class="accordion-body">
                                    We offer a wide range of digital wood craft products including furniture plans, decorative items, toys, outdoor projects, CNC files, laser cutting templates, and 3D models.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#products2">
                                    Can I customize the designs?
                                </button>
                            </h3>
                            <div id="products2" class="accordion-collapse collapse" data-mdb-parent="#productsAccordion">
                                <div class="accordion-body">
                                    Absolutely! All our digital files are fully editable. You can modify dimensions, add personal touches, or adapt the designs to your specific needs using compatible design software.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#products3">
                                    Do you provide material lists?
                                </button>
                            </h3>
                            <div id="products3" class="accordion-collapse collapse" data-mdb-parent="#productsAccordion">
                                <div class="accordion-body">
                                    Yes! Most of our products include detailed material lists, cut lists, and assembly instructions to help you complete your project successfully.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Downloads Questions -->
                <div id="downloads" class="faq-section mb-5">
                    <h2 class="section-title">
                        <i class="fas fa-download text-primary me-2"></i>Downloads
                    </h2>
                    
                    <div class="accordion" id="downloadsAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#downloads1">
                                    How do I download my purchases?
                                </button>
                            </h3>
                            <div id="downloads1" class="accordion-collapse collapse" data-mdb-parent="#downloadsAccordion">
                                <div class="accordion-body">
                                    After completing your purchase, you'll receive an email with download links. You can also access your downloads from your account dashboard under "My Orders" or "Downloads".
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#downloads2">
                                    How long do I have to download my files?
                                </button>
                            </h3>
                            <div id="downloads2" class="accordion-collapse collapse" data-mdb-parent="#downloadsAccordion">
                                <div class="accordion-body">
                                    Download links remain active for 30 days after purchase. However, all your purchases are permanently stored in your account, so you can re-download them anytime.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#downloads3">
                                    What if my download fails or is corrupted?
                                </button>
                            </h3>
                            <div id="downloads3" class="accordion-collapse collapse" data-mdb-parent="#downloadsAccordion">
                                <div class="accordion-body">
                                    If you experience any download issues, please contact our support team immediately. We'll provide fresh download links or alternative delivery methods to ensure you get your files.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Account Questions -->
                <div id="account" class="faq-section mb-5">
                    <h2 class="section-title">
                        <i class="fas fa-user text-primary me-2"></i>Account
                    </h2>
                    
                    <div class="accordion" id="accountAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#account1">
                                    Do I need an account to make purchases?
                                </button>
                            </h3>
                            <div id="account1" class="accordion-collapse collapse" data-mdb-parent="#accountAccordion">
                                <div class="accordion-body">
                                    Yes, you need to create a free account to purchase and download products. This allows us to keep track of your purchases and provide ongoing access to your downloads.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#account2">
                                    How do I reset my password?
                                </button>
                            </h3>
                            <div id="account2" class="accordion-collapse collapse" data-mdb-parent="#accountAccordion">
                                <div class="accordion-body">
                                    Click on "Forgot Password" on the login page, enter your email address, and we'll send you a password reset link. Follow the instructions in the email to create a new password.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#account3">
                                    Can I change my email address?
                                </button>
                            </h3>
                            <div id="account3" class="accordion-collapse collapse" data-mdb-parent="#accountAccordion">
                                <div class="accordion-body">
                                    Yes, you can update your email address from your account settings. For security reasons, you'll need to verify the new email address before the change takes effect.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Payment Questions -->
                <div id="payment" class="faq-section mb-5">
                    <h2 class="section-title">
                        <i class="fas fa-credit-card text-primary me-2"></i>Payment
                    </h2>
                    
                    <div class="accordion" id="paymentAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#payment1">
                                    What payment methods do you accept?
                                </button>
                            </h3>
                            <div id="payment1" class="accordion-collapse collapse" data-mdb-parent="#paymentAccordion">
                                <div class="accordion-body">
                                    We accept all major credit cards (Visa, MasterCard, American Express), PayPal, and various digital payment methods. All transactions are processed securely through encrypted payment gateways.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#payment2">
                                    Is my payment information secure?
                                </button>
                            </h3>
                            <div id="payment2" class="accordion-collapse collapse" data-mdb-parent="#paymentAccordion">
                                <div class="accordion-body">
                                    Absolutely! We use industry-standard SSL encryption and work with trusted payment processors. We never store your complete payment information on our servers.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#payment3">
                                    Do you offer refunds?
                                </button>
                            </h3>
                            <div id="payment3" class="accordion-collapse collapse" data-mdb-parent="#paymentAccordion">
                                <div class="accordion-body">
                                    Due to the digital nature of our products, we have a strict no-refund policy once files are downloaded. However, if you experience technical issues or receive corrupted files, we'll work with you to resolve the problem.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Support Questions -->
                <div id="support" class="faq-section mb-5">
                    <h2 class="section-title">
                        <i class="fas fa-life-ring text-primary me-2"></i>Support
                    </h2>
                    
                    <div class="accordion" id="supportAccordion">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#support1">
                                    How can I get help with a product?
                                </button>
                            </h3>
                            <div id="support1" class="accordion-collapse collapse" data-mdb-parent="#supportAccordion">
                                <div class="accordion-body">
                                    You can contact our support team through the contact form, email us directly, or check the product documentation. We also have video tutorials and guides for many of our popular products.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#support2">
                                    What are your support hours?
                                </button>
                            </h3>
                            <div id="support2" class="accordion-collapse collapse" data-mdb-parent="#supportAccordion">
                                <div class="accordion-body">
                                    Our support team is available Monday through Friday, 9:00 AM to 6:00 PM EST. We typically respond to inquiries within 24 hours during business days.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-mdb-toggle="collapse" data-mdb-target="#support3">
                                    Do you provide custom design services?
                                </button>
                            </h3>
                            <div id="support3" class="accordion-collapse collapse" data-mdb-parent="#supportAccordion">
                                <div class="accordion-body">
                                    Yes! We offer custom design services for special projects. Contact us with your requirements, and we'll provide a quote for creating custom wood craft designs tailored to your needs.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.hero-section {
    background: linear-gradient(135deg, var(--primary-color), #654321);
    position: relative;
    overflow: hidden;
}

.hero-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" patternUnits="userSpaceOnUse" width="100" height="100"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
    opacity: 0.3;
}

.section-title {
    color: var(--text-primary);
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 0.5rem;
    margin-bottom: 1.5rem;
}

.faq-section {
    scroll-margin-top: 100px;
}

.list-group-item-action:hover {
    background-color: var(--bg-secondary);
}

.accordion-button:not(.collapsed) {
    background-color: var(--primary-color);
    color: white;
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(139, 69, 19, 0.25);
}

@media (max-width: 991.98px) {
    .hero-section {
        text-align: center;
    }
    
    .hero-section .col-lg-6:last-child {
        margin-top: 2rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // FAQ Search functionality
    const searchInput = document.getElementById('faq-search');
    const faqSections = document.querySelectorAll('.faq-section');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            faqSections.forEach(section => {
                const accordionItems = section.querySelectorAll('.accordion-item');
                let sectionHasResults = false;
                
                accordionItems.forEach(item => {
                    const question = item.querySelector('.accordion-button').textContent.toLowerCase();
                    const answer = item.querySelector('.accordion-body').textContent.toLowerCase();
                    
                    if (question.includes(searchTerm) || answer.includes(searchTerm)) {
                        item.style.display = 'block';
                        sectionHasResults = true;
                        
                        // Highlight search terms
                        if (searchTerm.length > 2) {
                            highlightText(item, searchTerm);
                        }
                    } else {
                        item.style.display = 'none';
                    }
                });
                
                // Show/hide entire section based on results
                section.style.display = sectionHasResults ? 'block' : 'none';
            });
        });
    }
    
    // Smooth scrolling for category links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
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
});

function highlightText(element, searchTerm) {
    // Simple text highlighting (you can enhance this)
    const walker = document.createTreeWalker(
        element,
        NodeFilter.SHOW_TEXT,
        null,
        false
    );
    
    const textNodes = [];
    let node;
    
    while (node = walker.nextNode()) {
        textNodes.push(node);
    }
    
    textNodes.forEach(textNode => {
        const text = textNode.textContent;
        if (text.toLowerCase().includes(searchTerm)) {
            const regex = new RegExp(`(${searchTerm})`, 'gi');
            const highlightedText = text.replace(regex, '<mark>$1</mark>');
            const span = document.createElement('span');
            span.innerHTML = highlightedText;
            textNode.parentNode.replaceChild(span, textNode);
        }
    });
}
</script>
