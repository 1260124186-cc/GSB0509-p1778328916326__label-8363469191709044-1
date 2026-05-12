<?php
/**
 * 前台数据库配置
 */

return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_DATABASE') ?: 'phpblog',
    'username' => getenv('DB_USERNAME') ?: 'blog_user',
    'password' => getenv('DB_PASSWORD') ?: 'blog_pass',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
];
