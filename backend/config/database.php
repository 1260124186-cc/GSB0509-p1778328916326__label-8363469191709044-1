<?php
/**
 * 数据库配置文件
 * 
 * 从环境变量读取数据库连接信息
 */

return [
    'host' => getenv('DB_HOST') ?: 'localhost',
    'port' => getenv('DB_PORT') ?: '3306',
    'database' => getenv('DB_DATABASE') ?: 'phpblog',
    'username' => getenv('DB_USERNAME') ?: 'root',
    'password' => getenv('DB_PASSWORD') ?: 'root123',
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
];
