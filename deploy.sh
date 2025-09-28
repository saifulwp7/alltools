#!/bin/bash
# PDF Tools Web App - Live Server Deployment Script
# Run this script on your Ubuntu/Debian server

set -e

echo "🚀 PDF Tools Web App - Server Deployment Script"
echo "================================================"

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Function to print colored output
print_status() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

print_warning() {
    echo -e "${YELLOW}[WARNING]${NC} $1"
}

print_error() {
    echo -e "${RED}[ERROR]${NC} $1"
}

print_header() {
    echo -e "${BLUE}[STEP]${NC} $1"
}

# Check if running as root
if [[ $EUID -eq 0 ]]; then
   print_error "This script should not be run as root for security reasons"
   exit 1
fi

# Get domain name
read -p "Enter your domain name (e.g., pdftools.yourdomain.com): " DOMAIN_NAME
read -p "Enter your email for SSL certificate: " EMAIL

# Update system
print_header "Updating system packages..."
sudo apt update && sudo apt upgrade -y

# Install web server and PHP
print_header "Installing Apache, PHP and extensions..."
sudo apt install -y apache2 php8.1 php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring \
    php8.1-curl php8.1-zip php8.1-gd php8.1-imagick php8.1-intl php8.1-bcmath \
    libapache2-mod-php8.1

# Enable Apache modules
print_status "Enabling Apache modules..."
sudo a2enmod rewrite
sudo a2enmod ssl
sudo a2enmod headers
sudo systemctl restart apache2

# Install database
print_header "Installing MySQL..."
sudo apt install -y mysql-server
print_warning "Please run 'sudo mysql_secure_installation' after this script completes"

# Install LibreOffice (headless)
print_header "Installing LibreOffice..."
sudo apt install -y libreoffice --no-install-recommends

# Install Ghostscript
print_header "Installing Ghostscript..."
sudo apt install -y ghostscript

# Install ImageMagick
print_header "Installing ImageMagick..."
sudo apt install -y imagemagick

# Install additional PDF tools
print_header "Installing PDF utilities..."
sudo apt install -y poppler-utils qpdf pdftk-java

# Install image optimization tools
print_header "Installing image optimization tools..."
sudo apt install -y jpegoptim optipng webp

# Install compression tools
print_header "Installing compression tools..."
sudo apt install -y zip unzip p7zip-full

# Create web directory
print_header "Setting up web directory..."
sudo mkdir -p /var/www/html/$DOMAIN_NAME
sudo chown -R $USER:www-data /var/www/html/$DOMAIN_NAME

# Set up directory structure
print_status "Creating application directories..."
mkdir -p /var/www/html/$DOMAIN_NAME/{uploads,temp,output,logs,config}
chmod 755 /var/www/html/$DOMAIN_NAME
chmod 777 /var/www/html/$DOMAIN_NAME/{uploads,temp,output,logs}

# Create Apache virtual host
print_header "Creating Apache virtual host..."
sudo tee /etc/apache2/sites-available/$DOMAIN_NAME.conf > /dev/null <<EOF
<VirtualHost *:80>
    ServerName $DOMAIN_NAME
    DocumentRoot /var/www/html/$DOMAIN_NAME
    
    <Directory /var/www/html/$DOMAIN_NAME>
        AllowOverride All
        Require all granted
        Options -Indexes
    </Directory>
    
    # Security headers
    Header always set X-Content-Type-Options nosniff
    Header always set X-Frame-Options DENY
    Header always set X-XSS-Protection "1; mode=block"
    Header always set Referrer-Policy "strict-origin-when-cross-origin"
    
    # Hide PHP version
    Header unset X-Powered-By
    
    # File upload limits
    php_value upload_max_filesize 100M
    php_value post_max_size 100M
    php_value memory_limit 512M
    php_value max_execution_time 300
    
    ErrorLog \${APACHE_LOG_DIR}/${DOMAIN_NAME}_error.log
    CustomLog \${APACHE_LOG_DIR}/${DOMAIN_NAME}_access.log combined
</VirtualHost>
EOF

# Enable site
sudo a2ensite $DOMAIN_NAME.conf
sudo a2dissite 000-default.conf
sudo systemctl reload apache2

# Install Certbot for SSL
print_header "Installing SSL certificate..."
sudo apt install -y certbot python3-certbot-apache

# Get SSL certificate
if [[ ! -z "$EMAIL" ]]; then
    sudo certbot --apache -d $DOMAIN_NAME --email $EMAIL --agree-tos --non-interactive
    print_status "SSL certificate installed successfully"
else
    print_warning "Skipping SSL certificate installation (no email provided)"
fi

# Configure firewall
print_header "Configuring firewall..."
sudo ufw --force enable
sudo ufw allow 22
sudo ufw allow 80
sudo ufw allow 443

# Create database and user
print_header "Setting up database..."
DB_PASSWORD=$(openssl rand -base64 32)
sudo mysql -e "CREATE DATABASE IF NOT EXISTS pdf_tools;"
sudo mysql -e "CREATE USER IF NOT EXISTS 'pdf_user'@'localhost' IDENTIFIED BY '$DB_PASSWORD';"
sudo mysql -e "GRANT ALL PRIVILEGES ON pdf_tools.* TO 'pdf_user'@'localhost';"
sudo mysql -e "FLUSH PRIVILEGES;"

# Save database credentials
echo "Database credentials saved to /var/www/html/$DOMAIN_NAME/config/db_credentials.txt"
sudo tee /var/www/html/$DOMAIN_NAME/config/db_credentials.txt > /dev/null <<EOF
Database: pdf_tools
Username: pdf_user
Password: $DB_PASSWORD
Host: localhost
EOF
sudo chown $USER:www-data /var/www/html/$DOMAIN_NAME/config/db_credentials.txt
sudo chmod 600 /var/www/html/$DOMAIN_NAME/config/db_credentials.txt

# Create PHP configuration file
print_header "Creating PHP configuration..."
sudo tee /var/www/html/$DOMAIN_NAME/config/server_config.php > /dev/null <<EOF
<?php
// Server configuration - Auto-generated
define('DB_HOST', 'localhost');
define('DB_NAME', 'pdf_tools');
define('DB_USER', 'pdf_user');
define('DB_PASS', '$DB_PASSWORD');

// Tool paths
define('LIBREOFFICE_PATH', '/usr/bin/libreoffice');
define('GHOSTSCRIPT_PATH', '/usr/bin/gs');
define('IMAGEMAGICK_PATH', '/usr/bin/convert');

// Server paths
define('UPLOAD_PATH', '/var/www/html/$DOMAIN_NAME/uploads/');
define('TEMP_PATH', '/var/www/html/$DOMAIN_NAME/temp/');
define('OUTPUT_PATH', '/var/www/html/$DOMAIN_NAME/output/');
define('LOG_PATH', '/var/www/html/$DOMAIN_NAME/logs/');

// Server settings
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100MB
define('SERVER_URL', 'https://$DOMAIN_NAME');
?>
EOF

# Create .htaccess for security
print_header "Creating security configurations..."
sudo tee /var/www/html/$DOMAIN_NAME/.htaccess > /dev/null <<EOF
# PDF Tools Security Configuration
RewriteEngine On

# Hide sensitive files
<Files "*.log">
    Require all denied
</Files>

<Files "config.php">
    Require all denied
</Files>

<Files "server_config.php">
    Require all denied
</Files>

# Prevent access to sensitive directories
RedirectMatch 403 ^/config/
RedirectMatch 403 ^/logs/

# Force HTTPS
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Security headers
Header always set X-Content-Type-Options nosniff
Header always set X-Frame-Options DENY
Header always set X-XSS-Protection "1; mode=block"
EOF

# Create cleanup cron job
print_header "Setting up automated cleanup..."
(crontab -l 2>/dev/null; echo "0 2 * * * find /var/www/html/$DOMAIN_NAME/temp -type f -mtime +1 -delete") | crontab -
(crontab -l 2>/dev/null; echo "0 3 * * * find /var/www/html/$DOMAIN_NAME/uploads -type f -mtime +7 -delete") | crontab -
(crontab -l 2>/dev/null; echo "0 4 * * * find /var/www/html/$DOMAIN_NAME/output -type f -mtime +3 -delete") | crontab -

# Create systemd service for background processing
print_header "Creating background service..."
sudo tee /etc/systemd/system/pdf-processor.service > /dev/null <<EOF
[Unit]
Description=PDF Tools Background Processor
After=network.target

[Service]
Type=simple
User=www-data
Group=www-data
WorkingDirectory=/var/www/html/$DOMAIN_NAME
ExecStart=/usr/bin/php /var/www/html/$DOMAIN_NAME/process_queue.php
Restart=always
RestartSec=10
StandardOutput=journal
StandardError=journal

[Install]
WantedBy=multi-user.target
EOF

# Create log rotation
print_header "Setting up log rotation..."
sudo tee /etc/logrotate.d/pdftools > /dev/null <<EOF
/var/www/html/$DOMAIN_NAME/logs/*.log {
    daily
    missingok
    rotate 30
    compress
    delaycompress
    notifempty
    copytruncate
    su www-data www-data
}
EOF

# Set proper permissions
print_header "Setting file permissions..."
sudo chown -R $USER:www-data /var/www/html/$DOMAIN_NAME
sudo find /var/www/html/$DOMAIN_NAME -type d -exec chmod 755 {} \;
sudo find /var/www/html/$DOMAIN_NAME -type f -exec chmod 644 {} \;
sudo chmod -R 777 /var/www/html/$DOMAIN_NAME/{uploads,temp,output,logs}

# Create monitoring script
print_header "Creating monitoring script..."
tee /var/www/html/$DOMAIN_NAME/monitor.sh > /dev/null <<EOF
#!/bin/bash
# PDF Tools Monitoring Script

echo "=== PDF Tools Server Status ==="
echo "Date: \$(date)"
echo

echo "=== Disk Usage ==="
df -h /var/www/html/$DOMAIN_NAME

echo
echo "=== Memory Usage ==="
free -h

echo
echo "=== CPU Load ==="
uptime

echo
echo "=== Active Processes ==="
ps aux | grep -E "(apache2|php|libreoffice|gs)" | grep -v grep

echo
echo "=== Recent Errors ==="
tail -n 10 /var/www/html/$DOMAIN_NAME/logs/error.log 2>/dev/null || echo "No error log found"

echo
echo "=== Service Status ==="
systemctl status apache2 --no-pager -l
systemctl status pdf-processor --no-pager -l 2>/dev/null || echo "PDF processor service not started yet"
EOF

chmod +x /var/www/html/$DOMAIN_NAME/monitor.sh

# Final status
print_header "Deployment Summary"
echo "===================="
print_status "✅ Web server installed and configured"
print_status "✅ PHP 8.1 with all required extensions"
print_status "✅ Database created: pdf_tools"
print_status "✅ LibreOffice installed for document conversion"
print_status "✅ Ghostscript installed for PDF processing"
print_status "✅ ImageMagick installed for image processing"
print_status "✅ SSL certificate installed (if email provided)"
print_status "✅ Firewall configured"
print_status "✅ Automated cleanup scheduled"
print_status "✅ Log rotation configured"
print_status "✅ Security headers configured"

echo
print_header "Next Steps:"
echo "1. Upload your PDF Tools application files to: /var/www/html/$DOMAIN_NAME"
echo "2. Run the web installer at: https://$DOMAIN_NAME/install.php"
echo "3. Database credentials are saved in: /var/www/html/$DOMAIN_NAME/config/db_credentials.txt"
echo "4. Monitor your server with: /var/www/html/$DOMAIN_NAME/monitor.sh"
echo "5. Run 'sudo mysql_secure_installation' to secure MySQL"

echo
print_warning "Important Security Notes:"
echo "- Change default passwords immediately"
echo "- Review and update firewall rules as needed"
echo "- Regularly update system packages"
echo "- Monitor logs for suspicious activity"
echo "- Delete install.php after setup"

echo
print_status "🎉 Server deployment completed successfully!"
print_status "Your PDF Tools web app is ready at: https://$DOMAIN_NAME"
