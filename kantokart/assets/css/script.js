/**
 * KantoKart - Main JavaScript
 */

// Auto-hide alerts after 5 seconds
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
});

// Confirm delete actions
function confirmDelete(message) {
    return confirm(message || 'Are you sure you want to delete this item?');
}

// Image preview for file uploads
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            if (preview) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Add to cart with quantity validation
function validateQuantity(input, max) {
    const value = parseInt(input.value);
    if (value < 1) {
        input.value = 1;
    } else if (value > max) {
        input.value = max;
        alert('Maximum available quantity is ' + max);
    }
}

// Update cart quantity
function updateCartQuantity(cartId, quantity, maxStock) {
    if (quantity < 1 || quantity > maxStock) {
        alert('Invalid quantity');
        return false;
    }
    return true;
}

// Format currency
function formatCurrency(amount) {
    return '₱' + parseFloat(amount).toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$&,');
}

// Search functionality
function searchProducts() {
    const input = document.getElementById('searchInput');
    const filter = input.value.toLowerCase();
    const cards = document.getElementsByClassName('product-card');
    
    Array.from(cards).forEach(function(card) {
        const title = card.querySelector('.product-title');
        if (title) {
            const text = title.textContent || title.innerText;
            card.closest('.col-lg-3').style.display = 
                text.toLowerCase().indexOf(filter) > -1 ? '' : 'none';
        }
    });
}

// Smooth scroll to top
function scrollToTop() {
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (form) {
        form.classList.add('was-validated');
        return form.checkValidity();
    }
    return false;
}

// Print functionality
function printPage() {
    window.print();
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard!');
    });
}