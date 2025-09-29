<?php
// config/database.php

return [
    'driver' => getenv('DB_CONNECTION') ?: 'mysql',

    'mysql' => [
        'host' => getenv('DB_HOST_MYSQL') ?: 'db_mysql',
        'port' => getenv('DB_PORT_MYSQL') ?: '3306',
        'database' => getenv('DB_DATABASE_MYSQL') ?: 'fullstack_db',
        'username' => getenv('DB_USERNAME_MYSQL') ?: 'user',
        'password' => getenv('DB_PASSWORD_MYSQL') ?: 'password',
        'charset' => 'utf8mb4',
    ],

    'postgres' => [
        'host' => getenv('DB_HOST_POSTGRES') ?: 'db_postgres',
        'port' => getenv('DB_PORT_POSTGRES') ?: '5432',
        'database' => getenv('DB_DATABASE_POSTGRES') ?: 'fullstack_db',
        'username' => getenv('DB_USERNAME_POSTGRES') ?: 'user',
        'password' => getenv('DB_PASSWORD_POSTGRES') ?: 'password',
        'charset' => 'utf8',
    ],

    'jwt_secret' => getenv('JWT_SECRET') ?: 'super-secret-key-change-me',
];
