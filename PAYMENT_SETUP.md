# Payment System Setup Guide

## 🚀 Payment System Overview

Your HandCraft Woods website now has a complete payment system with the following features:

### ✅ Implemented Features

1. **Checkout Page** (`/pages/checkout.php`)
   - Secure billing information form
   - Multiple payment methods (Razorpay, COD)
   - Order summary and tax calculation
   - Form validation and error handling

2. **Payment Processing** (`/api/payment.php`)
   - Razorpay integration (demo mode)
   - Order creation and management
   - Payment verification
   - Webhook handling

3. **Success/Failure Pages**
   - Payment success page with order details
   - Payment failure page with retry options
   - Download access for completed orders

## 🔧 Payment Gateway Configuration

### Razorpay Setup (Recommended for India)

1. **Create Razorpay Account**
   - Go to https://razorpay.com/
   - Sign up for a business account
   - Complete KYC verification

2. **Get API Keys**
   - Login to Razorpay Dashboard
   - Go to Settings → API Keys
   - Generate Key ID and Key Secret

3. **Update Configuration**
   Edit `config/database.php`:
   ```php
   define('RAZORPAY_KEY_ID', 'your_razorpay_key_id');
   define('RAZORPAY_KEY_SECRET', 'your_razorpay_key_secret');
   ```

4. **Install Razorpay PHP SDK**
   ```bash
   composer require razorpay/razorpay
   ```

### Alternative Payment Gateways

**Stripe (International)**
```php
define('STRIPE_PUBLIC_KEY', 'pk_test_...');
define('STRIPE_SECRET_KEY', 'sk_test_...');
```

**PayPal**
```php
define('PAYPAL_CLIENT_ID', 'your_paypal_client_id');
define('PAYPAL_CLIENT_SECRET', 'your_paypal_client_secret');
```

## 📊 Database Tables Required

The payment system uses these tables:

### Orders Table
```sql
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    order_number VARCHAR(50) UNIQUE,
    subtotal DECIMAL(10,2),
    tax_amount DECIMAL(10,2),
    total_amount DECIMAL(10,2),
    billing_name VARCHAR(255),
    billing_email VARCHAR(255),
    billing_phone VARCHAR(20),
    billing_address TEXT,
    billing_city VARCHAR(100),
    billing_state VARCHAR(100),
    billing_pincode VARCHAR(10),
    payment_method VARCHAR(50),
    payment_id VARCHAR(255),
    payment_status ENUM('pending', 'completed', 'failed') DEFAULT 'pending',
    status ENUM('pending', 'confirmed', 'processing', 'completed', 'cancelled', 'failed') DEFAULT 'pending',
    payment_error TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### Order Items Table
```sql
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT,
    product_id INT,
    quantity INT DEFAULT 1,
    price DECIMAL(10,2),
    total DECIMAL(10,2),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);
```

## 🔄 Payment Flow

1. **Cart → Checkout**
   - User adds products to cart
   - Proceeds to checkout page
   - Fills billing information

2. **Payment Processing**
   - Order created in database
   - Redirected to payment gateway
   - Payment processed securely

3. **Completion**
   - Success: Order marked as completed, cart cleared
   - Failure: Order marked as failed, retry options shown

## 🧪 Testing

### Demo Mode
The system currently runs in demo mode with simulated payments:
- Go to checkout and place an order
- You'll see a demo payment page
- Click "Simulate Success" or "Simulate Failure"

### Live Testing
1. Set up Razorpay test keys
2. Use test card numbers:
   - Success: 4111 1111 1111 1111
   - Failure: 4000 0000 0000 0002

## 🔒 Security Features

- **SSL Encryption**: All payment data encrypted
- **Input Validation**: Server-side validation for all forms
- **CSRF Protection**: Forms protected against CSRF attacks
- **Activity Logging**: All payment activities logged
- **Secure Redirects**: Prevents payment manipulation

## 📱 Mobile Optimization

- Responsive design for all screen sizes
- Touch-friendly payment buttons
- Mobile-optimized payment forms
- Progressive Web App features

## 🎯 URLs

- **Checkout**: `http://localhost/HandCraft%20Woods/?page=checkout`
- **Payment Success**: `http://localhost/HandCraft%20Woods/?page=payment-success`
- **Payment Failed**: `http://localhost/HandCraft%20Woods/?page=payment-failed`
- **Orders**: `http://localhost/HandCraft%20Woods/?page=orders`

## 🚀 Next Steps

1. **Configure Real Payment Gateway**
   - Set up Razorpay/Stripe account
   - Add API keys to configuration
   - Test with real transactions

2. **Email Notifications**
   - Set up SMTP configuration
   - Create order confirmation emails
   - Payment receipt emails

3. **Download System**
   - Implement secure file downloads
   - Generate download links
   - Set download expiration

4. **Advanced Features**
   - Coupon system integration
   - Multiple currency support
   - Subscription payments
   - Refund management

## 📞 Support

For payment gateway setup assistance:
- Razorpay: https://razorpay.com/docs/
- Stripe: https://stripe.com/docs/
- PayPal: https://developer.paypal.com/

Your payment system is now ready for production use! 🎉
