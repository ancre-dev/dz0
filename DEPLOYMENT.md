# DZ0 Production Deployment Guide

## Overview

This guide explains how to deploy the DZ0 Laravel application to production using a **hybrid approach**:
- **Nix** for application dependencies (PHP 8.4, Node.js 22, Composer, pnpm)
- **System MySQL/MariaDB** for the database service

This ensures exact same dependencies between development and production environments.

---

## Prerequisites

- DigitalOcean droplet running Ubuntu 22.04 LTS (or similar)
- SSH access to the server
- Git installed on server
- Nix installed on server (see Installation section)
- System MySQL/MariaDB installed and running

---

## Initial Server Setup

### 1. Install Nix on Server

```bash
# Install Nix (multi-user installation)
sh <(curl -L https://nixos.org/nix/install) --daemon

# Reload shell to activate Nix
exit
# SSH back in

# Enable flakes support
mkdir -p ~/.config/nix
echo "experimental-features = nix-command flakes" >> ~/.config/nix/nix.conf

# Verify installation
nix --version
```

### 2. Install System MySQL/MariaDB

```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install MariaDB
sudo apt install mariadb-server mariadb-client -y

# Secure installation
sudo mysql_secure_installation

# Verify it's running
sudo systemctl status mariadb
```

### 3. Create Production Database

```bash
# Login to MySQL
sudo mysql -u root -p

# Run these SQL commands:
```

```sql
CREATE DATABASE dz0 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'dz0_prod'@'localhost' IDENTIFIED BY 'your_secure_password';
GRANT ALL PRIVILEGES ON dz0.* TO 'dz0_prod'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## Pre-Deployment Checklist

**BEFORE starting deployment, verify:**

### 1. Check Recent Migrations for Breaking Changes

```bash
# On your local machine, review recent migrations
git log --oneline -43  # Review last 43 commits

# List all migrations
ls -la database/migrations/

# Look for destructive operations in recent migrations:
grep -r "dropColumn\|dropTable\|renameColumn" database/migrations/

# Review migration files manually
cat database/migrations/YYYY_MM_DD_*
```

**Breaking changes to watch for:**
- ❌ `dropColumn()` - Removes data permanently
- ❌ `dropTable()` - Deletes entire table
- ❌ `renameColumn()` - Old code won't find the column
- ❌ `renameTable()` - Old code won't find the table
- ✅ `addColumn()` - Safe (backward compatible)
- ✅ `createTable()` - Safe (new functionality)

### 2. Backup Current Production

```bash
# SSH to your server
ssh user@your-droplet

# Backup current database
mysqldump -u dz0_prod -p dz0 > ~/backups/dz0_pre_deployment_$(date +%Y%m%d_%H%M%S).sql

# Backup current code
tar -czf ~/backups/dz0_code_$(date +%Y%m%d_%H%M%S).tar.gz /var/www/dz0
```

### 3. Test Migrations Locally First

```bash
# On your local machine
nix develop
mdb start

# Run migrations locally to verify they work
php artisan migrate

# If they work, continue to production deployment
```

---

## Deployment Steps

### Step 1: Create New Deployment Directory

```bash
# Navigate to web root
cd /var/www

# Create new deployment folder
sudo mkdir -p dz1
sudo chown $USER:$USER dz1
cd dz1
```

### Step 2: Clone Repository

```bash
# Clone your repository
git clone <your-repo-url> .

# OR if repo already exists elsewhere, just create folder and pull
git init
git remote add origin <your-repo-url>
git pull origin main

# Verify you're on main branch
git branch
```

### Step 3: Copy Environment Configuration

⚠️ **CRITICAL: Database Strategy Decision**

You have two options depending on your migration strategy:

#### Option A: Shared Database (Blue-Green Deployment)

**Use this if:** Your migrations are backward compatible with the old deployment.

```bash
# Copy .env from existing deployment (points to SAME database)
cp /var/www/dz0/.env .env

# Both dz0 and dz1 will use the same database!
# This means migrations will affect the currently running site.
```

⚠️ **Risks:**
- Migrations run on the **live database** that `dz0` is still using
- If migrations drop columns/tables, **old deployment may break**
- Test migrations in staging first!

✅ **Safe when:**
- Migrations only ADD columns/tables (backward compatible)
- You can test the new deployment before switching traffic
- You have a database backup

#### Option B: Separate Database (Isolated Testing)

**Use this if:** You want complete isolation for testing.

```bash
# Create a new database
sudo mysql -u root -p
```

```sql
CREATE DATABASE dz1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
GRANT ALL PRIVILEGES ON dz1.* TO 'dz0_prod'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

```bash
# Create new .env with different database
cp .env.production.example .env
nano .env
```

**Set different database name:**
```env
DB_DATABASE=dz1  # Different from dz0!
```

```bash
# Import data from production
mysqldump -u dz0_prod -p dz0 | mysql -u dz0_prod -p dz1
```

✅ **Pros:**
- Complete isolation from production
- Safe to test migrations
- Can rollback easily

❌ **Cons:**
- Data won't sync between old and new deployment
- Need to plan cutover time

---

**Important `.env` settings for production:**
```env
APP_ENV=production
APP_DEBUG=false

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=dz0              # OR dz1 if using separate database
DB_USERNAME=dz0_prod
DB_SOCKET=                   # Must be empty for TCP connection
DB_PASSWORD=your_secure_password
```

### Step 4: Enter Nix Development Environment

```bash
# Enter Nix shell (this provides PHP 8.4, Node.js 22, Composer, pnpm)
nix develop

# Verify correct versions are loaded
php -v      # Should show 8.4.x
node -v     # Should show v22.x.x
composer -V
pnpm -v
```

**Pros:** 
- ✅ Exact same dependencies as development
- ✅ No version mismatches
- ✅ Reproducible builds

**Cons:** 
- ⚠️ Nix on non-NixOS can be tricky with systemd services
- ⚠️ Need to enter `nix develop` for each deployment

### Step 5: Install Dependencies

```bash
# Install PHP dependencies (production optimized)
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies
pnpm install --frozen-lockfile

# Build frontend assets with Vite
pnpm build
```

### Step 6: Generate Application Key (First Time Only)

```bash
# Generate Laravel application key
php artisan key:generate

# Verify it was added to .env
grep APP_KEY .env
```

### Step 7: Run Database Migrations

⚠️ **CRITICAL: Review Before Running**

> **See [MIGRATION_SAFETY.md](MIGRATION_SAFETY.md) for detailed explanation of how migrations work**

```bash
# Check which migrations will run
php artisan migrate:status

# Review pending migrations
ls -la database/migrations/

# Check if migrations are backward compatible
# Look for: dropColumn, dropTable, renameColumn, etc.
```

**Before running migrations, check:**

```bash
# 1. What migrations will run?
php artisan migrate:status

# Look for 'No' in the 'Ran?' column - these will execute

# 2. Are there NEW migrations since last deployment?
ls -lt database/migrations/ | head -10

# Compare with last deployment commit
git log --oneline -43

# 3. Do any NEW migrations have destructive operations?
grep -n "dropColumn\|dropTable\|dropForeign" database/migrations/2024*.php

# 4. Check a specific migration file
cat database/migrations/YYYY_MM_DD_*.php
```

**Ask yourself:**

1. ✅ Do I have a recent database backup?
2. ✅ Did I check `migrate:status` for pending migrations?
3. ✅ Did I review NEW migrations for `dropColumn`/`dropTable`?
4. ✅ Are these migrations backward compatible with running code?
5. ✅ Is the old deployment (`dz0`) still serving traffic?
6. ✅ Can I rollback if something goes wrong?

**If using SHARED database (Option A):**

```bash
# BACKUP FIRST!
mysqldump -u dz0_prod -p dz0 > ~/backup_before_migration_$(date +%Y%m%d_%H%M%S).sql

# Check what will change
php artisan migrate:status

# Run migrations (affects BOTH dz0 and dz1!)
php artisan migrate --force

# Test that old deployment still works
curl http://localhost  # If dz0 is on port 80
```

⚠️ **If migration breaks the old site:**
```bash
# Rollback immediately
mysql -u dz0_prod -p dz0 < ~/backup_before_migration_YYYYMMDD_HHMMSS.sql
```

**If using SEPARATE database (Option B):**

```bash
# Safe to run - only affects dz1 database
php artisan migrate --force

# (Optional) Seed database if needed
# php artisan db:seed --force
```

✅ **This is safer** because it doesn't affect the running production site.

### Step 8: Optimize Laravel

```bash
# Clear all caches first
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Then cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### Step 9: Set Permissions

```bash
# Exit Nix shell
exit

# Set proper ownership and permissions
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache
```

### Step 10: Configure Web Server

#### For Nginx:

```bash
# Create Nginx configuration
sudo nano /etc/nginx/sites-available/dz1
```

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name yourdomain.com www.yourdomain.com;

    root /var/www/dz1/public;
    index index.php index.html;

    access_log /var/log/nginx/dz1-access.log;
    error_log /var/log/nginx/dz1-error.log;

    # Laravel routing
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP-FPM
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.3-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    # Deny hidden files
    location ~ /\. {
        deny all;
    }

    # Static assets
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires max;
        log_not_found off;
    }
}
```

```bash
# Enable site
sudo ln -s /etc/nginx/sites-available/dz1 /etc/nginx/sites-enabled/

# Test configuration
sudo nginx -t

# Reload Nginx
sudo systemctl reload nginx
```

### Step 11: Restart Services

```bash
# Restart PHP-FPM
sudo systemctl restart php8.3-fpm

# Restart Nginx
sudo systemctl restart nginx
```

### Step 12: Verify Deployment

```bash
# Test database connection
nix develop -c php artisan migrate:status

# Check application status
curl http://localhost

# Check logs for errors
tail -f storage/logs/laravel.log
tail -f /var/log/nginx/dz1-error.log
```

---

## Recommended Deployment Workflow

### For Maximum Safety (Blue-Green with Shared DB)

```bash
# 1. BEFORE deployment - Check migrations
git log -43 --oneline
grep -r "dropColumn\|dropTable" database/migrations/

# 2. Backup production database
mysqldump -u dz0_prod -p dz0 > ~/backups/backup_$(date +%Y%m%d).sql

# 3. Deploy to new directory (dz1)
cd /var/www/dz1
git pull origin main
nix develop

# 4. Install dependencies
composer install --no-dev
pnpm install
pnpm build

# 5. Copy .env (same database)
cp /var/www/dz0/.env .env

# 6. Generate new app key
php artisan key:generate

# 7. TEST migrations on shared DB (careful!)
php artisan migrate:status
php artisan migrate --force  # Affects dz0 too!

# 8. Test new deployment (don't switch traffic yet)
php artisan optimize
curl http://localhost:8000  # Test on different port

# 9. Verify old deployment still works
curl http://yourdomain.com

# 10. If all good, switch Nginx to dz1
sudo nano /etc/nginx/sites-available/dz1  # Update root path
sudo nginx -t
sudo systemctl reload nginx

# 11. Monitor for errors
tail -f storage/logs/laravel.log

# 12. If successful, remove old deployment
# rm -rf /var/www/dz0  (after confirming dz1 works)
```

---

## Subsequent Deployments

For future updates, the process is simpler:

```bash
# 1. Navigate to deployment directory
cd /var/www/dz1

# 2. Enable maintenance mode
nix develop -c php artisan down

# 3. Pull latest changes
git pull origin main

# 4. Enter Nix environment and update
nix develop

# 5. Update dependencies
composer install --no-dev --optimize-autoloader
pnpm install --frozen-lockfile
pnpm build

# 6. Run migrations
php artisan migrate --force

# 7. Clear and optimize caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# 8. Exit Nix shell
exit

# 9. Fix permissions
sudo chown -R www-data:www-data storage bootstrap/cache

# 10. Restart services
sudo systemctl restart php8.3-fpm
sudo systemctl reload nginx

# 11. Disable maintenance mode
nix develop -c php artisan up
```

---

## Using the Deployment Script

Alternatively, use the provided `deploy.sh` script:

```bash
cd /var/www/dz1
./deploy.sh
```

The script automates all the steps above.

---

## Database Configuration

### Development (Local - Nix MariaDB)

Uses Unix socket to local Nix-managed MariaDB:

```env
DB_CONNECTION=mysql
# DB_HOST=localhost
# DB_PORT=3306
DB_DATABASE=dz0
DB_USERNAME=root
DB_SOCKET=./.mariadb/mdb.sock
# DB_PASSWORD=
```

### Production (Server - System MySQL)

Uses TCP connection to system MySQL service:

```env
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=dz0
DB_USERNAME=dz0_prod
DB_SOCKET=
DB_PASSWORD=your_secure_password
```

**Key Difference:** 
- When `DB_SOCKET` is set → uses Unix socket (ignores host/port)
- When `DB_SOCKET` is empty → uses TCP with host:port

---

## Backup Strategy

### Manual Backup

```bash
# Backup database
mysqldump -u dz0_prod -p dz0 > backup_$(date +%Y%m%d_%H%M%S).sql

# Backup uploaded files
tar -czf storage_backup_$(date +%Y%m%d_%H%M%S).tar.gz storage/app/public
```

### Automated Daily Backups

Create `/usr/local/bin/dz1-backup.sh`:

```bash
#!/bin/bash
BACKUP_DIR="/home/$USER/dz1-backups"
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
RETENTION_DAYS=7

mkdir -p "$BACKUP_DIR"

# Database backup
mysqldump -u dz0_prod -p'your_password' dz0 | gzip > "$BACKUP_DIR/db_${TIMESTAMP}.sql.gz"

# Storage backup
tar -czf "$BACKUP_DIR/storage_${TIMESTAMP}.tar.gz" -C /var/www/dz1 storage/app/public

# Remove old backups
find "$BACKUP_DIR" -type f -mtime +${RETENTION_DAYS} -delete

echo "Backup completed: $TIMESTAMP"
```

```bash
sudo chmod +x /usr/local/bin/dz1-backup.sh
```

Schedule with cron (daily at 2 AM):

```bash
sudo crontab -e
```

Add:
```cron
0 2 * * * /usr/local/bin/dz1-backup.sh >> /var/log/dz1-backup.log 2>&1
```

---

## Rollback Procedure

If deployment fails:

```bash
# 1. Enable maintenance mode
nix develop -c php artisan down

# 2. Restore database
mysql -u dz0_prod -p dz0 < backup_YYYYMMDD_HHMMSS.sql

# 3. Checkout previous version
git log --oneline -10  # Find previous commit
git checkout <previous-commit-hash>

# 4. Reinstall dependencies
nix develop
composer install --no-dev --optimize-autoloader
pnpm install
pnpm build
exit

# 5. Clear caches
nix develop -c php artisan config:clear
nix develop -c php artisan cache:clear

# 6. Restart services
sudo systemctl restart php8.3-fpm nginx

# 7. Disable maintenance mode
nix develop -c php artisan up
```

---

## Troubleshooting

### Issue: "nix: command not found"

```bash
# Source Nix profile
. /nix/var/nix/profiles/default/etc/profile.d/nix-daemon.sh

# Or logout and login again
```

### Issue: Database connection failed

```bash
# Check if MySQL is running
sudo systemctl status mariadb

# Test credentials
mysql -u dz0_prod -p dz0

# Verify .env has correct settings
grep DB_ .env
```

### Issue: Permission denied on storage

```bash
# Fix ownership
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# Check SELinux if applicable
# sudo setenforce 0
```

### Issue: 500 Internal Server Error

```bash
# Check Laravel logs
tail -f storage/logs/laravel.log

# Check Nginx logs
tail -f /var/log/nginx/dz1-error.log

# Check PHP-FPM logs
tail -f /var/log/php8.3-fpm.log

# Ensure .env exists and APP_KEY is set
ls -la .env
grep APP_KEY .env
```

---

## Architecture Overview

```
┌──────────────────────────────────────────────┐
│ Development (Local)                          │
├──────────────────────────────────────────────┤
│ Nix Shell: PHP 8.4 + Node.js 22             │
│ Database: Nix MariaDB (socket)              │
│ Command: nix develop && mdb start           │
└──────────────────────────────────────────────┘

┌──────────────────────────────────────────────┐
│ Production (Server)                          │
├──────────────────────────────────────────────┤
│ Runtime: Nix Shell (PHP 8.4 + Node.js 22)  │
│ Database: System MariaDB (TCP)              │
│ Web Server: Nginx + PHP-FPM                 │
│ Deployment: /var/www/dz1                    │
└──────────────────────────────────────────────┘
```

---

## Quick Reference

### Development Commands
```bash
nix develop              # Enter Nix environment
mdb start                # Start local database
php artisan serve        # Start dev server
pnpm dev                 # Start Vite dev server
```

### Production Commands
```bash
cd /var/www/dz1
./deploy.sh              # Automated deployment
nix develop              # Manual Nix environment
mysql -u dz0_prod -p dz0 # Connect to database
```

### Service Management
```bash
sudo systemctl status mariadb     # Check database
sudo systemctl status nginx       # Check web server
sudo systemctl status php8.3-fpm  # Check PHP-FPM
```

---

## Security Checklist

- [ ] Strong `DB_PASSWORD` set in production `.env`
- [ ] `APP_DEBUG=false` in production
- [ ] `APP_ENV=production` set
- [ ] File permissions: `www-data:www-data` for storage
- [ ] MySQL root remote access disabled
- [ ] Firewall configured (ports 80, 443, 22 only)
- [ ] SSL certificate installed (use Certbot)
- [ ] `.env` file not committed to git (in `.gitignore`)
- [ ] Regular backups scheduled
- [ ] Server security updates enabled

---

## Notes

- **Nix provides**: PHP 8.4, Node.js 22, Composer, pnpm (exact match with dev)
- **System provides**: MySQL/MariaDB service, Nginx, PHP-FPM
- **Same codebase**: Different `.env` files for dev vs production
- **Database**: Uses socket in dev, TCP in production (automatic via `DB_SOCKET` variable)

### ⚠️ Important: Migration Safety

**Q: Will `php artisan migrate --force` erase existing tables?**

**A: No, existing tables are NOT automatically erased.**

Here's how it works:

1. **Laravel tracks migrations** - In a `migrations` table in your database
2. **Only NEW migrations run** - Laravel skips migrations already in the `migrations` table
3. **`--force` only skips confirmation** - It doesn't re-run old migrations or drop tables
4. **Tables exist? They're kept!** - If tables exist and migrations already ran, nothing happens

**BUT:**

❌ **NEW migrations CAN be destructive** if they contain:
- `Schema::dropIfExists('table_name')` - Deletes table + all data
- `$table->dropColumn('column_name')` - Deletes column + all data
- `Schema::drop('table_name')` - Deletes table + all data

**Example from your codebase:**
```php
// database/migrations/2022_04_21_..._remove_client_id_from_resources_table.php
public function up()
{
    Schema::table('resources', function (Blueprint $table) {
        $table->dropColumn('client_id');  // ❌ If this is NEW, it drops the column
    });
}
```

**What happens when you copy `.env` from dz0 to dz1:**

Both deployments share the **same database**, including the same `migrations` table:

```
/var/www/dz0/.env  ──┐
                     ├──> Database: dz0 (including migrations table)
/var/www/dz1/.env  ──┘

When you run: php artisan migrate --force in dz1
├─ Laravel reads the 'migrations' table
├─ Finds: 2022_04_21_remove_client_id... ✅ Already ran
├─ Result: Skips it (nothing happens)
└─ Only runs migrations NOT in the table
```

**Safe scenario:**
- All migrations already ran in production → `migrate --force` does nothing

**Risky scenario:**
- New destructive migration exists → It runs and may drop columns/tables used by old deployment

**Safe migrations** (backward compatible):
- ✅ Adding new columns (with defaults)
- ✅ Creating new tables
- ✅ Adding indexes

**Risky migrations** (potentially breaking):
- ❌ Dropping columns (old code may reference them)
- ❌ Renaming columns (old code won't find them)
- ❌ Changing column types (may cause data issues)
- ❌ Dropping tables (old code may use them)

**Best practice:**
1. Always backup before migrations
2. Run `php artisan migrate:status` to see what will execute
3. Review NEW migrations for breaking changes (`git log`, check migration files)
4. Test migrations locally first (`nix develop` → `mdb start` → `php artisan migrate`)
5. Consider separate database for complete isolation
6. Deploy during low-traffic periods

**TL;DR:**
- ✅ `migrate --force` does NOT erase existing tables
- ✅ It only runs migrations NOT in the `migrations` table
- ❌ But NEW migrations may contain destructive code (dropColumn, dropTable)
- ✅ Always check `migrate:status` before running
- ✅ Always backup first

---

## Support

For issues or questions:
1. Check `storage/logs/laravel.log`
2. Check Nginx error logs
3. Verify `.env` configuration
4. Ensure Nix environment is active (`nix develop`)
5. Review this documentation

---

**Last Updated:** January 2026
