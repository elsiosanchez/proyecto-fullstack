<?php
// middleware/AuthMiddleware.php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../utils/Response.php';

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthMiddleware {
    public static function handle() {
        $headers = getallheaders();
        if (!isset($headers['Authorization'])) {
            Response::error('Authorization header not found', 401);
        }

        $authHeader = $headers['Authorization'];
        list($jwt) = sscanf($authHeader, 'Bearer %s');

        if (!$jwt) {
            Response::error('JWT not found', 401);
        }

        try {
            $config = require __DIR__ . '/../config/database.php';
            $secretKey = $config['jwt_secret'];
            $decoded = JWT::decode($jwt, new Key($secretKey, 'HS256'));
            // You can attach the user to the request here if needed
            // For example: $GLOBALS['user'] = $decoded->data;
        } catch (Exception $e) {
            Response::error('Invalid token: ' . $e->getMessage(), 401);
        }
    }
}
