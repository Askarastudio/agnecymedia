# Deployment Guide - INSIA Media ERP

## Production Deployment Checklist

### Pre-Deployment

- [ ] Code review dan testing lengkap
- [ ] Backup database production (jika ada)
- [ ] Prepare rollback plan
- [ ] Inform stakeholders about deployment window
- [ ] Check server requirements

### Server Requirements

**Minimum:**
- Ubuntu 22.04 LTS atau CentOS 8+
- PHP 8.2+ dengan extensions:
  - BCMath, Ctype, Fileinfo, JSON, Mbstring, OpenSSL
  - PDO, PDO_MySQL, Tokenizer, XML, GD, Zip
- MySQL 8.0+ atau MariaDB 10.6+
- Nginx 1.20+ atau Apache 2.4+
- Composer 2.x
- Node.js 18+ & NPM
- Minimum 2GB RAM (recommended 4GB+)
- Minimum 20GB storage

**Recommended:**
- 4 CPU cores
- 8GB RAM
- SSD storage
- SSL certificate (Let's Encrypt)

---

## Step-by-Step Deployment

### 1. Server Setup (Ubuntu 22.04)

#### Install PHP 8.2
```bash
sudo apt update
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.2-fpm php8.2-cli php8.2-common php8.2-mysql \
  php8.2-mbstring php8.2-xml php8.2-bcmath php8.2-curl \
  php8.2-gd php8.2-zip php8.2-intl
```

#### Install MySQL 8
```bash
sudo apt install mysql-server
sudo mysql_secure_installation
```

Create database:
```sql
mysql -u root -p
CREATE DATABASE insiamedia_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'insia_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON insiamedia_erp.* TO 'insia_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Install Nginx
```bash
sudo apt install nginx
sudo systemctl enable nginx
sudo systemctl start nginx
```

#### Install Composer
```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
sudo chmod +x /usr/local/bin/composer
```

#### Install Node.js & NPM
```bash
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs
```

---

### 2. Deploy Application

#### Clone Repository
```bash
cd /var/www
sudo git clone <repository-url> insiamedia-erp
cd insiamedia-erp
sudo chown -R www-data:www-data /var/www/insiamedia-erp
```

#### Install Dependencies
```bash
composer install --optimize-autoloader --no-dev
npm ci
npm run build
```

#### Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME="INSIA Media ERP"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://erp.insiamedia.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=insiamedia_erp
DB_USERNAME=insia_user
DB_PASSWORD=STRONG_PASSWORD_HERE

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=noreply@insiamedia.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@insiamedia.com
MAIL_FROM_NAME="${APP_NAME}"

SESSION_DRIVER=database
CACHE_DRIVER=file
QUEUE_CONNECTION=database
```

#### Run Migrations
```bash
php artisan migrate --force
php artisan db:seed --force
```

#### Set Permissions
```bash
sudo chown -R www-data:www-data /var/www/insiamedia-erp
sudo chmod -R 755 /var/www/insiamedia-erp
sudo chmod -R 775 /var/www/insiamedia-erp/storage
sudo chmod -R 775 /var/www/insiamedia-erp/bootstrap/cache
```

#### Create Storage Link
```bash
php artisan storage:link
```

#### Optimize Application
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

### 3. Configure Nginx

Create site configuration:
```bash
sudo nano /etc/nginx/sites-available/insiamedia-erp
```

```nginx
server {
    listen 80;
    server_name erp.insiamedia.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name erp.insiamedia.com;
    root /var/www/insiamedia-erp/public;

    # SSL Configuration (will be configured by Certbot)
    ssl_certificate /etc/letsencrypt/live/erp.insiamedia.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/erp.insiamedia.com/privkey.pem;

    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header X-Content-Type-Options "nosniff";
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;

    index index.php;

    charset utf-8;

    # Upload limits
    client_max_body_size 10M;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }

    # Cache static assets
    location ~* \.(jpg|jpeg|png|gif|ico|css|js|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/insiamedia-erp /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

---

### 4. SSL Certificate (Let's Encrypt)

```bash
sudo apt install certbot python3-certbot-nginx
sudo certbot --nginx -d erp.insiamedia.com
```

Auto-renewal:
```bash
sudo crontab -e
```

Add:
```
0 0 * * * certbot renew --quiet
```

---

### 5. Configure PHP-FPM for Production

Edit PHP-FPM pool:
```bash
sudo nano /etc/php/8.2/fpm/pool.d/www.conf
```

Optimize settings:
```ini
pm = dynamic
pm.max_children = 50
pm.start_servers = 10
pm.min_spare_servers = 5
pm.max_spare_servers = 20
pm.max_requests = 500
```

Restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

---

### 6. Setup Queue Worker (Background Jobs)

Create systemd service:
```bash
sudo nano /etc/systemd/system/insiamedia-queue.service
```

```ini
[Unit]
Description=INSIA Media ERP Queue Worker
After=network.target

[Service]
User=www-data
Group=www-data
Restart=always
ExecStart=/usr/bin/php /var/www/insiamedia-erp/artisan queue:work --sleep=3 --tries=3 --max-time=3600

[Install]
WantedBy=multi-user.target
```

Enable and start:
```bash
sudo systemctl enable insiamedia-queue
sudo systemctl start insiamedia-queue
```

---

### 7. Setup Cron for Laravel Scheduler

```bash
sudo crontab -e -u www-data
```

Add:
```
* * * * * cd /var/www/insiamedia-erp && php artisan schedule:run >> /dev/null 2>&1
```

---

### 8. Setup Firewall

```bash
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
sudo ufw enable
```

---

### 9. Monitoring & Logging

#### Setup Log Rotation
```bash
sudo nano /etc/logrotate.d/laravel
```

```
/var/www/insiamedia-erp/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
}
```

#### Monitor Application
```bash
# Check application logs
tail -f /var/www/insiamedia-erp/storage/logs/laravel.log

# Check Nginx access logs
tail -f /var/log/nginx/access.log

# Check Nginx error logs
tail -f /var/log/nginx/error.log

# Check PHP-FPM logs
tail -f /var/log/php8.2-fpm.log

# Check queue worker status
sudo systemctl status insiamedia-queue
```

---

### 10. Database Backup Strategy

Create backup script:
```bash
sudo nano /usr/local/bin/backup-insiamedia.sh
```

```bash
#!/bin/bash
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_DIR="/var/backups/insiamedia"
DB_NAME="insiamedia_erp"
DB_USER="insia_user"
DB_PASS="STRONG_PASSWORD_HERE"

mkdir -p $BACKUP_DIR

# Database backup
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/db_$TIMESTAMP.sql.gz

# Storage backup
tar -czf $BACKUP_DIR/storage_$TIMESTAMP.tar.gz /var/www/insiamedia-erp/storage/app

# Keep only last 30 days
find $BACKUP_DIR -type f -mtime +30 -delete

echo "Backup completed: $TIMESTAMP"
```

Make executable and schedule:
```bash
sudo chmod +x /usr/local/bin/backup-insiamedia.sh
sudo crontab -e
```

Add daily backup at 2 AM:
```
0 2 * * * /usr/local/bin/backup-insiamedia.sh >> /var/log/insiamedia-backup.log 2>&1
```

---

### 11. Performance Optimization

#### Enable OPcache
```bash
sudo nano /etc/php/8.2/fpm/php.ini
```

```ini
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.validate_timestamps=0
opcache.revalidate_freq=0
```

Restart PHP-FPM:
```bash
sudo systemctl restart php8.2-fpm
```

#### MySQL Optimization
```bash
sudo nano /etc/mysql/mysql.conf.d/mysqld.cnf
```

```ini
[mysqld]
innodb_buffer_pool_size = 2G
innodb_log_file_size = 256M
max_connections = 200
query_cache_type = 1
query_cache_size = 128M
```

Restart MySQL:
```bash
sudo systemctl restart mysql
```

---

### 12. Security Hardening

#### Disable Directory Listing
Already handled in Nginx config

#### Hide Server Information
```bash
sudo nano /etc/nginx/nginx.conf
```

Add in http block:
```nginx
server_tokens off;
```

#### Setup Fail2Ban
```bash
sudo apt install fail2ban
sudo cp /etc/fail2ban/jail.conf /etc/fail2ban/jail.local
sudo nano /etc/fail2ban/jail.local
```

Add:
```ini
[nginx-limit-req]
enabled = true
filter = nginx-limit-req
logpath = /var/log/nginx/error.log
```

Start Fail2Ban:
```bash
sudo systemctl enable fail2ban
sudo systemctl start fail2ban
```

---

### 13. Post-Deployment Verification

Check all services:
```bash
sudo systemctl status nginx
sudo systemctl status php8.2-fpm
sudo systemctl status mysql
sudo systemctl status insiamedia-queue
```

Test application:
```bash
curl -I https://erp.insiamedia.com
```

Login and verify:
- [ ] Login functionality
- [ ] Dashboard loads correctly
- [ ] All menu items accessible
- [ ] Employee CRUD operations
- [ ] QR code generation
- [ ] File uploads
- [ ] PDF generation

---

### 14. Rollback Plan

If deployment fails:

1. **Restore database:**
```bash
gunzip < /var/backups/insiamedia/db_TIMESTAMP.sql.gz | mysql -u insia_user -p insiamedia_erp
```

2. **Restore previous code:**
```bash
cd /var/www/insiamedia-erp
git reset --hard <previous-commit-hash>
composer install
php artisan migrate:rollback
```

3. **Clear caches:**
```bash
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear
```

---

### 15. Continuous Deployment (Optional)

Setup Git webhook for auto-deployment:

Create deployment script:
```bash
sudo nano /usr/local/bin/deploy-insiamedia.sh
```

```bash
#!/bin/bash
cd /var/www/insiamedia-erp
git pull origin main
composer install --optimize-autoloader --no-dev
npm ci
npm run build
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
sudo systemctl reload php8.2-fpm
sudo systemctl restart insiamedia-queue
echo "Deployment completed: $(date)"
```

---

## Troubleshooting

### Issue: 500 Internal Server Error
**Solution:**
```bash
tail -f /var/www/insiamedia-erp/storage/logs/laravel.log
tail -f /var/log/nginx/error.log
```

### Issue: Queue not processing
**Solution:**
```bash
sudo systemctl restart insiamedia-queue
sudo systemctl status insiamedia-queue
```

### Issue: Storage permission denied
**Solution:**
```bash
sudo chown -R www-data:www-data /var/www/insiamedia-erp/storage
sudo chmod -R 775 /var/www/insiamedia-erp/storage
```

### Issue: Database connection failed
**Solution:**
```bash
mysql -u insia_user -p
# Verify credentials in .env match database user
```

---

## Maintenance Mode

Enable maintenance mode:
```bash
php artisan down --secret="maintenance-bypass-token"
```

Access during maintenance:
```
https://erp.insiamedia.com/maintenance-bypass-token
```

Disable maintenance mode:
```bash
php artisan up
```

---

## Monitoring Tools (Recommended)

- **Uptime Monitoring:** UptimeRobot, Pingdom
- **Error Tracking:** Sentry, Bugsnag
- **Performance:** New Relic, DataDog
- **Server Monitoring:** Netdata, Prometheus + Grafana

---

**Deployment completed! 🚀**

For support: dev@insiamedia.com
