FROM php:7.3-apache

# 安装依赖
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    unzip \
    git \
    && docker-php-ext-configure gd --with-freetype-dir=/usr/include/ --with-jpeg-dir=/usr/include/ \
    && docker-php-ext-install -j$(nproc) gd pdo pdo_mysql mysqli zip opcache \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# 启用Apache模块
RUN a2enmod rewrite headers

# 配置Apache
RUN sed -i 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf
RUN echo '<Directory /var/www/html/public>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>' >> /etc/apache2/apache2.conf

# 安装Composer
COPY --from=composer:2.2 /usr/bin/composer /usr/bin/composer

# 设置工作目录
WORKDIR /var/www/html

# 复制项目文件（排除 vendor）
COPY . .

# 删除旧的 vendor 和 lock 文件，重新安装
RUN rm -rf vendor composer.lock \
    && composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# 手动运行 ThinkPHP 服务发现（生成 vendor/services.php）
RUN php think service:discover

# 设置权限
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && mkdir -p /var/www/html/runtime /var/www/html/public/uploads \
    && chmod -R 777 /var/www/html/runtime \
    && chmod -R 777 /var/www/html/public/uploads

# 复制环境配置
RUN cp .env.example .env

EXPOSE 80

CMD ["apache2-foreground"]
