# 🏥 Tailmed Plugin - Setup & Running Guide

## ✅ Current Status
- **WordPress Site**: Running at `http://tailmed.local`
- **Next.js Frontend**: Running at `http://localhost:3000`
- **Plugin Location**: `/wp-content/plugins/tailmed-plugin(Alpha)/`

## 🚀 How to Run the Plugin

### Step 1: Activate the WordPress Plugin

1. **Access WordPress Admin**:
   - Navigate to: `http://tailmed.local/wp-admin`
   - Login with your WordPress credentials

2. **Activate Plugin**:
   - Go to **Plugins** → **Installed Plugins**
   - Find "Tailmed" plugin
   - Click **Activate**
   - This will:
     - Create database tables
     - Set up default options
     - Initialize admin menus

### Step 2: Configure Plugin Settings

1. **Access Tailmed Admin**:
   - In WordPress admin, look for **Tailmed** in the left menu
   - Click on **Tailmed** → **Settings**

2. **Basic Configuration**:
   ```
   Currency: GBP (UK Pounds)
   Timezone: Europe/London
   Booking Buffer: 15 minutes
   Max Advance Days: 30
   RCVS Compliance: Enabled
   ```

3. **Payment Gateway Setup**:
   - **Stripe**: Add your Stripe API keys
   - **PayPal**: Configure PayPal credentials
   - Test mode recommended for development

### Step 3: Set Up Initial Data

1. **Add Fee Plans** (`Tailmed` → `Fee Plans`):
   ```
   Basic Consultation - £45.00 - 30 minutes
   Follow-up Consultation - £35.00 - 20 minutes
   Emergency Consultation - £75.00 - 45 minutes
   ```

2. **Add Referring Doctors** (`Tailmed` → `Doctors`):
   ```
   Practice: Sample Veterinary Practice
   Contact: Dr. John Smith
   Email: john@samplevets.co.uk
   RCVS: 12345678
   ```

3. **Create Discount Codes** (`Tailmed` → `Discounts`):
   ```
   Code: WELCOME10
   Type: Percentage
   Value: 10%
   ```

### Step 4: Test the Plugin

#### Option A: WordPress Shortcode
1. **Create New Page**:
   - Go to **Pages** → **Add New**
   - Title: "Book Consultation"
   - Content: `[tailmed_telemed]`
   - Publish the page

2. **Test Booking Flow**:
   - Visit the page on frontend
   - Complete booking form
   - Test payment process

#### Option B: Next.js Frontend
1. **Access React App**:
   - Navigate to: `http://localhost:3000`
   - Modern UI with Tailwind CSS
   - Integration with WordPress backend via API

#### Option C: Direct API Testing
```bash
# Test REST API endpoints
GET http://tailmed.local/wp-json/tailmed/v1/fee-plans
GET http://tailmed.local/wp-json/tailmed/v1/doctors
POST http://tailmed.local/wp-json/tailmed/v1/consultations
```

## 🧪 Testing Checklist

### Frontend Tests
- [ ] Next.js app loads at `http://localhost:3000`
- [ ] React components render properly
- [ ] Tailwind CSS styles applied
- [ ] Form components functional

### WordPress Tests
- [ ] Plugin activates without errors
- [ ] Admin menu appears
- [ ] Database tables created
- [ ] Settings save properly

### Integration Tests
- [ ] Shortcode renders booking form
- [ ] API endpoints respond
- [ ] Payment gateways connect
- [ ] Email notifications work
- [ ] Database stores bookings

### Booking Flow Tests
1. **Select Fee Plan**: Choose consultation type
2. **Enter Details**: Client and pet information
3. **Schedule**: Pick date and time
4. **Payment**: Process payment via Stripe/PayPal
5. **Confirmation**: Receive booking confirmation

## 🔧 Troubleshooting

### Common Issues

1. **Plugin Not Visible**:
   - Check plugin folder name: `tailmed-plugin(Alpha)`
   - Verify `tailmed.php` exists
   - Check WordPress error logs

2. **Database Errors**:
   - Ensure MySQL is running
   - Check database permissions
   - Verify wp-config.php settings

3. **Payment Issues**:
   - Add valid API keys
   - Enable test mode first
   - Check webhook URLs

4. **Next.js Errors**:
   - Run `npm install --legacy-peer-deps`
   - Check for port conflicts
   - Verify dependencies installed

## 📊 Plugin Features Overview

### Admin Features
- Dashboard with booking statistics
- Fee plan management
- Doctor/practice management
- Discount code system
- Payment gateway configuration
- RCVS compliance settings
- Detailed reporting

### Public Features
- Responsive booking form
- Real-time availability checking
- Multiple payment options
- Email confirmations
- Discount code support
- Mobile-friendly interface

### Technical Features
- REST API endpoints
- Secure payment processing
- Database optimization
- Internationalization ready
- Hook system for extensions
- Modern PHP coding standards

## 🎯 Next Steps

1. **Production Deployment**:
   - Build Next.js for production: `npm run build`
   - Configure live payment gateways
   - Set up SSL certificates
   - Enable caching

2. **Customization**:
   - Modify UI components
   - Add custom fee plan types
   - Integrate with veterinary software
   - Add custom notification templates

3. **Extensions**:
   - Video call integration
   - Calendar sync
   - SMS notifications
   - Advanced reporting

---

## 🆘 Support

For technical support or questions:
- Check WordPress error logs
- Review browser console for JavaScript errors
- Verify database table structure
- Test API endpoints individually

**The plugin is now ready to use! Both WordPress backend and Next.js frontend are running successfully.**