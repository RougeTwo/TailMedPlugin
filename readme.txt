=== Tailmed ===
Contributors: tailmed
Tags: telemedicine, veterinary, booking, payments, consultation
Requires at least: 5.8
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 0.4.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Telemedicine platform for UK/EU veterinary surgeons with booking, payments, and compliance features.

== Description ==

Tailmed is a comprehensive telemedicine solution designed specifically for UK and EU veterinary practices. It provides:

* **Booking System** - Easy-to-use consultation booking with customizable fee plans
* **Payment Integration** - Stripe and PayPal support for secure payments
* **Referring Doctor Management** - Track and manage referring veterinary practices
* **Discount Codes** - Flexible discount system with usage limits and expiry dates
* **RCVS Compliance** - Built with UK veterinary regulations in mind
* **Reports & Analytics** - Comprehensive reporting on bookings and revenue
* **Theme Agnostic** - Works with any WordPress theme
* **Page Builder Support** - Compatible with Elementor and WPBakery

== Installation ==

1. Upload the plugin files to `/wp-content/plugins/tailmed/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Tailmed > Settings to configure your options
4. Add fee plans and referring doctors
5. Use the shortcode `[tailmed_telemed]` on any page to display the booking form

== Frequently Asked Questions ==

= How do I display the booking form? =

Use the shortcode `[tailmed_telemed]` on any page or post.

= Which payment gateways are supported? =

Currently Stripe and PayPal are supported. You'll need to add your API keys in the settings.

= Is this RCVS compliant? =

The plugin is designed with RCVS telehealth guidelines in mind, but you should ensure your practice follows all applicable regulations.

== Changelog ==

= 0.4.0 =
* Initial release
* Booking system with fee plans
* Referring doctor management
* Discount code system
* Payment gateway stubs (Stripe, PayPal)
* Admin reports and settings
* REST API endpoints
