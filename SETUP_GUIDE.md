# PDF Tools Setup Guide - Fixing System Requirements

## 🚨 Critical Issues Resolution

### 1. Enable PHP ZIP Extension (REQUIRED)

**For XAMPP on Windows:**
1. Open `C:\xampp\php\php.ini` in a text editor
2. Find the line `;extension=zip` (around line 900-950)
3. Remove the semicolon to uncomment it: `extension=zip`
4. Save the file and restart Apache in XAMPP Control Panel

**For other systems:**
```bash
# Ubuntu/Debian
sudo apt-get install php-zip

# CentOS/RHEL
sudo yum install php-zip

# Or using package manager
sudo apt-get install php7.4-zip  # Replace 7.4 with your PHP version
```

### 2. Enable Recommended PHP Extensions

**Enable GD Extension (for image processing):**
In `php.ini`, find and uncomment:
```ini
;extension=gd
```
Change to:
```ini
extension=gd
```

**Enable ImageMagick Extension (optional but recommended):**
For XAMPP, you may need to download the ImageMagick PHP extension separately.

Alternative: The app can work with GD extension alone for basic image operations.

## 🛠️ External Tools Installation

### 3. Install Ghostscript (REQUIRED for PDF operations)

**Windows (using Chocolatey - recommended):**
```cmd
# Install Chocolatey first if not installed
# Then run:
choco install ghostscript

# Or download manually from:
# https://www.ghostscript.com/download/gsdnld.html
```

**Windows Manual Installation:**
1. Download Ghostscript from: https://www.ghostscript.com/download/gsdnld.html
2. Install to default location (usually `C:\Program Files\gs\gs9.xx\bin\`)
3. Add to Windows PATH:
   - Open System Properties → Advanced → Environment Variables
   - Edit PATH variable
   - Add: `C:\Program Files\gs\gs9.xx\bin\` (replace xx with version)
   - Restart command prompt/Apache

**Test Ghostscript:**
```cmd
gs --version
```

### 4. Install LibreOffice (REQUIRED for document conversion)

**Windows:**
1. Download from: https://www.libreoffice.org/download/download/
2. Install with default settings
3. Add to PATH (usually `C:\Program Files\LibreOffice\program\`)

**Alternative for Windows:**
```cmd
# Using Chocolatey
choco install libreoffice

# Using Winget
winget install TheDocumentFoundation.LibreOffice
```

**Test LibreOffice:**
```cmd
libreoffice --version
```

### 5. Install ImageMagick (OPTIONAL but recommended)

**Windows:**
```cmd
# Using Chocolatey
choco install imagemagick

# Or download from: https://imagemagick.org/script/download.php#windows
```

**Test ImageMagick:**
```cmd
convert --version
```

## 🔄 Quick Setup Commands for Windows

**If you have Chocolatey installed:**
```cmd
# Install all required tools at once
choco install ghostscript libreoffice imagemagick

# Restart your command prompt and Apache after installation
```

**If you don't have Chocolatey:**
```cmd
# Install Chocolatey first (run as Administrator)
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://community.chocolatey.org/install.ps1'))

# Then install the tools
choco install ghostscript libreoffice imagemagick
```

## 📝 After Installation Steps

1. **Restart Apache** in XAMPP Control Panel
2. **Verify PHP extensions** by creating a test file:
   ```php
   <?php
   echo "ZIP: " . (extension_loaded('zip') ? 'OK' : 'NOT LOADED') . "\n";
   echo "GD: " . (extension_loaded('gd') ? 'OK' : 'NOT LOADED') . "\n";
   echo "ImageMagick: " . (extension_loaded('imagick') ? 'OK' : 'NOT LOADED') . "\n";
   ?>
   ```

3. **Test external tools** in command prompt:
   ```cmd
   gs --version
   libreoffice --version
   convert --version
   ```

4. **Re-run the installer**: Visit `http://localhost/converttools/install.php`

## 🎯 Minimum Requirements for Basic Functionality

If you can't install all tools immediately, here's the minimum needed:

**REQUIRED (app won't work without these):**
- PHP ZIP extension
- Ghostscript

**RECOMMENDED (some features may be limited):**
- LibreOffice (for Word/Excel/PowerPoint conversion)
- GD or ImageMagick (for image processing)

## 🔧 Alternative Configuration

If you can't install external tools system-wide, you can specify full paths in the configuration:

```php
// In config/config.php, use full paths:
define('GHOSTSCRIPT_PATH', 'C:\\Program Files\\gs\\gs9.56.1\\bin\\gswin64c.exe');
define('LIBREOFFICE_PATH', 'C:\\Program Files\\LibreOffice\\program\\soffice.exe');
define('IMAGEMAGICK_PATH', 'C:\\Program Files\\ImageMagick-7.1.0-Q16\\convert.exe');
```

## 🆘 Troubleshooting

**If Ghostscript still not found:**
1. Check if it's in PATH: `echo %PATH%`
2. Try full path: `"C:\Program Files\gs\gs9.xx.x\bin\gswin64c.exe" --version`
3. Update config with full path

**If LibreOffice not working:**
1. Try: `"C:\Program Files\LibreOffice\program\soffice.exe" --version`
2. Make sure no LibreOffice processes are running
3. Use full path in configuration

**If PHP extensions not loading:**
1. Check PHP version: `php --version`
2. Verify php.ini location: `php --ini`
3. Restart Apache after php.ini changes
4. Check Apache error logs

## ✅ Verification Checklist

After following this guide:
- [ ] PHP ZIP extension loaded
- [ ] Ghostscript accessible via command line
- [ ] LibreOffice accessible via command line
- [ ] Apache restarted
- [ ] Installation script shows green checkmarks
- [ ] Test file upload and conversion works

---

**Need help?** Check the Apache error logs in XAMPP for specific error messages.
