# Mingalar Mon Website

A modern, interactive vanilla JavaScript website with PHP backend for Mingalar Mon - Building smart, human-friendly technology for local businesses.

## 🌟 Features

- **Fully Responsive Design** - Mobile-first approach with Tailwind CSS
- **Dark/Light Mode** - Automatic theme switching with local storage persistence
- **Smooth Animations** - GSAP-powered animations and scroll effects
- **VIP Waitlist** - Email collection system for early access
- **Collaboration Forms** - Partnership inquiry system
- **SEO Optimized** - Proper meta tags and semantic HTML
- **Montserrat Font** - Professional typography throughout

## 📁 Project Structure

```
mingalarmon/
├── index.html              # Main HTML file
├── assets/                 # Images and media files
│   ├── logo_light.png
│   ├── logo_dark.png
│   ├── top_logo_light.png
│   ├── top_logo_dark.png
│   ├── royal-plate-logo.png
│   └── migalar-mon-logo.png
├── css/
│   └── styles.css         # Custom styles with Montserrat font
├── js/
│   ├── theme.js           # Dark/Light mode toggle
│   ├── navigation.js      # Navigation and menu functionality
│   ├── animations.js      # GSAP animations and scroll effects
│   ├── vip-form.js        # Form handling for VIP waitlist
│   └── main.js            # Main JavaScript functionality
├── php/
│   ├── vip-submit.php           # VIP waitlist backend
│   ├── collaborate-submit.php   # Collaboration form backend
│   └── database-setup.sql       # Database schema
└── README.md
```

## 🚀 Setup Instructions for Hostinger

### 1. Upload Files

1. Connect to your Hostinger account via FTP or File Manager
2. Upload all files from the `mingalarmon` folder to your public_html directory
3. Ensure proper file permissions (644 for files, 755 for directories)

### 2. Database Setup

1. Go to Hostinger Control Panel → Databases → phpMyAdmin
2. Create a new database (e.g., `mingalarmon_db`)
3. Import the `php/database-setup.sql` file to create tables
4. Note your database credentials:
   - Database Host (usually `localhost`)
   - Database Name
   - Database User
   - Database Password

### 3. Configure PHP Files

Update the database credentials in both PHP files:

**php/vip-submit.php** (Line 50-53):
```php
$DB_HOST = 'localhost';
$DB_NAME = 'your_database_name';
$DB_USER = 'your_database_user';
$DB_PASS = 'your_database_password';
```

**php/collaborate-submit.php** (Line 44-47):
```php
$DB_HOST = 'localhost';
$DB_NAME = 'your_database_name';
$DB_USER = 'your_database_user';
$DB_PASS = 'your_database_password';
```

### 4. Configure Email Settings

Update admin email addresses in both PHP files:

**php/vip-submit.php** (Line 137):
```php
$adminEmail = "info@mingalarmon.com"; // Change to your email
```

**php/collaborate-submit.php** (Line 130):
```php
$adminEmail = "info@mingalarmon.com"; // Change to your email
```

### 5. Test the Website

1. Visit your domain: `https://yourdomain.com`
2. Test the VIP waitlist form submission
3. Test the collaboration form
4. Check your database to confirm entries are saved
5. Verify email delivery (check spam folder)

## 🎨 Customization

### Changing Colors

Edit `css/styles.css` to modify the color scheme:
- Primary gold color: `#C29A54` (hsl(42, 65%, 45%))
- Champagne accent: `#D4AF78` (hsl(40, 35%, 65%))

### Changing Font Weights

Montserrat font is loaded with weights: 300, 400, 500, 600, 700, 800

Update in `index.html` (Line 16) if you need different weights.

### Adding Content

All content is in `index.html`. Sections include:
- Hero Section
- About Section
- Mission & Vision
- Products (Royal Plate, GEMS LINK, Fashion Hub)
- VIP Waitlist (NEW)
- Future Expansion
- Philosophy
- Collaborate
- Contact
- Footer

## 🔧 Technical Stack

- **HTML5** - Semantic markup
- **Tailwind CSS** - Utility-first CSS framework (CDN)
- **Vanilla JavaScript** - No framework dependencies
- **GSAP 3.12** - Animation library
- **Lucide Icons** - Modern icon library
- **PHP 7.4+** - Backend processing
- **MySQL** - Database storage
- **Montserrat Font** - Google Fonts

## 📱 Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## 🔒 Security Features

- Input sanitization and validation
- SQL injection prevention (PDO prepared statements)
- XSS protection (filter_var)
- Email validation
- Rate limiting ready
- CSRF protection ready (can be added)

## 📊 Database Tables

### vip_waitlist
- Stores VIP waitlist signups
- Unique email constraint
- Tracks interest selection
- Logs IP addresses

### collaboration_requests
- Stores partnership inquiries
- Status tracking system
- Full contact information
- Notes field for admin use

## 🌐 SEO Optimization

- Proper meta tags
- Open Graph tags
- Semantic HTML5
- Alt tags for images
- Sitemap ready (add robots.txt)
- Mobile-friendly
- Fast loading times

## 📧 Email Configuration

The system sends two types of emails:

1. **User Confirmation** - Sent to users after form submission
2. **Admin Notification** - Sent to admin for new submissions

Make sure your hosting supports PHP mail() function or configure SMTP.

## 🔄 Updates and Maintenance

### Regular Updates
- Check database for spam entries
- Monitor form submissions
- Update content as needed
- Backup database regularly

### Performance Optimization
- Enable caching in Hostinger
- Compress images
- Minify CSS/JS (optional)
- Enable Cloudflare (optional)

## 📞 Support

For technical support or inquiries:
- **Phone**: +95 9761769097
- **Location**: Building 9, 5th Floor, MICT Park, Hlaing Township, Yangon, Myanmar

## 📄 License

© 2026 Mingalar Mon. All rights reserved.

---

**Built with ❤️ for local business empowerment**
