/**
 * Postal Check Admin JavaScript
 * Handles admin panel functionality for postal code management
 */

jQuery(document).ready(function($) {
    // Add postal code
    $('#add-postal-code').on('click', function() {
        const postalCode = $('#new-postal-code').val().trim();
        
        if (!postalCode) {
            showNotice('Please enter a postal code', 'error');
            return;
        }
        
        // Disable button during request
        $(this).prop('disabled', true).text('Adding...');
        
        // Send AJAX request
        $.post(postalCheckAdmin.ajaxUrl, {
            action: 'add_postal_code',
            postal_code: postalCode,
            nonce: postalCheckAdmin.nonce
        })
        .done(function(response) {
            if (response.success) {
                showNotice(response.data.message, 'success');
                $('#new-postal-code').val('');
                addPostalCodeToList(response.data.code);
                updatePostalCodeCount(response.data.total);
                updateExportField();
            } else {
                showNotice(response.data.message, 'error');
            }
        })
        .fail(function() {
            showNotice(postalCheckAdmin.messages.error, 'error');
        })
        .always(function() {
            $('#add-postal-code').prop('disabled', false).text('Add Postal Code');
        });
    });
    
    // Remove postal code
    $(document).on('click', '.remove-postal-code', function() {
        const code = $(this).data('code');
        const button = $(this);
        const item = button.closest('.postal-code-item');
        
        if (!confirm(postalCheckAdmin.messages.confirm_delete)) {
            return;
        }
        
        // Disable button during request
        button.prop('disabled', true).text('Removing...');
        
        // Send AJAX request
        $.post(postalCheckAdmin.ajaxUrl, {
            action: 'remove_postal_code',
            postal_code: code,
            nonce: postalCheckAdmin.nonce
        })
        .done(function(response) {
            if (response.success) {
                showNotice(response.data.message, 'success');
                item.fadeOut(300, function() {
                    $(this).remove();
                    updatePostalCodeCount(response.data.total);
                    updateExportField();
                });
            } else {
                showNotice(response.data.message, 'error');
                button.prop('disabled', false).text('Remove');
            }
        })
        .fail(function() {
            showNotice(postalCheckAdmin.messages.error, 'error');
            button.prop('disabled', false).text('Remove');
        });
    });
    
    // Import postal codes
    $('#import-postal-codes-btn').on('click', function() {
        const postalCodesText = $('#import-postal-codes').val().trim();
        
        if (!postalCodesText) {
            showNotice('Please enter postal codes to import', 'error');
            return;
        }
        
        // Disable button during request
        $(this).prop('disabled', true).text('Importing...');
        
        // Send AJAX request
        $.post(postalCheckAdmin.ajaxUrl, {
            action: 'import_postal_codes',
            postal_codes: postalCodesText,
            nonce: postalCheckAdmin.nonce
        })
        .done(function(response) {
            if (response.success) {
                showNotice(response.data.message, 'success');
                $('#import-postal-codes').val('');
                
                // Reload page to show updated list
                setTimeout(function() {
                    location.reload();
                }, 1500);
            } else {
                showNotice(response.data.message, 'error');
            }
        })
        .fail(function() {
            showNotice(postalCheckAdmin.messages.error, 'error');
        })
        .always(function() {
            $('#import-postal-codes-btn').prop('disabled', false).text('Import Postal Codes');
        });
    });
    
    // Copy to clipboard
    $('#copy-export').on('click', function() {
        const exportText = $('#export-postal-codes').val();
        const button = $(this);
        
        // Create temporary textarea for copying
        const tempTextarea = $('<textarea>').val(exportText).appendTo('body').select();
        
        try {
            document.execCommand('copy');
            button.text('Copied!').addClass('button-primary');
            
            setTimeout(function() {
                button.text('Copy to Clipboard').removeClass('button-primary');
            }, 2000);
        } catch (err) {
            showNotice('Failed to copy to clipboard', 'error');
        }
        
        tempTextarea.remove();
    });
    
    // Enter key support for add postal code input
    $('#new-postal-code').on('keypress', function(e) {
        if (e.which === 13) {
            e.preventDefault();
            $('#add-postal-code').click();
        }
    });
    
    // Helper functions
    function showNotice(message, type) {
        // Remove existing notices
        $('.postal-check-notice').remove();
        
        // Create notice element
        const notice = $('<div>')
            .addClass('postal-check-notice notice ' + type)
            .text(message)
            .hide();
        
        // Insert after h1
        $('.wrap h1').after(notice);
        
        // Show with animation
        notice.slideDown(300);
        
        // Auto-hide after 5 seconds
        setTimeout(function() {
            notice.slideUp(300, function() {
                $(this).remove();
            });
        }, 5000);
    }
    
    function addPostalCodeToList(code) {
        const newItem = $('<div>')
            .addClass('postal-code-item')
            .html(
                '<span class="code">' + $('<div>').text(code).html() + '</span>' +
                '<button type="button" class="button button-small remove-postal-code" data-code="' + $('<div>').text(code).html() + '">Remove</button>'
            )
            .hide();
        
        // Add to grid with animation
        $('.postal-codes-grid').append(newItem);
        newItem.fadeIn(300);
        
        // Show grid if it was empty
        if ($('.postal-codes-grid .postal-code-item').length === 1) {
            $('.postal-codes-list p').hide();
        }
    }
    
    function updatePostalCodeCount(count) {
        $('.count').text('(' + count + ')');
    }
    
    function updateExportField() {
        const codes = [];
        $('.postal-code-item .code').each(function() {
            codes.push($(this).text());
        });
        $('#export-postal-codes').val(codes.join(', '));
    }
});
