=== Postal Check for WooCommerce ===
Contributors: postal-check
Tags: woocommerce, postal code, validation, checkout, cart
Requires at least: 5.0
Tested up to: 6.4
Stable tag: 1.0.0
License: GPL v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A lightweight WooCommerce plugin that adds postal code validation on the cart page before allowing users to proceed to checkout.

== Description ==

Postal Check for WooCommerce adds a simple postal code validation system to your WooCommerce cart page. Similar to Shopify, it prevents users from proceeding to checkout until they enter a valid postal code from your predefined delivery areas.

**Features:**
- Simple postal code input field on cart page
- AJAX validation against predefined postal codes
- Enables/disables checkout button based on validation
- Backend validation to prevent bypass
- Session storage for validated postal codes
- Clean, minimal interface
- No external dependencies

== Installation ==

1. Download the plugin as a ZIP file
2. Go to WordPress Admin → Plugins → Add New
3. Click "Upload Plugin" and select the ZIP file
4. Activate the plugin
5. Configure your allowed postal codes (see Configuration section)

== Configuration ==

To modify the allowed postal codes, edit the `postal-check.php` file and update the `$allowed_postal_codes` array in the `Postal_Check_WC` class:

```php
private $allowed_postal_codes = array(
    '10001', '10002', '10003',  // Add your postal codes here
    '20001', '20002', '20003',
    // Add more postal codes as needed
);
```

== Usage ==

1. Go to your WooCommerce cart page
2. Enter a postal code in the "Check Delivery Area" section
3. Click "Check" to validate
4. If valid, the "Proceed to Checkout" button will be enabled
5. If invalid, an error message will be shown and checkout will remain disabled

== Frequently Asked Questions ==

= How do I add more postal codes? =

Edit the plugin file and update the `$allowed_postal_codes` array with your desired postal codes.

= Can I use this with any theme? =

Yes, this plugin is theme-independent and works with any WooCommerce-compatible theme.

= Does this work with AJAX cart updates? =

Yes, the plugin uses AJAX for validation and works with WooCommerce's AJAX cart functionality.

= Is customer data stored permanently? =

No, postal codes are only stored temporarily in the WooCommerce session and are cleared when the session expires.

== Changelog ==

= 1.0.0 =
* Initial release
* Basic postal code validation functionality
* AJAX frontend validation
* Backend checkout validation
* Session storage for validated codes

== Upgrade Notice ==

= 1.0.0 =
Initial release. No upgrade requirements.
