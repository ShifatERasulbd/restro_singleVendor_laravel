"use strict";

$(document).ready(function() {
    // Load cart items on checkout page
    loadCheckoutItems();
    
    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    $('#deliveryDate').attr('min', today);
    
    // Handle form submission
    $('#checkout-form').on('submit', function(e) {
        e.preventDefault();
        handleCheckoutSubmission();
    });
    
    // Payment method change handler
    $('input[name="paymentMethod"]').on('change', function() {
        handlePaymentMethodChange();
    });
});

// Load cart items into checkout page
function loadCheckoutItems() {
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const checkoutItemsContainer = $('#checkout-cart-items');
    
    if (cart.length === 0) {
        checkoutItemsContainer.html(`
            <div class="empty-cart text-center py-4">
                <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                <p class="text-muted">Your cart is empty</p>
                <a href="/dashboard" class="btn btn-warning">Dashboard</a>
            </div>
        `);
        return;
    }
    
    let itemsHtml = '';
    let subtotal = 0;
    
    cart.forEach(item => {
        const itemTotal = parseFloat(item.price) * parseInt(item.qty);
        subtotal += itemTotal;
        
        // Format customizations
        let customizationsHtml = '';
        if (item.customizations && item.customizations.length > 0) {
            customizationsHtml = `
                <div class="item-customizations">
                    <small class="text-muted">
                        ${item.customizations.map(custom => `• ${custom}`).join('<br>')}
                    </small>
                </div>
            `;
        }
        
        itemsHtml += `
            <div class="checkout-item mb-3 pb-3 border-bottom">
                <div class="row align-items-center">
                    <div class="col-3">
                        <img src="${item.image}" alt="${item.name}" class="img-fluid rounded checkout-item-image">
                    </div>
                    <div class="col-9">
                        <h6 class="mb-1">${item.name}</h6>
                        ${customizationsHtml}
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="text-muted">Qty: ${item.qty}</span>
                            <span class="fw-bold">$${itemTotal.toFixed(2)}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    checkoutItemsContainer.html(itemsHtml);
    updateCheckoutTotals(subtotal);
}

// Update checkout totals
function updateCheckoutTotals(subtotal) {
    const deliveryFee = subtotal > 50 ? 0 : 5.99; // Free delivery over $50
    const tax = subtotal * 0.08; // 8% tax
    const total = subtotal + deliveryFee + tax;
    
    $('#checkout-subtotal').text(`$${subtotal.toFixed(2)}`);
    $('#checkout-delivery').text(deliveryFee === 0 ? 'FREE' : `$${deliveryFee.toFixed(2)}`);
    $('#checkout-tax').text(`$${tax.toFixed(2)}`);
    $('#checkout-total').text(`$${total.toFixed(2)}`);
}

// Handle payment method changes
function handlePaymentMethodChange() {
    const selectedMethod = $('input[name="paymentMethod"]:checked').val();
    
    // Remove existing payment forms
    $('.payment-details').remove();
    
    if (selectedMethod === 'card') {
        const cardFormHtml = `
            <div class="payment-details card mt-3 p-3 bg-light">
                <h6 class="mb-3">Card Details</h6>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="cardNumber" class="form-label">Card Number *</label>
                        <input type="text" class="form-control checkout-input" id="cardNumber" placeholder="1234 5678 9012 3456" maxlength="19" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="expiryDate" class="form-label">Expiry Date *</label>
                        <input type="text" class="form-control checkout-input" id="expiryDate" placeholder="MM/YY" maxlength="5" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="cvv" class="form-label">CVV *</label>
                        <input type="text" class="form-control checkout-input" id="cvv" placeholder="123" maxlength="3" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="cardName" class="form-label">Name on Card *</label>
                        <input type="text" class="form-control checkout-input" id="cardName" placeholder="John Doe" required>
                    </div>
                </div>
            </div>
        `;
        $('.payment-methods').after(cardFormHtml);
        
        // Add card number formatting
        $('#cardNumber').on('input', function() {
            let value = this.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
            let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
            this.value = formattedValue;
        });
        
        // Add expiry date formatting
        $('#expiryDate').on('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            this.value = value;
        });
        
        // CVV numeric only
        $('#cvv').on('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
        
    } else if (selectedMethod === 'paypal') {
        const paypalFormHtml = `
            <div class="payment-details card mt-3 p-3 bg-light">
                <h6 class="mb-3"><i class="fab fa-paypal me-2"></i>PayPal Payment</h6>
                <div class="paypal-info text-center">
                    <p class="mb-3">You will be redirected to PayPal to complete your payment securely.</p>
                    <div class="paypal-logo">
                        <i class="fab fa-paypal fa-3x text-primary"></i>
                    </div>
                    <small class="text-muted">Safe and secure payments with PayPal</small>
                </div>
            </div>
        `;
        $('.payment-methods').after(paypalFormHtml);
        
    } else if (selectedMethod === 'skrill') {
        const skrillFormHtml = `
            <div class="payment-details card mt-3 p-3 bg-light">
                <h6 class="mb-3"><i class="fas fa-wallet me-2"></i>Skrill Payment Details</h6>
                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="skrillEmail" class="form-label">Skrill Email Address *</label>
                        <input type="email" class="form-control checkout-input" id="skrillEmail" placeholder="your-email@example.com" required>
                        <small class="text-muted">Enter the email address associated with your Skrill account</small>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="skrillPassword" class="form-label">Skrill Password *</label>
                        <input type="password" class="form-control checkout-input" id="skrillPassword" placeholder="Enter your Skrill password" required>
                    </div>
                    <div class="col-12 mb-3">
                        <label for="skrillSecurityQuestion" class="form-label">Security Question Answer</label>
                        <input type="text" class="form-control checkout-input" id="skrillSecurityQuestion" placeholder="Answer to your security question">
                        <small class="text-muted">This may be required for verification</small>
                    </div>
                    <div class="col-12 mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="skrillSaveDetails">
                            <label class="form-check-label" for="skrillSaveDetails">
                                Save Skrill details for future payments
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="skrill-info text-center p-3 bg-white rounded">
                            <div class="skrill-logo mb-2">
                                <i class="fas fa-wallet fa-2x text-info"></i>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Your payment will be processed securely through Skrill's encrypted platform
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        `;
        $('.payment-methods').after(skrillFormHtml);
    }
}

// Handle checkout form submission
function handleCheckoutSubmission() {
    // Get form data
    const formData = {
        customer: {
            firstName: $('#firstName').val(),
            lastName: $('#lastName').val(),
            email: $('#email').val(),
            phone: $('#phone').val(),
            address: $('#address').val(),
            city: $('#city').val(),
            zipCode: $('#zipCode').val(),
            specialInstructions: $('#specialInstructions').val()
        },
        delivery: {
            date: $('#deliveryDate').val() || 'ASAP',
            time: $('#deliveryTime').val() || 'ASAP'
        },
        payment: {
            method: $('input[name="paymentMethod"]:checked').val()
        },
        cart: JSON.parse(localStorage.getItem('cart')) || [],
        orderDate: new Date().toISOString(),
        orderId: generateOrderId()
    };
    
    // Validate required fields
    if (!validateCheckoutForm()) {
        return;
    }
    
    // Add payment method specific data
    if (formData.payment.method === 'card') {
        formData.payment.cardDetails = {
            number: $('#cardNumber').val(),
            expiry: $('#expiryDate').val(),
            cvv: $('#cvv').val(),
            name: $('#cardName').val()
        };
    } else if (formData.payment.method === 'paypal') {
        formData.payment.paypalRedirect = true;
    } else if (formData.payment.method === 'skrill') {
        formData.payment.skrillDetails = {
            email: $('#skrillEmail').val(),
            password: $('#skrillPassword').val(), // Note: In real implementation, this should be handled securely
            securityAnswer: $('#skrillSecurityQuestion').val(),
            saveDetails: $('#skrillSaveDetails').is(':checked')
        };
    }
    
    // Calculate totals
    const subtotal = formData.cart.reduce((sum, item) => sum + (parseFloat(item.price) * parseInt(item.qty)), 0);
    const deliveryFee = subtotal > 50 ? 0 : 5.99;
    const tax = subtotal * 0.08;
    const total = subtotal + deliveryFee + tax;
    
    formData.totals = {
        subtotal: subtotal.toFixed(2),
        delivery: deliveryFee.toFixed(2),
        tax: tax.toFixed(2),
        total: total.toFixed(2)
    };
    
    // Simulate order processing
    // If online payment selected, initiate SSLCommerz flow
    if (formData.payment.method === 'card') {
        initiateSSLCommerz(formData);
        return;
    }

    // Fallback: simulate local order processing for non-online payments
    processOrder(formData);
}

function initiateSSLCommerz(formData) {
    const submitBtn = $('.checkout-submit-btn');
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Redirecting...');

    $.ajax({
        url: '/payment/sslcommerz/initiate',
        method: 'POST',
        contentType: 'application/json',
        data: JSON.stringify(formData),
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(res) {
            if (res.success && res.GatewayPageURL) {
                // Redirect the browser to the Gateway URL
                window.location.href = res.GatewayPageURL;
            } else {
                alert('Payment initiation failed. Please try again.');
                submitBtn.prop('disabled', false).html('<i class="fas fa-check-circle me-2"></i>Place Order');
            }
        },
        error: function(xhr) {
            console.error('SSLCommerz initiate error', xhr.responseText);
            alert('Payment initiation error. Check console for details');
            submitBtn.prop('disabled', false).html('<i class="fas fa-check-circle me-2"></i>Place Order');
        }
    });
}

// Validate checkout form
function validateCheckoutForm() {
    let isValid = true;
    const requiredFields = ['firstName', 'lastName', 'email', 'phone', 'address', 'city', 'zipCode'];
    
    requiredFields.forEach(field => {
        const input = $(`#${field}`);
        if (!input.val().trim()) {
            input.addClass('is-invalid');
            isValid = false;
        } else {
            input.removeClass('is-invalid');
        }
    });
    
    // Validate email format
    const email = $('#email').val();
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email && !emailRegex.test(email)) {
        $('#email').addClass('is-invalid');
        isValid = false;
    }
    
   
    
    // Validate payment method specific fields
    const paymentMethod = $('input[name="paymentMethod"]:checked').val();
    if (paymentMethod === 'card') {
        const cardFields = ['cardNumber', 'expiryDate', 'cvv', 'cardName'];
        cardFields.forEach(field => {
            const input = $(`#${field}`);
            if (!input.val().trim()) {
                input.addClass('is-invalid');
                isValid = false;
            } else {
                input.removeClass('is-invalid');
            }
        });
    } else if (paymentMethod === 'skrill') {
        const skrillFields = ['skrillEmail', 'skrillPassword'];
        skrillFields.forEach(field => {
            const input = $(`#${field}`);
            if (!input.val().trim()) {
                input.addClass('is-invalid');
                isValid = false;
            } else {
                input.removeClass('is-invalid');
            }
        });
        
        // Validate Skrill email format
        const skrillEmail = $('#skrillEmail').val();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (skrillEmail && !emailRegex.test(skrillEmail)) {
            $('#skrillEmail').addClass('is-invalid');
            isValid = false;
        }
    }
    
    // Check terms agreement
    if (!$('#agreeTerms').is(':checked')) {
        $('#agreeTerms').addClass('is-invalid');
        isValid = false;
    } else {
        $('#agreeTerms').removeClass('is-invalid');
    }
    
    if (!isValid) {
        $('html, body').animate({
            scrollTop: $('.is-invalid').first().offset().top - 100
        }, 500);
    }
    
    return isValid;
}

// Process order
function processOrder(orderData) {
    // Disable submit button and show loading
    const submitBtn = $('.checkout-submit-btn');
    const originalText = submitBtn.html();
    submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
    
    // Simulate API call
    setTimeout(() => {
        // Save order to localStorage (in real app, this would be sent to server)
        const orders = JSON.parse(localStorage.getItem('orders')) || [];
        orders.push(orderData);
        localStorage.setItem('orders', JSON.stringify(orders));
        
        // Clear cart
        localStorage.removeItem('cart');
        
        // Show success message and redirect
        showOrderSuccess(orderData);
        
    }, 2000);
}

// Show order success
function showOrderSuccess(orderData) {
    $('body').html(`
        <div class="order-success-page" style="min-height: 100vh; display: flex; align-items: center; justify-content: center; background-color: #f8f9fa;">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-md-6">
                        <div class="card text-center">
                            <div class="card-body p-5">
                                <div class="success-icon mb-4">
                                    <i class="fas fa-check-circle fa-5x text-success"></i>
                                </div>
                                <h2 class="mb-3">Order Confirmed!</h2>
                                <p class="lead">Thank you for your order, ${orderData.customer.firstName}!</p>
                                <div class="order-details mb-4">
                                    <p><strong>Order ID:</strong> ${orderData.orderId}</p>
                                    <p><strong>Total:</strong> $${orderData.totals.total}</p>
                                    <p><strong>Delivery:</strong> ${orderData.delivery.date} ${orderData.delivery.time}</p>
                                </div>
                                <p class="text-muted mb-4">
                                    We'll send you a confirmation email at ${orderData.customer.email}
                                </p>
                                <div class="success-actions">
                                    <a href="/dashboard" class="btn btn-warning btn-lg me-3">Dashboard</a>
                                    <button onclick="window.print()" class="btn btn-outline-secondary">Print Receipt</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    `);
}

// Generate unique order ID
function generateOrderId() {
    const timestamp = Date.now();
    const random = Math.floor(Math.random() * 1000);
    return `ORD-${timestamp}-${random}`;
}

// Real-time form validation
$(document).on('input', '.checkout-input', function() {
    $(this).removeClass('is-invalid');
});

$(document).on('change', '#agreeTerms', function() {
    $(this).removeClass('is-invalid');
});
