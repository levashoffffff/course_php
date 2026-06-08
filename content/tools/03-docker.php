<?php return ['title' => 'Docker для PHP', 'content' => <<<'HTML'
<h1>Docker для PHP разработчика</h1>
<p>Docker — стандарт в индустрии. Вместо "у меня работает, а у тебя нет" — каждый запускает одинаковую среду одной командой.</p>

<h2>Ключевые концепции</h2>
<ul>
    <li><strong>Image</strong> — шаблон (рецепт). Например: <code>php:8.3-fpm</code></li>
    <li><strong>Container</strong> — запущенный экземпляр image. Изолированный процесс</li>
    <li><strong>Dockerfile</strong> — инструкции для сборки своего image</li>
    <li><strong>docker-compose.yml</strong> — описание нескольких контейнеров вместе (PHP + MySQL + Nginx)</li>
    <li><strong>Volume</strong> — папка которая монтируется в контейнер (твой код)</li>
</ul>

<h2>Dockerfile для PHP приложения</h2>
<pre><code class="language-dockerfile"># Dockerfile
FROM php:8.3-fpm

# Установить системные зависимости
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Установить PHP расширения
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Установить Redis расширение
RUN pecl install redis && docker-php-ext-enable redis

# Установить Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Рабочая директория
WORKDIR /var/www

# Скопировать файлы проекта
COPY . .

# Установить зависимости
RUN composer install --no-dev --optimize-autoloader

# Права на папки
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000</code></pre>

<h2>docker-compose.yml — полное окружение</h2>
<pre><code class="language-yaml"># docker-compose.yml
version: '3.8'

services:
  # PHP-FPM
  app:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: blog_app
    volumes:
      - .:/var/www          # монтируем наш код
      - /var/www/vendor     # vendor внутри контейнера
    networks:
      - blog_network
    depends_on:
      - db
      - redis

  # Nginx веб-сервер
  nginx:
    image: nginx:alpine
    container_name: blog_nginx
    ports:
      - "8080:80"           # localhost:8080 → контейнер:80
    volumes:
      - .:/var/www
      - ./docker/nginx.conf:/etc/nginx/conf.d/default.conf
    networks:
      - blog_network
    depends_on:
      - app

  # MySQL
  db:
    image: mysql:8.0
    container_name: blog_db
    environment:
      MYSQL_DATABASE: blog
      MYSQL_ROOT_PASSWORD: secret
      MYSQL_USER: blog
      MYSQL_PASSWORD: secret
    ports:
      - "3307:3306"         # чтобы не конфликтовать с локальным MySQL
    volumes:
      - db_data:/var/lib/mysql   # данные сохраняются между перезапусками
    networks:
      - blog_network

  # Redis
  redis:
    image: redis:alpine
    container_name: blog_redis
    ports:
      - "6380:6379"
    networks:
      - blog_network

networks:
  blog_network:
    driver: bridge

volumes:
  db_data:</code></pre>

<h2>Nginx конфигурация для PHP</h2>
<pre><code class="language-nginx"># docker/nginx.conf
server {
    listen 80;
    server_name localhost;
    root /var/www/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass app:9000;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}</code></pre>

<h2>Основные команды Docker</h2>
<pre><code class="language-bash"># Запустить всё (в фоне)
docker-compose up -d

# Остановить
docker-compose down

# Остановить и удалить данные БД
docker-compose down -v

# Посмотреть логи
docker-compose logs -f app
docker-compose logs -f nginx

# Зайти в контейнер (bash)
docker-compose exec app bash

# Выполнить команду в контейнере
docker-compose exec app php artisan migrate
docker-compose exec app php artisan db:seed
docker-compose exec app composer install

# Статус контейнеров
docker-compose ps

# Пересобрать образ после изменения Dockerfile
docker-compose up -d --build app</code></pre>

<h2>.env для Docker</h2>
<pre><code class="language-ini">DB_HOST=db          # имя сервиса из docker-compose, не localhost!
DB_PORT=3306
DB_DATABASE=blog
DB_USERNAME=blog
DB_PASSWORD=secret

REDIS_HOST=redis
REDIS_PORT=6379

CACHE_DRIVER=redis
SESSION_DRIVER=redis</code></pre>

<div class="info-box tip">
    <div class="info-box-title">💡 Три команды для нового разработчика</div>
    <pre style="margin:0;background:transparent;">git clone https://github.com/company/project
cp .env.example .env
docker-compose up -d</pre>
    <p style="margin:8px 0 0;">Проект готов к работе. Без установки PHP, MySQL, Nginx на локальной машине.</p>
</div>

<div class="info-box warn">
    <div class="info-box-title">⚠️ Docker в продакшене</div>
    <p>В реальных проектах Docker в продакшене управляется через <strong>Kubernetes</strong> (k8s) или <strong>Docker Swarm</strong>. Для старта достаточно понимать docker-compose — это фундамент.</p>
</div>
HTML];
