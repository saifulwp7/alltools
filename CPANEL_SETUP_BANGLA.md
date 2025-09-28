# 🚀 PDF Tools - cPanel এ Setup করার সম্পূর্ণ গাইড (বাংলা)

## ধাপ ১: ফাইল প্রস্তুত করা

### ১.১ প্রয়োজনীয় ফাইল চেক করুন
```
✅ সব HTML ফাইল (index.php, merge.html, split.html, compress.html ইত্যাদি)
✅ PHP ফাইল (install.php, test_libreoffice.php, fix_requirements.php)
✅ config ফোল্ডার
✅ uploads, temp, output, logs ফোল্ডার
✅ .htaccess ফাইল
```

### ১.২ ZIP ফাইল তৈরি করুন
- সব ফাইল সিলেক্ট করুন
- Right click → Send to → Compressed folder
- নাম দিন: `pdf-tools.zip`

## ধাপ ২: cPanel এ লগইন

### ২.১ cPanel অ্যাক্সেস
```
🌐 আপনার ডোমেইন/cpanel এ যান
   উদাহরণ: yourdomain.com/cpanel
   
👤 Username ও Password দিয়ে লগইন করুন
```

### ২.২ File Manager খুলুন
```
📁 cPanel Dashboard → Files → File Manager
📂 public_html ফোল্ডারে যান
```

## ধাপ ৩: ফাইল আপলোড

### ৩.১ ZIP ফাইল আপলোড
```
📤 File Manager এ Upload বাটনে ক্লিক করুন
📁 pdf-tools.zip ফাইল সিলেক্ট করুন
⏳ আপলোড সম্পূর্ণ হওয়ার জন্য অপেক্ষা করুন
```

### ৩.২ ফাইল Extract করুন
```
📦 pdf-tools.zip এ right click করুন
🗜️ Extract বাটনে ক্লিক করুন
📂 Extract Path: /public_html/ (অথবা /public_html/pdftools/)
✅ Extract করুন
```

### ৩.৩ ZIP ফাইল ডিলিট করুন
```
🗑️ pdf-tools.zip ফাইল সিলেক্ট করে Delete করুন
```

## ধাপ ৪: ফোল্ডার পারমিশন সেট করা

### ৪.১ প্রয়োজনীয় ফোল্ডার তৈরি
```
📁 File Manager এ নিচের ফোল্ডার তৈরি করুন (যদি না থাকে):
   - uploads
   - temp  
   - output
   - logs
   - config
```

### ৪.২ পারমিশন সেট করুন
```
📂 uploads ফোল্ডারে right click → Permissions
🔢 755 অথবা 777 সেট করুন
✅ Apply

📂 temp ফোল্ডারে right click → Permissions  
🔢 755 অথবা 777 সেট করুন
✅ Apply

📂 output ফোল্ডারে right click → Permissions
🔢 755 অথবা 777 সেট করুন
✅ Apply

📂 logs ফোল্ডারে right click → Permissions
🔢 755 অথবা 777 সেট করুন
✅ Apply
```

## ধাপ ৫: ডাটাবেস তৈরি

### ৫.১ MySQL Database তৈরি
```
🗄️ cPanel → Databases → MySQL Databases
📝 Database Name: pdf_tools (অথবা আপনার পছন্দের নাম)
➕ Create Database বাটনে ক্লিক
```

### ৫.২ Database User তৈরি
```
👤 MySQL Users সেকশনে যান
📝 Username: pdf_user
🔐 Password: একটি শক্তিশালী পাসওয়ার্ড দিন
➕ Create User বাটনে ক্লিক
```

### ৫.৩ User কে Database এ Add করুন
```
🔗 Add User To Database সেকশনে যান
👤 User: pdf_user সিলেক্ট করুন
🗄️ Database: pdf_tools সিলেক্ট করুন
➕ Add বাটনে ক্লিক
✅ ALL PRIVILEGES সিলেক্ট করুন
💾 Make Changes বাটনে ক্লিক
```

## ধাপ ৬: PHP Settings চেক করা

### ৬.১ PHP Version চেক
```
⚙️ cPanel → Software → Select PHP Version
📋 PHP 7.4+ অথবা 8.0+ সিলেক্ট করুন
```

### ৬.২ PHP Extensions Enable করুন
```
🔧 Extensions ট্যাবে যান
✅ নিচের extensions enable করুন:
   - fileinfo
   - openssl  
   - zip
   - json
   - mbstring
   - gd
   - curl
   - mysqli
```

### ৬.৩ PHP Settings Update করুন
```
⚙️ Options ট্যাবে যান
📝 নিচের settings update করুন:

upload_max_filesize = 100M
post_max_size = 100M  
memory_limit = 512M
max_execution_time = 300
max_input_time = 300
```

## ধাপ ৭: Installation চালানো

### ৭.১ Installer অ্যাক্সেস করুন
```
🌐 ব্রাউজারে যান: yourdomain.com/install.php
   (অথবা yourdomain.com/pdftools/install.php)
```

### ৭.২ System Check (ধাপ ১)
```
🔍 System Requirements Check পেজ দেখুন
✅ সব green checkmark আছে কিনা দেখুন
⚠️ যদি কোন error থাকে, তাহলে:
   - PHP version/extensions চেক করুন
   - File permissions চেক করুন
   - Hosting provider এর সাথে যোগাযোগ করুন

➡️ Continue to Configuration বাটনে ক্লিক
```

### ৭.৩ Configuration (ধাপ ২)
```
📝 নিচের তথ্য পূরণ করুন:

Application Name: PDF Tools
Application URL: https://yourdomain.com (অথবা https://yourdomain.com/pdftools)
Max File Size: 50 (MB)
Rate Limit: 100

Database Settings:
- Host: localhost
- Database: pdf_tools (আপনার তৈরি করা database name)
- Username: pdf_user (আপনার তৈরি করা username)  
- Password: আপনার database password

External Tools:
- LibreOffice Path: /usr/bin/libreoffice (অথবা libreoffice)
- Ghostscript Path: /usr/bin/gs (অথবা gs)
- ImageMagick Path: /usr/bin/convert (অথবা convert)

💾 Install Application বাটনে ক্লিক
```

### ৭.৪ Installation Complete (ধাপ ৩)
```
🎉 Installation Complete! মেসেজ দেখুন
✅ সব সেটিংস সফল হয়েছে কিনা চেক করুন
🏠 Go to Application বাটনে ক্লিক করুন
```

## ধাপ ৮: Security Setup

### ৮.১ install.php ফাইল ডিলিট করুন
```
🗑️ File Manager এ install.php ফাইল সিলেক্ট করে Delete করুন
⚠️ Security এর জন্য এটি অত্যন্ত গুরুত্বপূর্ণ!
```

### ৮.২ .htaccess ফাইল চেক করুন
```
📝 File Manager এ .htaccess ফাইল আছে কিনা দেখুন
🔒 যদি না থাকে, তাহলে তৈরি করুন:

RewriteEngine On

# Hide sensitive files
<Files "*.log">
    Require all denied
</Files>

<Files "config.php">
    Require all denied
</Files>

# Force HTTPS (যদি SSL থাকে)
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

## ধাপ ৯: Testing

### ৯.১ Basic Test
```
🌐 আপনার website এ যান: yourdomain.com
👀 Homepage ঠিকমতো লোড হচ্ছে কিনা দেখুন
🔗 সব menu links কাজ করছে কিনা চেক করুন
```

### ৯.২ File Upload Test
```
📄 একটি PDF ফাইল আপলোড করার চেষ্টা করুন
🔄 Merge, Split, Compress ফিচার টেস্ট করুন
⬇️ Download কাজ করছে কিনা দেখুন
```

### ৯.৩ Error Check
```
🐛 যদি কোন error আসে:
   - cPanel → Error Logs চেক করুন
   - File permissions আবার চেক করুন
   - Database connection test করুন
```

## ধাপ ১০: Optimization (ঐচ্ছিক)

### ১০.১ Cron Jobs Setup
```
⏰ cPanel → Advanced → Cron Jobs
📅 নিচের cron jobs add করুন:

# Daily cleanup at 2 AM
0 2 * * * find /home/username/public_html/temp -type f -mtime +1 -delete

# Weekly cleanup at 3 AM Sunday  
0 3 * * 0 find /home/username/public_html/uploads -type f -mtime +7 -delete
```

### ১০.২ SSL Certificate
```
🔒 cPanel → Security → SSL/TLS
📜 Let's Encrypt অথবা paid SSL install করুন
✅ Force HTTPS Redirect enable করুন
```

## 🚨 Common Problems & Solutions

### সমস্যা ১: File Upload কাজ করছে না
```
🔧 সমাধান:
- uploads ফোল্ডার permission 777 করুন
- PHP upload_max_filesize বাড়ান
- .htaccess এ file size limit চেক করুন
```

### সমস্যা ২: Database Connection Error
```
🔧 সমাধান:
- Database name, username, password আবার চেক করুন
- cPanel এ database user properly add করা আছে কিনা দেখুন
- config.php ফাইলে সঠিক তথ্য আছে কিনা চেক করুন
```

### সমস্যা ৩: LibreOffice/Ghostscript কাজ করছে না
```
🔧 সমাধান:
- Hosting provider এর সাথে যোগাযোগ করুন
- Shared hosting এ এই tools available নাও থাকতে পারে
- VPS/Dedicated server এ upgrade করার প্রয়োজন হতে পারে
```

### সমস্যা ৪: 500 Internal Server Error
```
🔧 সমাধান:
- Error logs চেক করুন
- .htaccess ফাইল temporarily rename করুন
- File permissions চেক করুন
- PHP version compatibility চেক করুন
```

## 📞 Support

### যদি আরও সাহায্যের প্রয়োজন হয়:
```
📧 Hosting Provider Support এর সাথে যোগাযোগ করুন
📋 Error logs এর screenshot পাঠান
🔍 Google এ specific error message search করুন
💬 Developer community তে প্রশ্ন করুন
```

## ✅ Final Checklist

- [ ] ফাইল সফলভাবে আপলোড হয়েছে
- [ ] ফোল্ডার permissions সেট করা হয়েছে  
- [ ] Database তৈরি ও configure করা হয়েছে
- [ ] PHP settings update করা হয়েছে
- [ ] Installation wizard সম্পূর্ণ করা হয়েছে
- [ ] install.php ফাইল ডিলিট করা হয়েছে
- [ ] Security settings apply করা হয়েছে
- [ ] File upload/download test করা হয়েছে
- [ ] SSL certificate install করা হয়েছে (যদি থাকে)
- [ ] Error logs চেক করা হয়েছে

🎉 **অভিনন্দন! আপনার PDF Tools web application এখন live এবং ready to use!**

📱 এখন আপনি আপনার users দের সাথে link share করতে পারেন এবং তারা PDF file processing করতে পারবে।
