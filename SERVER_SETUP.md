# 🚀 PDF Tools - Live Server Setup Guide

## Quick Deployment (Ubuntu/Debian)

### 1. One-Command Setup
```bash
# Download and run deployment script
wget https://raw.githubusercontent.com/yourusername/pdf-tools/main/deploy.sh
chmod +x deploy.sh
./deploy.sh
```

### 2. Manual Setup Steps

#### A. Server Preparation
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y apache2 php8.1 php8.1-fpm php8.1-mysql php8.1-xml \
    php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd php8.1-imagick \
    mysql-server libreoffice ghostscript imagemagick poppler-utils
```

#### B. Web Server Configuration
```bash
# Enable Apache modules
sudo a2enmod rewrite ssl headers
sudo systemctl restart apache2

# Create virtual host
sudo nano /etc/apache2/sites-available/pdftools.conf
```

#### C. Database Setup
```bash
# Secure MySQL
sudo mysql_secure_installation

# Create database
sudo mysql -u root -p
CREATE DATABASE pdf_tools;
CREATE USER 'pdf_user'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON pdf_tools.* TO 'pdf_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### D. SSL Certificate
```bash
# Install Certbot
sudo apt install certbot python3-certbot-apache

# Get SSL certificate
sudo certbot --apache -d yourdomain.com
```

## 📁 File Upload & Permissions

### Upload Application Files
```bash
# Create directory
sudo mkdir -p /var/www/html/pdftools

# Upload files (use SCP, SFTP, or Git)
scp -r ./converttools/* user@server:/var/www/html/pdftools/

# Set permissions
sudo chown -R www-data:www-data /var/www/html/pdftools
sudo chmod -R 755 /var/www/html/pdftools
sudo chmod -R 777 /var/www/html/pdftools/{uploads,temp,output,logs}
```

### Create Required Directories
```bash
cd /var/www/html/pdftools
sudo mkdir -p uploads temp output logs config
sudo chmod 777 uploads temp output logs
```

## 🔧 Configuration Files

### Apache Virtual Host (`/etc/apache2/sites-available/pdftools.conf`)
```apache
<VirtualHost *:80>
    ServerName pdftools.yourdomain.com
    DocumentRoot /var/www/html/pdftools
    
    <Directory /var/www/html/pdftools>
        AllowOverride All
        Require all granted
        Options -Indexes
    </Directory>
    
    # File upload settings
    php_value upload_max_filesize 100M
    php_value post_max_size 100M
    php_value memory_limit 512M
    php_value max_execution_time 300
    
    # Security headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    
    ErrorLog ${APACHE_LOG_DIR}/pdftools_error.log
    CustomLog ${APACHE_LOG_DIR}/pdftools_access.log combined
</VirtualHost>

<VirtualHost *:443>
    ServerName pdftools.yourdomain.com
    DocumentRoot /var/www/html/pdftools
    
    SSLEngine on
    SSLCertificateFile /etc/letsencrypt/live/pdftools.yourdomain.com/fullchain.pem
    SSLCertificateKeyFile /etc/letsencrypt/live/pdftools.yourdomain.com/privkey.pem
    
    # Same configuration as port 80
    <Directory /var/www/html/pdftools>
        AllowOverride All
        Require all granted
        Options -Indexes
    </Directory>
    
    # File upload settings
    php_value upload_max_filesize 100M
    php_value post_max_size 100M
    php_value memory_limit 512M
    php_value max_execution_time 300
    
    # Security headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
</VirtualHost>
```

### PHP Configuration (`/etc/php/8.1/apache2/php.ini`)
```ini
# File uploads
upload_max_filesize = 100M
post_max_size = 100M
max_file_uploads = 20
memory_limit = 512M
max_execution_time = 300
max_input_time = 300

# Error handling
display_errors = Off
log_errors = On
error_log = /var/log/php/error.log

# Security
expose_php = Off
allow_url_fopen = Off
allow_url_include = Off

# Session security
session.cookie_httponly = 1
session.cookie_secure = 1
session.use_strict_mode = 1
```

### Security .htaccess
```apache
# Security configuration
RewriteEngine On

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Hide sensitive files
<Files "*.log">
    Require all denied
</Files>

<Files "config.php">
    Require all denied
</Files>

<FilesMatch "\.(htaccess|htpasswd|ini|log|sh|sql|conf)$">
    Require all denied
</FilesMatch>

# Prevent access to directories
RedirectMatch 403 ^/config/
RedirectMatch 403 ^/logs/
RedirectMatch 403 ^/temp/

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
Header always set Referrer-Policy "strict-origin-when-cross-origin"
```

## 🔐 Security Hardening

### 1. Firewall Setup
```bash
sudo ufw enable
sudo ufw allow 22      # SSH
sudo ufw allow 80      # HTTP
sudo ufw allow 443     # HTTPS
sudo ufw status
```

### 2. Fail2Ban (Optional)
```bash
sudo apt install fail2ban
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

### 3. File Permissions
```bash
# Set secure permissions
find /var/www/html/pdftools -type d -exec chmod 755 {} \;
find /var/www/html/pdftools -type f -exec chmod 644 {} \;

# Writable directories
chmod 777 /var/www/html/pdftools/{uploads,temp,output,logs}

# Protect config files
chmod 600 /var/www/html/pdftools/config/*.php
```

## 🔄 Automated Tasks

### Cron Jobs for Cleanup
```bash
# Edit crontab
crontab -e

# Add these lines:
# Clean temp files daily at 2 AM
0 2 * * * find /var/www/html/pdftools/temp -type f -mtime +1 -delete

# Clean uploads weekly at 3 AM
0 3 * * 0 find /var/www/html/pdftools/uploads -type f -mtime +7 -delete

# Clean output files every 3 days at 4 AM
0 4 */3 * * find /var/www/html/pdftools/output -type f -mtime +3 -delete

# Restart services weekly
0 5 * * 0 systemctl restart apache2
```

### Log Rotation
```bash
# Create log rotation config
sudo nano /etc/logrotate.d/pdftools

# Add content:
/var/www/html/pdftools/logs/*.log {
    daily
    missingok
    rotate 30
    compress
    delaycompress
    notifempty
    copytruncate
    su www-data www-data
}
```

## 📊 Monitoring & Maintenance

### 1. System Monitoring Script
```bash
#!/bin/bash
# /var/www/html/pdftools/monitor.sh

echo "=== PDF Tools Server Status ==="
echo "Date: $(date)"
echo

echo "=== Disk Usage ==="
df -h /var/www/html/pdftools

echo "=== Memory Usage ==="
free -h

echo "=== CPU Load ==="
uptime

echo "=== Active Processes ==="
ps aux | grep -E "(apache2|php|libreoffice)" | grep -v grep

echo "=== Recent Errors ==="
tail -n 10 /var/www/html/pdftools/logs/error.log

echo "=== Service Status ==="
systemctl status apache2 --no-pager -l
```

### 2. Health Check Endpoint
Create `/var/www/html/pdftools/health.php`:
```php
<?php
header('Content-Type: application/json');

$health = [
    'status' => 'ok',
    'timestamp' => date('Y-m-d H:i:s'),
    'version' => '1.0.0',
    'checks' => []
];

// Check disk space
$diskFree = disk_free_space('.');
$diskTotal = disk_total_space('.');
$diskUsage = (($diskTotal - $diskFree) / $diskTotal) * 100;

$health['checks']['disk'] = [
    'status' => $diskUsage < 90 ? 'ok' : 'warning',
    'usage_percent' => round($diskUsage, 2),
    'free_space' => formatBytes($diskFree)
];

// Check required directories
$dirs = ['uploads', 'temp', 'output', 'logs'];
foreach ($dirs as $dir) {
    $health['checks']['directories'][$dir] = [
        'exists' => is_dir($dir),
        'writable' => is_writable($dir)
    ];
}

// Check external tools
$tools = ['gs', 'convert', 'libreoffice'];
foreach ($tools as $tool) {
    exec("which $tool 2>/dev/null", $output, $returnCode);
    $health['checks']['tools'][$tool] = $returnCode === 0;
}

function formatBytes($bytes, $precision = 2) {
    $units = array('B', 'KB', 'MB', 'GB', 'TB');
    
    for ($i = 0; $bytes > 1024; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}

echo json_encode($health, JSON_PRETTY_PRINT);
?>
```

## 🚀 Performance Optimization

### 1. PHP OPcache
```ini
# Add to php.ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
opcache.revalidate_freq=0
```

### 2. Apache Optimization
```apache
# Add to apache2.conf
KeepAlive On
MaxKeepAliveRequests 100
KeepAliveTimeout 5

# Enable compression
LoadModule deflate_module modules/mod_deflate.so
<Location />
    SetOutputFilter DEFLATE
    SetEnvIfNoCase Request_URI \
        \.(?:gif|jpe?g|png)$ no-gzip dont-vary
    SetEnvIfNoCase Request_URI \
        \.(?:exe|t?gz|zip|bz2|sit|rar)$ no-gzip dont-vary
</Location>
```

### 3. MySQL Optimization
```sql
-- Add to /etc/mysql/mysql.conf.d/mysqld.cnf
[mysqld]
innodb_buffer_pool_size = 256M
innodb_log_file_size = 64M
query_cache_type = 1
query_cache_size = 32M
```

## 🧪 Testing Deployment

### 1. Basic Functionality Test
```bash
# Test LibreOffice
libreoffice --headless --version

# Test Ghostscript
gs --version

# Test ImageMagick
convert --version

# Test web server
curl -I https://yourdomain.com
```

### 2. Application Test
1. Visit `https://yourdomain.com/install.php`
2. Complete the installation wizard
3. Test file upload and conversion
4. Check error logs: `tail -f /var/log/apache2/error.log`

## 🔧 Troubleshooting

### Common Issues:

1. **Permission Denied**
   ```bash
   sudo chown -R www-data:www-data /var/www/html/pdftools
   sudo chmod -R 755 /var/www/html/pdftools
   ```

2. **LibreOffice Not Working**
   ```bash
   sudo apt install libreoffice --no-install-recommends
   libreoffice --headless --help
   ```

3. **Upload Size Limit**
   ```bash
   # Check current limits
   php -i | grep -E "(upload_max_filesize|post_max_size|memory_limit)"
   ```

4. **SSL Certificate Issues**
   ```bash
   sudo certbot renew --dry-run
   sudo systemctl reload apache2
   ```

### Log Files to Check:
- Apache: `/var/log/apache2/error.log`
- PHP: `/var/log/php/error.log`
- Application: `/var/www/html/pdftools/logs/error.log`
- System: `/var/log/syslog`

## 📋 Production Checklist

- [ ] Server updated and secured
- [ ] Web server configured with SSL
- [ ] Database created and secured
- [ ] File permissions set correctly
- [ ] External tools installed and tested
- [ ] Firewall configured
- [ ] Automated backups setup
- [ ] Monitoring configured
- [ ] Log rotation setup
- [ ] Cleanup cron jobs scheduled
- [ ] Health check endpoint working
- [ ] Performance optimization applied
- [ ] Security headers configured
- [ ] Error handling tested
- [ ] Load testing completed

## 🔄 Maintenance Schedule

### Daily:
- Monitor disk space and memory usage
- Check error logs for issues
- Verify service status

### Weekly:
- Clean temporary files
- Review security logs
- Update system packages
- Restart services

### Monthly:
- Full system backup
- Security audit
- Performance review
- SSL certificate check
- Database optimization

Your PDF Tools web application is now ready for production use! 🎉
