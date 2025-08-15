# 1) PHP vendorを作成
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-scripts --no-progress --no-interaction
COPY . .
RUN composer dump-autoload --optimize

# 2) フロントをViteでビルド（Breezeの想定）
FROM node:20 AS frontend
WORKDIR /app
COPY package*.json ./
RUN npm ci
COPY . .
RUN npm run build  # => /public/build に出力

# 3) 実行環境（php-fpm）
FROM php:8.3-fpm-alpine AS app
WORKDIR /var/www/html
RUN apk add --no-cache icu-dev libzip-dev oniguruma-dev \
  && docker-php-ext-install intl pdo_mysql opcache

# OPcache最適化
RUN { \
  echo "opcache.enable=1"; \
  echo "opcache.enable_cli=1"; \
  echo "opcache.validate_timestamps=0"; \
  echo "opcache.max_accelerated_files=20000"; \
} > /usr/local/etc/php/conf.d/opcache.ini

# アプリ配置
COPY --from=vendor /app /var/www/html
COPY --from=frontend /app/public/build /var/www/html/public/build

# 権限
RUN chown -R www-data:www-data storage bootstrap/cache

# 起動前キャッシュ（任意）
COPY infra/docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

CMD ["php-fpm"]
