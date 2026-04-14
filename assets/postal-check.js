/**
 * Postal Check JavaScript
 * Handles frontend AJAX functionality for postal code validation
 */

document.addEventListener('DOMContentLoaded', function() {
    // Initialize postal check functionality
    initPostalCheck();
});

function initPostalCheck() {
    const postalInput = document.getElementById('postal-code-input');
    const checkButton = document.getElementById('postal-code-check');
    const messageDiv = document.getElementById('postal-code-message');
    const checkoutButton = document.querySelector('.checkout-button');
    
    if (!postalInput || !checkButton || !messageDiv) {
        console.log('Postal check elements not found');
        return;
    }
    
    // Add event listener for check button
    checkButton.addEventListener('click', function() {
        validatePostalCode();
    });
    
    // Add event listener for Enter key in input
    postalInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            validatePostalCode();
        }
    });
    
    // Validation function
    function validatePostalCode() {
        const postalCode = postalInput.value.trim();
        
        // Clear previous messages
        hideMessage();
        
        // Check if postal code is empty
        if (postalCode === '') {
            showMessage(postalCheckAjax.messages.empty, 'error');
            return;
        }
        
        // Disable button during validation
        checkButton.disabled = true;
        checkButton.textContent = 'Checking...';
        
        // Create form data for AJAX
        const formData = new FormData();
        formData.append('action', 'validate_postal_code');
        formData.append('postal_code', postalCode);
        formData.append('nonce', postalCheckAjax.nonce);
        
        // Send AJAX request
        fetch(postalCheckAjax.ajaxUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Valid postal code
                showMessage(data.data.message, 'success');
                enableCheckout();
                storeValidPostalCode(postalCode);
            } else {
                // Invalid postal code
                showMessage(data.data.message, 'error');
                disableCheckout();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('An error occurred. Please try again.', 'error');
            disableCheckout();
        })
        .finally(() => {
            // Re-enable button
            checkButton.disabled = false;
            checkButton.textContent = 'Check';
        });
    }
    
    // Show message function
    function showMessage(message, type) {
        messageDiv.textContent = message;
        messageDiv.style.display = 'block';
        
        // Style based on type
        if (type === 'success') {
            messageDiv.style.backgroundColor = '#d4edda';
            messageDiv.style.color = '#155724';
            messageDiv.style.border = '1px solid #c3e6cb';
        } else if (type === 'error') {
            messageDiv.style.backgroundColor = '#f8d7da';
            messageDiv.style.color = '#721c24';
            messageDiv.style.border = '1px solid #f5c6cb';
        }
    }
    
    // Hide message function
    function hideMessage() {
        messageDiv.style.display = 'none';
        messageDiv.textContent = '';
    }
    
    // Enable checkout button
    function enableCheckout() {
        if (checkoutButton) {
            checkoutButton.disabled = false;
            checkoutButton.style.opacity = '1';
            checkoutButton.style.cursor = 'pointer';
        }
    }
    
    // Disable checkout button
    function disableCheckout() {
        if (checkoutButton) {
            checkoutButton.disabled = true;
            checkoutButton.style.opacity = '0.5';
            checkoutButton.style.cursor = 'not-allowed';
        }
    }
    
    // Store valid postal code in session
    function storeValidPostalCode(postalCode) {
        const formData = new FormData();
        formData.append('action', 'store_valid_postal_code');
        formData.append('postal_code', postalCode);
        formData.append('nonce', postalCheckAjax.nonce);
        
        fetch(postalCheckAjax.ajaxUrl, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Postal code stored in session');
            } else {
                console.log('Failed to store postal code in session');
            }
        })
        .catch(error => {
            console.error('Error storing postal code:', error);
        });
    }
    
    // Check if there's already a validated postal code on page load
    checkExistingValidation();
}

function checkExistingValidation() {
    // This could be enhanced to check with the server if there's already a validated postal code
    // For now, we'll keep the checkout button disabled until validation
}
