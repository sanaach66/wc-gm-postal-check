# Postal Check for WooCommerce - Installation Instructions

## Quick Installation

1. **Upload Plugin Files**
   - Copy the entire `postal-check` folder to your WordPress plugins directory:
   - Path: `/wp-content/plugins/postal-check/`

2. **Activate Plugin**
   - Go to WordPress Admin → Plugins
   - Find "Postal Check for WooCommerce" and click "Activate"

3. **Configure Postal Codes**
   - Edit `postal-check/postal-check.php`
   - Find the `$allowed_postal_codes` array (around line 25)
   - Replace the sample postal codes with your actual delivery areas:
   ```php
   private $allowed_postal_codes = array(
       'YOUR_POSTAL_CODE_1',
       'YOUR_POSTAL_CODE_2',
       'YOUR_POSTAL_CODE_3',
       // Add more as needed
   );
   ```

4. **Test the Plugin**
   - Go to your WooCommerce cart page
   - Try entering both valid and invalid postal codes
   - Verify checkout button behavior

## File Structure

```
postal-check/
├── postal-check.php          # Main plugin file
├── assets/
│   └── postal-check.js       # Frontend JavaScript
├── readme.txt                # WordPress readme
└── installation-instructions.md # This file
```

## How It Works

1. **Cart Page**: Shows postal code input field above "Proceed to Checkout" button
2. **Validation**: AJAX request validates postal code against predefined list
3. **UI Response**: 
   - Valid: Shows success message, enables checkout button
   - Invalid: Shows error message, keeps checkout disabled
4. **Backend Protection**: Prevents checkout bypass even if frontend is manipulated

## Customization

### Adding More Postal Codes
Edit the `$allowed_postal_codes` array in the main plugin file.

### Changing Messages
Update the message strings in the `wp_localize_script` call (around line 85).

### Styling
The plugin uses minimal inline styling. For custom styling, add CSS to your theme's stylesheet targeting:
- `.postal-check-container`
- `.postal-check-form`
- `#postal-code-message`

## Troubleshooting

**Plugin not working?**
- Ensure WooCommerce is active
- Check that you're on the cart page
- Verify browser console for JavaScript errors

**Checkout button stays disabled?**
- Check if postal code is in the allowed list
- Verify AJAX requests are completing successfully
- Check for conflicts with other plugins

**Need help?**
- The plugin uses WordPress hooks and WooCommerce standards
- All code is commented for easy modification
- No external dependencies required

## Security Features

- Nonce verification for all AJAX requests
- Input sanitization using WordPress functions
- Backend validation prevents frontend bypass
- Session-based storage (no permanent data storage)

## Requirements

- WordPress 5.0 or higher
- WooCommerce 3.0 or higher
- PHP 7.4 or higher (recommended)
