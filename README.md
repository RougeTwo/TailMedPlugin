<<<<<<< HEAD
# Tailmed - Veterinary Telemedicine Plugin

A comprehensive WordPress plugin for UK/EU veterinary telemedicine consultations with booking, payments, and compliance features.

## Features

### Core Functionality (v0.4)
- **Booking System** - Multi-step booking form with shortcode `[tailmed_telemed]`
- **Fee Plans** - Customizable consultation types with pricing and duration
- **Referring Doctors** - Manage veterinary practice referrals
- **Discount Codes** - Flexible discount system with usage limits and expiry
- **Payment Gateways** - Stripe and PayPal integration (stubs included)
- **Reports & Analytics** - Comprehensive reporting on bookings and revenue
- **REST API** - Full API for external integrations
- **RCVS Compliance** - Built with UK veterinary regulations in mind

### Admin Features
- Dashboard with key statistics
- Fee plan management
- Referring doctor database
- Discount code system
- Consultation management
- Revenue reports
- Settings configuration

### Public Features
- Theme-agnostic booking interface
- Multi-step booking process
- Pet information collection
- Discount code application
- Payment processing
- Email confirmations

## Installation

1. Upload the plugin files to `/wp-content/plugins/tailmed/`
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to **Tailmed > Settings** to configure your options
4. Add fee plans in **Tailmed > Fee Plans**
5. (Optional) Add referring doctors in **Tailmed > Referring Doctors**
6. Use the shortcode `[tailmed_telemed]` on any page to display the booking form

## Configuration

### General Settings
- Currency (GBP, EUR, USD)
- Timezone
- Booking buffer time
- Maximum advance booking days
- Enable/disable discount codes
- Require referring doctor selection

### Payment Settings
- **Stripe**: Add your publishable and secret keys
- **PayPal**: Add your client ID and secret, select mode (sandbox/live)

### Compliance Settings
- RCVS compliance mode
- Terms & Conditions page
- Privacy Policy page

## Usage

### Shortcode
\`\`\`
[tailmed_telemed]
\`\`\`

Add this shortcode to any page or post to display the booking form.

### REST API Endpoints

Base URL: `/wp-json/tailmed/v1/`

- `GET /fee-plans` - Get all fee plans
- `GET /doctors` - Get all referring doctors
- `POST /consultations` - Create new consultation
- `GET /consultations` - Get consultations (admin only)
- `POST /discounts/validate` - Validate discount code
- `POST /quote` - Get pricing quote
- `GET /availability` - Get available time slots

## Payment Gateway Integration

The plugin includes stub implementations for Stripe and PayPal. To enable live payments:

### Stripe
1. Sign up at https://stripe.com
2. Get your API keys from the Stripe Dashboard
3. Add keys in **Tailmed > Settings > Payments**
4. Replace stub methods in `includes/payments/class-tailmed-stripe.php` with actual Stripe SDK calls

### PayPal
1. Sign up at https://developer.paypal.com
2. Create a REST API app
3. Get your Client ID and Secret
4. Add credentials in **Tailmed > Settings > Payments**
5. Replace stub methods in `includes/payments/class-tailmed-paypal.php` with actual PayPal SDK calls

## Database Tables

The plugin creates the following custom tables:

- `wp_tailmed_fee_plans` - Consultation fee plans
- `wp_tailmed_doctors` - Referring veterinary practices
- `wp_tailmed_consultations` - Booking records
- `wp_tailmed_discounts` - Discount codes
- `wp_tailmed_payments` - Payment transactions

## Requirements

- WordPress 5.8 or higher
- PHP 7.4 or higher
- MySQL 5.6 or higher

## Support

For support and documentation, visit the plugin settings page or contact your administrator.

## License

GPL v2 or later

## Changelog

### Version 0.4.0
- Initial release
- Booking system with fee plans
- Referring doctor management
- Discount code system
- Payment gateway stubs (Stripe, PayPal)
- Admin reports and settings
- REST API endpoints
- RCVS compliance features
=======
# TailMedPlugin
telemedicine pluging for wordpress websites
>>>>>>> a0036f190333f033e0ba19967a04db2886df92d6
