FROM php:8.2-cli

WORKDIR /app

RUN apt-get update && apt-get install -y \
    unzip \
    curl \
    git \
    libzip-dev \
    zip

RUN docker-php-ext-install zip pdo pdo_mysql

# ✅ ADD NODE
RUN curl -fsSL https://deb.nodesource.com/setup_18.x | bash - \
    && apt-get install -y nodejs

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY . .

RUN composer install

# ✅ INSTALL & BUILD VITE
RUN npm install
RUN npm run build

CMD php artisan serve --host=0.0.0.0 --port=8000
