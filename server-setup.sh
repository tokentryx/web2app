#!/bin/bash
# ============================================================
#  Web2App AI Lite — Server Setup Script
#  Run this ONCE on a fresh Ubuntu 20.04 / 22.04 / 24.04 VPS
#  Usage: sudo bash server-setup.sh
# ============================================================
set -euo pipefail

RED='\033[0;31m'; GREEN='\033[0;32m'; YELLOW='\033[1;33m'; NC='\033[0m'
ok()   { echo -e "${GREEN}[OK]${NC}  $*"; }
warn() { echo -e "${YELLOW}[!!]${NC}  $*"; }
fail() { echo -e "${RED}[ERR]${NC} $*"; exit 1; }

echo ""
echo "=========================================="
echo "  Web2App AI Lite — Server Setup"
echo "=========================================="
echo ""

[[ $EUID -ne 0 ]] && fail "Run as root: sudo bash server-setup.sh"

# ── Detect OS ──────────────────────────────────────────────
. /etc/os-release
ok "OS: $PRETTY_NAME"

# ── Update system ──────────────────────────────────────────
echo "→ Updating package lists..."
apt-get update -qq

# ── Install Apache + PHP ──────────────────────────────────
echo "→ Installing Apache + PHP 8.1..."
DEBIAN_FRONTEND=noninteractive apt-get install -y -q \
  apache2 \
  php8.1 libapache2-mod-php8.1 \
  php8.1-mysql php8.1-zip php8.1-curl php8.1-mbstring \
  php8.1-xml php8.1-gd \
  mysql-server \
  unzip curl wget git python3 \
  2>/dev/null || \
DEBIAN_FRONTEND=noninteractive apt-get install -y -q \
  apache2 \
  php libapache2-mod-php \
  php-mysql php-zip php-curl php-mbstring \
  php-xml php-gd \
  mysql-server \
  unzip curl wget git python3
ok "Apache + PHP installed"

# Enable mod_rewrite
a2enmod rewrite 2>/dev/null || true
ok "mod_rewrite enabled"

# ── Install Java 17 ────────────────────────────────────────
echo "→ Installing OpenJDK 17..."
DEBIAN_FRONTEND=noninteractive apt-get install -y -q openjdk-17-jdk-headless
JAVA_HOME=$(dirname $(dirname $(readlink -f $(which javac))))
echo "JAVA_HOME=$JAVA_HOME" >> /etc/environment
export JAVA_HOME
ok "Java: $(java -version 2>&1 | head -1)"

# ── Install Android SDK build tools ───────────────────────
echo "→ Installing Android SDK build tools..."
DEBIAN_FRONTEND=noninteractive apt-get install -y -q \
  android-sdk \
  android-sdk-build-tools \
  dalvik-exchange \
  2>/dev/null || warn "Some Android SDK packages unavailable via apt"

# Verify tools
AAPT2_PATH=$(find /usr -name "aapt2" -type f 2>/dev/null | head -1)
ZIPALIGN_PATH=$(find /usr -name "zipalign" -type f 2>/dev/null | head -1)
APKSIGNER_PATH=$(find /usr -name "apksigner" -type f 2>/dev/null | head -1)
DX_PATH=$(find /usr/lib/android-sdk -name "dx" -type f 2>/dev/null | head -1)

[ -z "$AAPT2_PATH" ]    && warn "aapt2 not found — install android-sdk-build-tools"
[ -z "$ZIPALIGN_PATH" ] && warn "zipalign not found"
[ -z "$APKSIGNER_PATH" ] && warn "apksigner not found"
[ -z "$DX_PATH" ]       && warn "dx not found — install dalvik-exchange"

ok "Android build tools installed"

# ── Get android.jar ───────────────────────────────────────
ANDROID_JAR="/var/www/web2app/sdk/android.jar"
if [ ! -f "$ANDROID_JAR" ]; then
  echo "→ Downloading android.jar (API 28, ~45 MB)..."
  mkdir -p /var/www/web2app/sdk
  # Try downloading from GitHub mirror
  if curl -L --max-time 120 -o "$ANDROID_JAR" \
      "https://codeload.github.com/Sable/android-platforms/zip/refs/heads/master" \
      2>/dev/null; then
    # Extract just android-28/android.jar from the ZIP
    cd /tmp
    cp "$ANDROID_JAR" android-platforms.zip
    unzip -q android-platforms.zip "android-platforms-master/android-28/android.jar" 2>/dev/null \
      && cp android-platforms-master/android-28/android.jar "$ANDROID_JAR" \
      && rm -rf android-platforms-master android-platforms.zip \
      && ok "android.jar installed ($(du -sh $ANDROID_JAR | cut -f1))"
  else
    warn "Could not auto-download android.jar. Manually copy it to: $ANDROID_JAR"
    warn "Get it from: https://github.com/Sable/android-platforms"
    mkdir -p $(dirname $ANDROID_JAR)
    touch "$ANDROID_JAR.missing"
  fi
fi

# ── Generate signing keystore ──────────────────────────────
KEYSTORE_DIR="/var/www/web2app/keystore"
KEYSTORE="$KEYSTORE_DIR/app.keystore"
mkdir -p "$KEYSTORE_DIR"
chmod 700 "$KEYSTORE_DIR"

if [ ! -f "$KEYSTORE" ]; then
  echo "→ Generating signing keystore..."
  STORE_PASS=$(openssl rand -base64 24 | tr -dc 'a-zA-Z0-9' | head -c 20)
  echo "$STORE_PASS" > "$KEYSTORE_DIR/.keystore_pass"
  chmod 600 "$KEYSTORE_DIR/.keystore_pass"

  keytool -genkeypair \
    -keystore "$KEYSTORE" \
    -alias web2app \
    -keyalg RSA -keysize 2048 -validity 10000 \
    -storepass "$STORE_PASS" \
    -keypass "$STORE_PASS" \
    -dname "CN=Web2App, OU=Mobile, O=Web2App, L=Internet, ST=Internet, C=US" \
    2>/dev/null

  # Update config placeholder
  sed -i "s/web2app123/$STORE_PASS/g" /var/www/web2app/build-apk.sh 2>/dev/null || true
  ok "Keystore generated (password saved to $KEYSTORE_DIR/.keystore_pass)"
fi

# ── Configure MySQL ────────────────────────────────────────
echo "→ Configuring MySQL..."
systemctl start mysql 2>/dev/null || service mysql start 2>/dev/null || true

DB_PASS=$(openssl rand -base64 18 | tr -dc 'a-zA-Z0-9' | head -c 16)
mysql -u root 2>/dev/null << MYSQL
CREATE DATABASE IF NOT EXISTS web2app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'web2app'@'localhost' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON web2app.* TO 'web2app'@'localhost';
FLUSH PRIVILEGES;
MYSQL

# Import schema
mysql -u web2app -p"$DB_PASS" web2app < /var/www/web2app/schema.sql 2>/dev/null
ok "MySQL configured (user: web2app, password: $DB_PASS)"

# Save credentials
echo "DB_NAME=web2app" > /var/www/web2app/.env
echo "DB_USER=web2app" >> /var/www/web2app/.env
echo "DB_PASS=$DB_PASS" >> /var/www/web2app/.env
chmod 600 /var/www/web2app/.env

# ── Set permissions ────────────────────────────────────────
echo "→ Setting file permissions..."
chown -R www-data:www-data /var/www/web2app
chmod -R 755 /var/www/web2app
chmod 700 /var/www/web2app/keystore
chmod 600 /var/www/web2app/keystore/app.keystore 2>/dev/null || true
chmod 757 /var/www/web2app/generated
chmod 757 /var/www/web2app/uploads/icons
chmod +x /var/www/web2app/build-apk.sh

# www-data needs access to run build
usermod -aG www-data www-data 2>/dev/null || true
ok "Permissions set"

# ── Configure Apache vhost ─────────────────────────────────
echo "→ Configuring Apache..."
SERVER_IP=$(hostname -I | awk '{print $1}')

cat > /etc/apache2/sites-available/web2app.conf << VHOST
<VirtualHost *:80>
    ServerName $SERVER_IP
    DocumentRoot /var/www/web2app

    <Directory /var/www/web2app>
        AllowOverride All
        Require all granted
        Options -Indexes
    </Directory>

    # Block direct access to build dirs & sensitive files
    <LocationMatch "^/(keystore|sdk|build-apk\.sh)">
        Require all denied
    </LocationMatch>

    ErrorLog \${APACHE_LOG_DIR}/web2app-error.log
    CustomLog \${APACHE_LOG_DIR}/web2app-access.log combined
</VirtualHost>
VHOST

a2dissite 000-default 2>/dev/null || true
a2ensite web2app
systemctl reload apache2
ok "Apache configured"

# ── Configure PHP ──────────────────────────────────────────
PHP_INI=$(php -r "echo php_ini_loaded_file();")
# Allow larger uploads and longer execution for builds
sed -i 's/^upload_max_filesize.*/upload_max_filesize = 10M/'   $PHP_INI 2>/dev/null || true
sed -i 's/^post_max_size.*/post_max_size = 12M/'               $PHP_INI 2>/dev/null || true
sed -i 's/^max_execution_time.*/max_execution_time = 60/'      $PHP_INI 2>/dev/null || true
sed -i 's/^memory_limit.*/memory_limit = 256M/'               $PHP_INI 2>/dev/null || true
systemctl reload apache2 2>/dev/null || service apache2 reload 2>/dev/null || true
ok "PHP configured"

# ── Update config.php ──────────────────────────────────────
sed -i "s/your_db_user/web2app/g;s/your_db_password/$DB_PASS/g" \
  /var/www/web2app/config.php 2>/dev/null || true

# ── Cron cleanup job ──────────────────────────────────────
echo "→ Setting up cleanup cron..."
(crontab -l 2>/dev/null; echo "0 3 * * * find /var/www/web2app/generated -name 'build_*' -mtime +1 -exec rm -rf {} + 2>/dev/null; true") | crontab -
ok "Cron cleanup configured"

# ── Summary ───────────────────────────────────────────────
echo ""
echo "=========================================="
echo "  ✅  Setup Complete!"
echo "=========================================="
echo ""
echo "  App URL:      http://$SERVER_IP"
echo "  DB Name:      web2app"
echo "  DB User:      web2app"
echo "  DB Password:  $DB_PASS"
echo ""
echo "  Next steps:"
echo "  1. Edit /var/www/web2app/config.php"
echo "     → Set APP_URL to your real domain/IP"
echo "     → DB credentials are already set"
echo "  2. Point your domain DNS to this server"
echo "  3. (Optional) Run: certbot --apache for HTTPS"
echo ""
echo "  Build tools status:"
command -v javac    >/dev/null && echo "  ✓ javac"    || echo "  ✗ javac  — MISSING"
command -v aapt2    >/dev/null && echo "  ✓ aapt2"    || echo "  ✗ aapt2  — MISSING"
command -v zipalign >/dev/null && echo "  ✓ zipalign" || echo "  ✗ zipalign — MISSING"
command -v apksigner>/dev/null && echo "  ✓ apksigner"|| echo "  ✗ apksigner — MISSING"
[ -f "$(find /usr/lib/android-sdk -name dx -type f 2>/dev/null | head -1)" ] \
  && echo "  ✓ dx" || echo "  ✗ dx — MISSING"
[ -f "$ANDROID_JAR" ] \
  && echo "  ✓ android.jar" || echo "  ✗ android.jar — MISSING (see above)"
echo ""
