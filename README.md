# PDF Tools Web App

A comprehensive PDF processing web application built with PHP backend and modern frontend. This application provides 20+ tools for PDF manipulation, conversion, and optimization.

## Features

### PDF Tools
- **Organize PDF**: Merge, Split, Rotate, Organize, Page Numbers, Compare
- **Optimize PDF**: Compress, Summarize, Repair, OCR
- **Convert PDF**: PDF ↔ Word/Excel/PowerPoint/JPG, HTML to PDF, Scan to PDF
- **Edit PDF**: Edit content, Crop pages
- **Security**: Sign, Watermark, Unlock, Protect, Redact
- **Image Tools**: Compress, Convert, Remove Background, Split

### Key Features
- 🚀 **Fast Processing**: Optimized PDF processing engine
- 🔒 **Secure**: Files are automatically deleted after 1 hour
- 📱 **Responsive**: Works on all devices and screen sizes
- 🎨 **Modern UI**: Clean, intuitive interface with drag & drop
- 🌐 **Multi-language**: Support for English and Bengali
- 📊 **Analytics**: Admin dashboard for tracking usage
- 🛡️ **Rate Limited**: API protection against abuse

## Requirements

### System Requirements
- **Web Server**: Apache/Nginx with PHP 7.4+
- **PHP Extensions**: 
  - `fileinfo`
  - `openssl`
  - `zip`
  - `gd` or `imagick`
- **External Tools**:
  - **Ghostscript** (for PDF operations)
  - **ImageMagick** (for image processing)
  - **LibreOffice** (for document conversion)
  - **PDFtk** (optional, for advanced PDF manipulation)

### Installation Requirements
```bash
# Ubuntu/Debian
sudo apt-get update
sudo apt-get install ghostscript imagemagick libreoffice pdftk

# CentOS/RHEL
sudo yum install ghostscript ImageMagick libreoffice pdftk

# Windows (using Chocolatey)
choco install ghostscript imagemagick libreoffice
```

## Installation

### 1. Clone/Download the Project
```bash
# If using Git
git clone <repository-url> /path/to/xampp/htdocs/converttools

# Or download and extract to your web server directory
```

### 2. Set Up Directory Permissions
```bash
# Linux/Mac
chmod 755 /path/to/converttools
chmod 777 /path/to/converttools/uploads
chmod 777 /path/to/converttools/temp
chmod 777 /path/to/converttools/output
chmod 777 /path/to/converttools/logs

# Create directories if they don't exist
mkdir -p uploads temp output logs
```

### 3. Configure the Application
Edit `config/config.php` and update the following:

```php
// Database configuration (if using database features)
define('DB_HOST', 'localhost');
define('DB_NAME', 'pdf_tools');
define('DB_USER', 'your_username');
define('DB_PASS', 'your_password');

// Application URL
define('APP_URL', 'http://localhost/converttools');

// External tools paths (adjust based on your system)
define('GHOSTSCRIPT_PATH', 'gs'); // or full path like '/usr/bin/gs'
define('IMAGEMAGICK_PATH', 'convert'); // or '/usr/bin/convert'
define('LIBREOFFICE_PATH', 'libreoffice'); // or '/usr/bin/libreoffice'
```

### 4. Test External Tools
Run these commands to verify tools are installed:

```bash
# Test Ghostscript
gs --version

# Test ImageMagick
convert --version

# Test LibreOffice
libreoffice --version
```

### 5. Set Up Web Server

#### Apache (.htaccess)
The project includes `.htaccess` files for Apache. Ensure `mod_rewrite` is enabled:

```bash
# Enable mod_rewrite (Ubuntu/Debian)
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Nginx
Add this to your Nginx configuration:

```nginx
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/converttools;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location /api/ {
        try_files $uri $uri/ /api/index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Security headers
    location ~* \.(log|txt)$ {
        deny all;
    }
}
```

## Usage

### Basic Usage
1. Open your web browser and navigate to `http://localhost/converttools`
2. Choose a tool from the homepage
3. Upload your file(s)
4. Configure options if available
5. Process and download the result

### API Usage
The application provides a REST API for programmatic access:

```bash
# Merge PDFs
curl -X POST http://localhost/converttools/api/merge \
  -F "files[]=@file1.pdf" \
  -F "files[]=@file2.pdf"

# Compress PDF
curl -X POST http://localhost/converttools/api/compress \
  -F "file=@document.pdf" \
  -F "quality=ebook"

# Convert Word to PDF
curl -X POST http://localhost/converttools/api/convert/word-to-pdf \
  -F "file=@document.docx"
```

### API Endpoints
- `POST /api/merge` - Merge multiple PDFs
- `POST /api/split` - Split PDF into pages
- `POST /api/compress` - Compress PDF file
- `POST /api/convert/{type}` - Convert between formats
- `POST /api/edit` - Edit PDF content
- `POST /api/security/{operation}` - Security operations
- `POST /api/image/{operation}` - Image processing
- `GET /api/download/{token}` - Download processed file

## File Structure

```
converttools/
├── api/                    # API endpoints
│   ├── endpoints/         # Individual API endpoints
│   └── index.php         # API router
├── assets/               # Static assets
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── images/          # Images
├── config/              # Configuration files
│   └── config.php       # Main configuration
├── includes/            # PHP includes
│   ├── functions.php    # Common functions
│   └── security.php     # Security functions
├── logs/               # Log files (auto-created)
├── output/             # Processed files (auto-created)
├── temp/               # Temporary files (auto-created)
├── tools/              # Individual tool pages
├── uploads/            # Uploaded files (auto-created)
├── index.php           # Homepage
└── README.md           # This file
```

## Security Features

- **File Validation**: MIME type and content validation
- **Rate Limiting**: API requests limited per IP
- **CSRF Protection**: Cross-site request forgery protection
- **File Scanning**: Basic malware detection
- **Auto Cleanup**: Files deleted after 1 hour
- **Input Sanitization**: All inputs are sanitized
- **Secure Headers**: Security headers in responses

## Troubleshooting

### Common Issues

#### 1. "Command not found" errors
- Ensure external tools are installed and in PATH
- Update tool paths in `config/config.php`

#### 2. Permission denied errors
```bash
# Fix permissions
chmod 777 uploads temp output logs
chown -R www-data:www-data /path/to/converttools
```

#### 3. File upload issues
- Check `php.ini` settings:
```ini
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300
memory_limit = 256M
```

#### 4. LibreOffice conversion fails
```bash
# Install additional fonts for better compatibility
sudo apt-get install fonts-liberation fonts-dejavu
```

### Debug Mode
Enable debug mode in `config/config.php`:
```php
define('ENVIRONMENT', 'development');
```

## Performance Optimization

### 1. Enable PHP OPcache
```ini
; php.ini
opcache.enable=1
opcache.memory_consumption=128
opcache.max_accelerated_files=4000
```

### 2. Use Redis for Session Storage
```php
// config/config.php
ini_set('session.save_handler', 'redis');
ini_set('session.save_path', 'tcp://127.0.0.1:6379');
```

### 3. Enable Gzip Compression
```apache
# .htaccess
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/plain
    AddOutputFilterByType DEFLATE text/html
    AddOutputFilterByType DEFLATE text/xml
    AddOutputFilterByType DEFLATE text/css
    AddOutputFilterByType DEFLATE application/xml
    AddOutputFilterByType DEFLATE application/xhtml+xml
    AddOutputFilterByType DEFLATE application/rss+xml
    AddOutputFilterByType DEFLATE application/javascript
    AddOutputFilterByType DEFLATE application/x-javascript
</IfModule>
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License. See LICENSE file for details.

## Support

For support and questions:
- Check the troubleshooting section
- Review the logs in the `logs/` directory
- Create an issue in the repository

## Changelog

### Version 1.0.0
- Initial release
- 20+ PDF and image processing tools
- Modern responsive UI
- RESTful API
- Security features
- Multi-language support
- Admin dashboard
