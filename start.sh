#!/bin/bash

# 确保数据库文件存在
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
    php artisan migrate --force --seed
fi

# 启动服务器
php artisan serve --host=0.0.0.0 --port=$PORT
