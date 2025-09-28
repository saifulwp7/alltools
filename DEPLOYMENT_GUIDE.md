# PDF Tools Web App - Live Server Deployment Guide

## 🚀 Server Requirements

### Minimum System Requirements
- **OS**: Ubuntu 20.04+ / CentOS 8+ / Debian 11+
- **RAM**: 2GB minimum, 4GB recommended
- **Storage**: 10GB minimum, 20GB recommended
- **CPU**: 2 cores minimum

### Software Stack
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **PHP**: 8.0+ (with required extensions)
- **Database**: MySQL 8.0+ or MariaDB 10.6+
- **LibreOffice**: 7.0+ (for document conversion)
- **Ghostscript**: 9.50+ (for PDF processing)
- **ImageMagick**: 7.0+ (for image processing)

## 📦 Installation Steps

### 1. Update System
```bash
# Ubuntu/Debian
sudo apt update && sudo apt upgrade -y

# CentOS/RHEL
sudo yum update -y
```

### 2. Install Web Server & PHP

#### Apache + PHP (Ubuntu/Debian)
```bash
sudo apt install apache2 php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd php8.1-imagick -y

# Enable modules
sudo a2enmod rewrite
sudo a2enmod php8.1
sudo systemctl restart apache2
```

#### Nginx + PHP (Ubuntu/Debian)
```bash
sudo apt install nginx php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-gd php8.1-imagick -y
sudo systemctl enable nginx php8.1-fpm
sudo systemctl start nginx php8.1-fpm
```

### 3. Install Database
```bash
# MySQL
sudo apt install mysql-server -y
sudo mysql_secure_installation

# Create database
sudo mysql -u root -p
CREATE DATABASE pdf_tools;
CREATE USER 'pdf_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON pdf_tools.* TO 'pdf_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4. Install LibreOffice (Critical for PDF conversion)
```bash
# Ubuntu/Debian
sudo apt install libreoffice --no-install-recommends -y

# Verify installation
libreoffice --version
libreoffice --headless --help
```

### 5. Install Ghostscript
```bash
sudo apt install ghostscript -y
gs --version
```

### 6. Install ImageMagick
```bash
sudo apt install imagemagick -y
convert --version
```

### 7. Install Additional Tools
```bash
# PDF utilities
sudo apt install poppler-utils qpdf pdftk -y

# Image processing
sudo apt install webp jpegoptim optipng -y

# Compression tools
sudo apt install zip unzip p7zip-full -y
```

## 🔧 Configuration

### PHP Configuration (php.ini)
```ini
# File uploads
upload_max_filesize = 100M
post_max_size = 100M
max_file_uploads = 20
memory_limit = 512M
max_execution_time = 300

# Error reporting (disable in production)
display_errors = Off
log_errors = On
error_log = /var/log/php/error.log

# Security
expose_php = Off
allow_url_fopen = Off
```

### Apache Virtual Host
```apache
<VirtualHost *:80>
    ServerName pdftools.yourdomain.com
    DocumentRoot /var/www/html/converttools
    
    <Directory /var/www/html/converttools>
        AllowOverride All
        Require all granted
    </Directory>
    
    # Security headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    
    ErrorLog ${APACHE_LOG_DIR}/pdftools_error.log
    CustomLog ${APACHE_LOG_DIR}/pdftools_access.log combined
</VirtualHost>
```

### Nginx Configuration
```nginx
server {
    listen 80;
    server_name pdftools.yourdomain.com;
    root /var/www/html/converttools;
    index index.php index.html;
    
    client_max_body_size 100M;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # Security
    add_header X-Content-Type-Options nosniff;
    add_header X-Frame-Options DENY;
    add_header X-XSS-Protection "1; mode=block";
}
```

## 📁 File Deployment

### 1. Upload Files
```bash
# Create directory
sudo mkdir -p /var/www/html/converttools

# Upload your files
scp -r ./converttools/* user@server:/var/www/html/converttools/

# Set permissions
sudo chown -R www-data:www-data /var/www/html/converttools
sudo chmod -R 755 /var/www/html/converttools
sudo chmod -R 777 /var/www/html/converttools/uploads
sudo chmod -R 777 /var/www/html/converttools/temp
```

### 2. Create Required Directories
```bash
cd /var/www/html/converttools
sudo mkdir -p uploads temp logs cache
sudo chmod 777 uploads temp logs cache
```

## 🔐 Security Configuration

### 1. SSL Certificate (Let's Encrypt)
```bash
sudo apt install certbot python3-certbot-apache -y
sudo certbot --apache -d pdftools.yourdomain.com
```

### 2. Firewall Setup
```bash
sudo ufw enable
sudo ufw allow 22
sudo ufw allow 80
sudo ufw allow 443
```

### 3. File Security
```bash
# Protect sensitive files
echo "deny from all" | sudo tee /var/www/html/converttools/config/.htaccess
echo "deny from all" | sudo tee /var/www/html/converttools/logs/.htaccess
```

## 🗄️ Database Setup

### Create Configuration File
```php
<?php
// config/database.php
define('DB_HOST', 'localhost');
define('DB_NAME', 'pdf_tools');
define('DB_USER', 'pdf_user');
define('DB_PASS', 'secure_password');

// LibreOffice path (from your test)
define('LIBREOFFICE_PATH', '/usr/bin/libreoffice');

// File paths
define('UPLOAD_PATH', '/var/www/html/converttools/uploads/');
define('TEMP_PATH', '/var/www/html/converttools/temp/');
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100MB
?>
```

## 🔄 Process Management

### 1. Create Systemd Service for Background Processing
```bash
sudo nano /etc/systemd/system/pdf-processor.service
```

```ini
[Unit]
Description=PDF Tools Background Processor
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/html/converttools
ExecStart=/usr/bin/php /var/www/html/converttools/process_queue.php
Restart=always
RestartSec=10

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl enable pdf-processor
sudo systemctl start pdf-processor
```

## 📊 Monitoring & Logs

### 1. Log Rotation
```bash
sudo nano /etc/logrotate.d/pdftools
```

```
/var/www/html/converttools/logs/*.log {
    daily
    missingok
    rotate 30
    compress
    delaycompress
    notifempty
    copytruncate
}
```

### 2. Monitoring Script
```bash
#!/bin/bash
# monitor.sh
cd /var/www/html/converttools

# Check disk space
df -h /var/www/html/converttools

# Check processes
ps aux | grep -E "(libreoffice|soffice|php)"

# Check logs for errors
tail -n 50 logs/error.log
```

## 🚀 Performance Optimization

### 1. PHP OPcache
```ini
# In php.ini
opcache.enable=1
opcache.memory_consumption=256
opcache.max_accelerated_files=20000
opcache.validate_timestamps=0
```

### 2. Cleanup Cron Job
```bash
# Add to crontab
0 2 * * * find /var/www/html/converttools/temp -type f -mtime +1 -delete
0 3 * * * find /var/www/html/converttools/uploads -type f -mtime +7 -delete
```

## 🧪 Testing Deployment

### 1. Test LibreOffice
```bash
cd /var/www/html/converttools
php test_libreoffice.php
```

### 2. Test Conversions
```bash
# Test PDF to Word
libreoffice --headless --convert-to docx test.pdf --outdir /tmp

# Test PDF compression
gs -sDEVICE=pdfwrite -dCompatibilityLevel=1.4 -dPDFSETTINGS=/ebook -dNOPAUSE -dQUIET -dBATCH -sOutputFile=output.pdf input.pdf
```

## 🔧 Troubleshooting

### Common Issues:
1. **LibreOffice not found**: Install with `sudo apt install libreoffice`
2. **Permission denied**: Check file permissions and ownership
3. **Memory errors**: Increase PHP memory_limit
4. **Timeout errors**: Increase max_execution_time
5. **Upload errors**: Check upload_max_filesize and post_max_size

### Debug Commands:
```bash
# Check PHP errors
tail -f /var/log/php/error.log

# Check Apache errors
tail -f /var/log/apache2/error.log

# Test LibreOffice
libreoffice --headless --version

# Check processes
ps aux | grep soffice
```

## 📋 Final Checklist

- [ ] Web server installed and configured
- [ ] PHP 8.0+ with required extensions
- [ ] Database created and configured
- [ ] LibreOffice installed and tested
- [ ] File permissions set correctly
- [ ] SSL certificate installed
- [ ] Firewall configured
- [ ] Monitoring setup
- [ ] Backup strategy implemented
- [ ] Performance optimization applied

## 🔄 Maintenance

### Daily Tasks:
- Monitor disk space
- Check error logs
- Verify service status

### Weekly Tasks:
- Clean temporary files
- Review security logs
- Update system packages

### Monthly Tasks:
- Full backup
- Security audit
- Performance review
