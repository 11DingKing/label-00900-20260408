#!/bin/bash
set -e

# 复制环境配置
if [ ! -f /var/www/html/.env ]; then
    cp /var/www/html/.env.example /var/www/html/.env 2>/dev/null || true
fi

# 安装依赖
cd /var/www/html
composer install --no-interaction --no-dev 2>/dev/null || true

# 设置权限
chown -R www-data:www-data /var/www/html
chmod -R 755 /var/www/html
mkdir -p /var/www/html/runtime /var/www/html/public/uploads
chmod -R 777 /var/www/html/runtime /var/www/html/public/uploads

exec "$@"
