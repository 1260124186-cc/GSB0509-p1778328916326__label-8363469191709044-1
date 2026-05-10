# 使用 PHP 8.1-FPM 作为基础镜像
FROM php:8.1-fpm-alpine

# 安装必要的扩展
RUN docker-php-ext-install pdo pdo_mysql mysqli

# 安装 Nginx
RUN apk add --no-cache nginx

# 创建工作目录
WORKDIR /var/www/html

# 复制 Nginx 配置
COPY nginx.conf /etc/nginx/http.d/default.conf

# 复制 PHP 代码
COPY . /var/www/html

# 设置权限
RUN chown -R www-data:www-data /var/www/html

# 创建 Nginx PID 目录
RUN mkdir -p /run/nginx

# 暴露端口
EXPOSE 80

# 启动脚本
CMD sh -c "php-fpm -D && nginx -g 'daemon off;'"
