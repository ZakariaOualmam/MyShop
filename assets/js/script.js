// assets/js/script.js

// Get base path for AJAX requests
function getBasePath() {
    // Get the current path
    const path = window.location.pathname;

    // Check if we're in a subdirectory
    if (path.includes('/pages/') || path.includes('/admin/')) {
        return '../';
    }

    return '';
}

// Show toast notification
function showToast(message, type = 'info') {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = 'toast toast-' + type;
    toast.textContent = message;

    // Add to DOM
    document.body.appendChild(toast);

    // Show toast
    setTimeout(() => {
        toast.classList.add('show');
    }, 10);

    // Remove after 3 seconds
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => {
            toast.remove();
        }, 300);
    }, 3000);
}

// Update cart total
function updateCartTotal() {
    fetch(`${getBasePath()}process/get-cart-total.php`)
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update subtotal
                const subtotalElement = document.getElementById('subtotal');
                if (subtotalElement) {
                    subtotalElement.textContent = '$' + parseFloat(data.subtotal).toFixed(2);
                }

                // Update tax
                const taxElement = document.getElementById('tax');
                if (taxElement) {
                    taxElement.textContent = '$' + parseFloat(data.tax).toFixed(2);
                }

                // Update total
                const totalElement = document.getElementById('total');
                if (totalElement) {
                    totalElement.textContent = '$' + parseFloat(data.total).toFixed(2);
                }
            }
        })
        .catch(error => {
            console.error('Error updating cart total:', error);
        });
}

// Update cart item
function updateCartItem(productId, quantity) {
    fetch(`${getBasePath()}process/update-cart.php`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `product_id=${productId}&quantity=${quantity}`
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update cart count if element exists
                const cartCount = document.querySelector('.cart-count');
                if (cartCount) {
                    cartCount.textContent = data.cart_count || '0';
                }

                // Update cart total
                updateCartTotal();

                showToast('Cart updated successfully', 'success');
            } else {
                showToast(data.message || 'Failed to update cart', 'error');
                // Reset input to previous value
                location.reload();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('An error occurred while updating cart', 'error');
            location.reload();
        });
}

// Add to cart functionality
// Add to cart functionality
function setupAddToCartButtons() {
    // Get all add to cart buttons
    const addToCartButtons = document.querySelectorAll('.add-to-cart, .add-to-cart-btn');
    
    // Remove any existing event listeners to prevent duplicates
    addToCartButtons.forEach(button => {
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
    });
    
    // Add event listeners to the fresh buttons
    document.querySelectorAll('.add-to-cart, .add-to-cart-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault(); // Prevent default action
            e.stopPropagation(); // Stop event propagation
            
            // Check if button is already processing
            if (this.disabled) {
                return;
            }
            
            const productId = this.getAttribute('data-id');
            const originalText = this.innerHTML;
            
            // Get quantity if available (for product detail page)
            const quantityInput = document.querySelector('.quantity-input');
            const quantity = quantityInput ? parseInt(quantityInput.value) : 1;
            
            // Validate inputs
            if (!productId || isNaN(productId)) {
                showToast('Invalid product', 'error');
                return;
            }
            
            if (isNaN(quantity) || quantity < 1) {
                showToast('Invalid quantity', 'error');
                return;
            }
            
            // Disable button to prevent multiple clicks
            this.disabled = true;
            
            // Show loading state
            this.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';
            
            // Send AJAX request
            fetch(`${getBasePath()}process/add-to-cart.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'product_id=' + productId + '&quantity=' + quantity
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Update cart count if element exists
                    const cartCount = document.querySelector('.cart-count');
                    if (cartCount) {
                        cartCount.textContent = data.cart_count || '0';
                    }
                    
                    // Show success message
                    showToast('Product added to cart successfully!', 'success');
                    
                    // Visual feedback
                    this.textContent = 'Added!';
                    this.classList.add('btn-success');
                    
                    setTimeout(() => {
                        this.textContent = 'Add to Cart';
                        this.classList.remove('btn-success');
                    }, 1000);
                } else {
                    showToast(data.message || 'Failed to add product to cart', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('An error occurred. Please try again.', 'error');
            })
            .finally(() => {
                // Reset button state
                this.disabled = false;
                if (this.textContent.includes('Adding...')) {
                    this.textContent = 'Add to Cart';
                }
            });
        });
    });
}
// Setup cart quantity inputs
function setupQuantityInputs() {
    const quantityInputs = document.querySelectorAll('.cart-quantity');

    quantityInputs.forEach(input => {
        input.addEventListener('change', function () {
            const productId = this.getAttribute('data-id');
            const quantity = parseInt(this.value);

            updateCartItem(productId, quantity);
        });
    });
}

// Setup remove from cart buttons
function setupRemoveButtons() {
    const removeButtons = document.querySelectorAll('.remove-from-cart');

    removeButtons.forEach(button => {
        button.addEventListener('click', function () {
            const productId = this.getAttribute('data-id');
            const cartItem = this.closest('.cart-item');

            if (confirm('Are you sure you want to remove this item from cart?')) {
                fetch(`${getBasePath()}process/remove-from-cart.php`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: 'product_id=' + productId
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Remove item from DOM
                            cartItem.remove();

                            // Update cart count
                            const cartCount = document.querySelector('.cart-count');
                            if (cartCount) {
                                cartCount.textContent = data.cart_count || '0';
                            }

                            // Update cart total
                            updateCartTotal();

                            showToast('Product removed from cart', 'success');

                            // Check if cart is empty
                            const remainingItems = document.querySelectorAll('.cart-item');
                            if (remainingItems.length === 0) {
                                location.reload(); // Reload to show empty cart message
                            }
                        } else {
                            showToast(data.message || 'Failed to remove product from cart', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('An error occurred while removing product from cart', 'error');
                    });
            }
        });
    });
}

// Setup form validation
function setupFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');

    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }

            form.classList.add('was-validated');
        }, false);
    });
}

// Setup image preview for file uploads
function setupImagePreviews() {
    const imageInputs = document.querySelectorAll('input[type="file"]');

    imageInputs.forEach(input => {
        input.addEventListener('change', function () {
            const previewId = this.getAttribute('data-preview') || this.id + '-preview';
            const preview = document.getElementById(previewId);

            if (preview) {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();

                    reader.onload = function (e) {
                        preview.src = e.target.result;
                    };

                    reader.readAsDataURL(this.files[0]);
                }
            }
        });
    });
}

// Setup password visibility toggles
function setupPasswordToggles() {
    const passwordToggles = document.querySelectorAll('.password-toggle');

    passwordToggles.forEach(toggle => {
        toggle.addEventListener('click', function () {
            const input = document.getElementById(this.getAttribute('data-target'));
            const icon = this.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });
}

// Setup confirmation buttons
function setupConfirmationButtons() {
    const confirmButtons = document.querySelectorAll('.confirm-action');

    confirmButtons.forEach(button => {
        button.addEventListener('click', function (e) {
            const message = this.getAttribute('data-confirm') || 'Are you sure?';

            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
}

// Setup loading states for buttons
function setupLoadingButtons() {
    const loadingButtons = document.querySelectorAll('.loading-on-click');

    loadingButtons.forEach(button => {
        button.addEventListener('click', function () {
            const originalText = this.innerHTML;
            const loadingText = this.getAttribute('data-loading-text') || 'Loading...';

            this.disabled = true;
            this.innerHTML = `<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> ${loadingText}`;

            // Re-enable after 5 seconds as a fallback
            setTimeout(() => {
                this.disabled = false;
                this.innerHTML = originalText;
            }, 5000);
        });
    });
}

// Initialize all functionality when DOM is loaded
document.addEventListener('DOMContentLoaded', function () {
    // Setup all interactive elements
    setupAddToCartButtons();
    setupQuantityInputs();
    setupRemoveButtons();
    setupFormValidation();
    setupImagePreviews();
    setupPasswordToggles();
    setupConfirmationButtons();
    setupLoadingButtons();

    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    if (tooltipTriggerList.length) {
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Initialize popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    if (popoverTriggerList.length) {
        popoverTriggerList.map(function (popoverTriggerEl) {
            return new bootstrap.Popover(popoverTriggerEl);
        });
    }
});
