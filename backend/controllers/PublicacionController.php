<?php
// controllers/PublicacionController.php

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../utils/Response.php';

class PublicacionController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $stmt = $this->db->query("SELECT p.*, u.nombre as autor_nombre FROM publicaciones p JOIN users u ON p.autor_id = u.id ORDER BY p.created_at DESC");
        $publicaciones = $stmt->fetchAll();
        Response::json($publicaciones);
    }

    // Other CRUD methods would be here
}
