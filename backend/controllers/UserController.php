<?php
// controllers/UserController.php

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../utils/Response.php';

class UserController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = ($page - 1) * $limit;

        $stmt = $this->db->prepare("SELECT id, nombre, email, rol, created_at FROM users ORDER BY id DESC LIMIT :limit OFFSET :offset");
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $users = $stmt->fetchAll();

        $totalStmt = $this->db->query("SELECT count(*) FROM users");
        $total = $totalStmt->fetchColumn();

        Response::json([
            'data' => $users,
            'meta' => [
                'total' => $total,
                'page' => $page,
                'limit' => $limit,
                'last_page' => ceil($total / $limit)
            ]
        ]);
    }

    public function show($id) {
        $stmt = $this->db->prepare("SELECT id, nombre, email, rol, created_at FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();
        if ($user) {
            Response::json($user);
        } else {
            Response::error('User not found', 404);
        }
    }
    
    // Other CRUD methods (store, update, delete) would be here
}
