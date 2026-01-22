FROM php:8.2-apache

# 必要な拡張をインストール
RUN apt-get update && apt-get install -y \
    libzip-dev \
    unzip \
    && docker-php-ext-install pdo pdo_mysql

# ドキュメントルートのオーナー設定（オプション）
RUN chown -R www-data:www-data /var/www/html

# Apache の rewrite 有効化（必要なら）
RUN a2enmod rewrite

# ポートは Compose で公開
