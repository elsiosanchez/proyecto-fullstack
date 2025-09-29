<?php
// controllers/AuthController.php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../utils/Response.php';
require_once __DIR__ . '/../utils/Validator.php';

use Firebase\JWT\JWT;

class AuthController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function login() {
        $data = json_decode(file_get_contents('php://input'), true);

        $errors = Validator::validate($data, [
            'email' => 'required|email',
            'password' => 'required|min:8',
        ]);

        if (!empty($errors)) {
            Response::error('Validation failed', 422, ['errors' => $errors]);
        }

        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $data['email']]);
        $user = $stmt->fetch();

        if ($user && password_verify($data['password'], $user['password'])) {
            $config = require __DIR__ . '/../config/database.php';
            $secretKey = $config['jwt_secret'];
            $issuer_claim = "localhost";
            $audience_claim = "localhost";
            $issuedat_claim = time();
            $notbefore_claim = $issuedat_claim;
            $expire_claim = $issuedat_claim + 3600; // 1 hour

            $token = [
                "iss" => $issuer_claim,
                "aud" => $audience_claim,
                "iat" => $issuedat_claim,
                "nbf" => $notbefore_claim,
                "exp" => $expire_claim,
                "data" => [
                    "id" => $user['id'],
                    "nombre" => $user['nombre'],
                    "email" => $user['email'],
                    "rol" => $user['rol'],
                ]
            ];

            $jwt = JWT::encode($token, $secretKey, 'HS256');
            Response::json(['token' => $jwt]);
        } else {
            Response::error('Invalid credentials', 401);
        }
    }

    public function register() {
        // Implementation for user registration
        Response::json(['message' => 'Register endpoint not implemented yet']);
    }

    public function me() {
        // Requires AuthMiddleware
        // This is just a placeholder
        Response::json(['message' => 'Me endpoint not implemented yet']);
    }
}
