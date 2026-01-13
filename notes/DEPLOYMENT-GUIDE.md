# Deployment Guide for Hostinger

This guide will walk you through deploying the Mingalar Mon website to Hostinger hosting.

## 📋 Pre-Deployment Checklist

- [ ] Hostinger hosting account active
- [ ] Domain name configured (if applicable)
- [ ] FTP/SFTP credentials available
- [ ] Database access credentials from Hostinger
- [ ] SSL certificate installed (recommended)

## 🚀 Step-by-Step Deployment

### Step 1: Access Hostinger Control Panel

1. Log in to your Hostinger account at https://hpanel.hostinger.com
2. Select your hosting plan
3. Navigate to your website's control panel

### Step 2: Create Database

1. Go to **Databases** → **MySQL Databases**
2. Click **Create New Database**
3. Name it: `mingalarmon_db` (or your preferred name)
4. Create a database user with a strong password
5. **Save these credentials** - you'll need them later:
   ```
   Database Host: localhost
   Database Name: [your_db_name]
   Database User: [your_db_user]
   Database Password: [your_db_password]
   ```

### Step 3: Import Database Schema

1. Go to **phpMyAdmin** from the Databases section
2. Select your newly created database
3. Click on the **Import** tab
4. Choose file: `php/database-setup.sql`
5. Click **Go** to execute
6. Verify tables were created: `vip_waitlist` and `collaboration_requests`

### Step 4: Upload Website Files

**Option A: Using File Manager (Recommended for beginners)**

1. Go to **Files** → **File Manager**
2. Navigate to `public_html` directory
3. If there's an existing `index.html`, delete or rename it
4. Upload all files from `mingalarmon` folder:
   - `index.html`
   - `.htaccess`
   - `README.md`
   - `assets/` folder (with all images)
   - `css/` folder
   - `js/` folder
   - `php/` folder

**Option B: Using FTP/SFTP**

1. Get FTP credentials from **Files** → **FTP Accounts**
2. Use an FTP client (FileZilla, Cyberduck, etc.)
3. Connect to your server:
   ```
   Host: ftp.yourdomain.com
   Username: [your_ftp_username]
   Password: [your_ftp_password]
   Port: 21 (FTP) or 22 (SFTP)
   ```
4. Upload all files to `public_html` directory

### Step 5: Configure PHP Files

1. In File Manager, navigate to `public_html/php/`
2. Edit `vip-submit.php`:
   - Right-click → Edit
   - Find lines 50-53
   - Update database credentials:
     ```php
     $DB_HOST = 'localhost';
     $DB_NAME = 'your_actual_db_name';
     $DB_USER = 'your_actual_db_user';
     $DB_PASS = 'your_actual_db_password';
     ```
   - Find line 137 and update admin email:
     ```php
     $adminEmail = "your-email@yourdomain.com";
     ```
   - Save changes

3. Edit `collaborate-submit.php`:
   - Repeat the same process
   - Update database credentials (lines 44-47)
   - Update admin email (line 130)
   - Save changes

### Step 6: Set File Permissions

Ensure proper permissions in File Manager:
- Files: `644` (rw-r--r--)
- Directories: `755` (rwxr-xr-x)
- PHP files: `644`

To set permissions in File Manager:
1. Right-click on file/folder
2. Select **Permissions**
3. Set appropriate values

### Step 7: Enable SSL (Highly Recommended)

1. Go to **Security** → **SSL**
2. Install free SSL certificate (Let's Encrypt)
3. After installation, enable "Force HTTPS"
4. Uncomment lines in `.htaccess` to force HTTPS:
   ```apache
   RewriteCond %{HTTPS} off
   RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
   ```

### Step 8: Test Your Website

1. **Visit your domain**: `https://yourdomain.com`
2. **Test navigation**: Click through all menu items
3. **Test theme toggle**: Switch between light/dark modes
4. **Test VIP Form**:
   - Fill out the VIP waitlist form
   - Submit and check for success message
   - Verify entry in database (phpMyAdmin)
   - Check email (inbox/spam) for confirmation
5. **Test Collaboration Form**:
   - Submit a test collaboration request
   - Check database for entry
   - Verify admin receives notification email
6. **Test responsiveness**: Check on mobile devices

### Step 9: Email Configuration

If emails are not working:

1. **Check PHP mail() function**:
   - Create test file: `test-email.php`
   ```php
   <?php
   $to = "your-email@example.com";
   $subject = "Test Email";
   $message = "This is a test email from Hostinger.";
   $headers = "From: noreply@yourdomain.com";
   
   if(mail($to, $subject, $message, $headers)) {
       echo "Email sent successfully!";
   } else {
       echo "Email sending failed.";
   }
   ?>
   ```
   - Visit the file in browser to test

2. **Alternative: Use SMTP** (if mail() doesn't work):
   - Install PHPMailer library
   - Use Gmail SMTP or your domain's SMTP
   - Update PHP files to use SMTP instead of mail()

### Step 10: Monitor and Maintain

1. **Check database regularly**:
   - Go to phpMyAdmin
   - Review `vip_waitlist` table for new signups
   - Check `collaboration_requests` for inquiries

2. **Set up automatic backups**:
   - Go to **Files** → **Backups**
   - Enable automatic backups
   - Download backup manually before major changes

3. **Monitor email delivery**:
   - Test forms weekly
   - Check spam folder
   - Ensure admin notifications are received

## 🔧 Troubleshooting

### Issue: Website shows white screen
**Solution**: Check file permissions and PHP error logs in Hostinger control panel

### Issue: Database connection errors
**Solution**: Verify database credentials in PHP files match those from Hostinger

### Issue: Forms not submitting
**Solution**: 
- Check browser console for JavaScript errors
- Verify PHP files have correct permissions (644)
- Check PHP error logs

### Issue: Emails not being sent
**Solution**:
- Verify SPF/DKIM records are set for your domain
- Check Hostinger's email sending limits
- Consider using SMTP instead of mail()

### Issue: Images not loading
**Solution**: 
- Verify image paths are correct (case-sensitive on Linux)
- Check file permissions
- Clear browser cache

### Issue: CSS/JS not loading
**Solution**:
- Check file paths in index.html
- Verify files were uploaded correctly
- Clear browser cache

## 📊 Performance Optimization

1. **Enable Caching**:
   - Hostinger Control Panel → **Speed** → **Cache Manager**
   - Enable browser caching

2. **Optimize Images**:
   - Use tools like TinyPNG to compress images before upload
   - Consider WebP format for better compression

3. **Cloudflare Integration** (Optional):
   - Go to **Advanced** → **Cloudflare**
   - Enable Cloudflare for CDN and DDoS protection

4. **Enable PHP OPCache**:
   - Go to **Advanced** → **PHP Configuration**
   - Enable OPCache extension

## 🔒 Security Best Practices

1. **Keep backups**: Download weekly backups
2. **Strong passwords**: Use complex database passwords
3. **Update regularly**: Check for security updates
4. **Monitor logs**: Review access and error logs
5. **Limit login attempts**: Use Hostinger's security features
6. **Use HTTPS**: Always force HTTPS

## 📈 Post-Launch Checklist

- [ ] SSL certificate active and HTTPS working
- [ ] All forms tested and working
- [ ] Database connections verified
- [ ] Email notifications tested
- [ ] Mobile responsiveness confirmed
- [ ] All images loading correctly
- [ ] Navigation working smoothly
- [ ] Theme toggle functioning
- [ ] Admin email configured correctly
- [ ] Backups scheduled
- [ ] Analytics added (optional - Google Analytics)
- [ ] Sitemap submitted to Google Search Console
- [ ] robots.txt configured

## 🆘 Support Resources

- **Hostinger Knowledge Base**: https://support.hostinger.com
- **Hostinger Live Chat**: Available 24/7 in control panel
- **Community Forum**: https://community.hostinger.com
- **Contact**: +95 9761769097 (Mingalar Mon)

## 📝 Notes

- Default file to load: `index.html`
- PHP version recommended: 7.4 or 8.0+
- Time to go live: Typically 15-30 minutes after DNS propagation
- Database location: Same server as website (localhost)

---

**Congratulations!** Your Mingalar Mon website should now be live! 🎉

Share your website: `https://yourdomain.com`
