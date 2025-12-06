#!/bin/bash

# 安装 PHP 依赖
composer install --no-dev --optimize-autoloader

# 安装前端依赖
npm install

# 构建前端资源
npm run build

# 创建 SQLite 数据库文件
touch database/database.sqlite

# 运行数据库迁移
php artisan migrate --force --seed

# 优化配置
php artisan config:cache
php artisan route:cache
php artisan view:cache

# 创建存储链接
php artisan storage:link
