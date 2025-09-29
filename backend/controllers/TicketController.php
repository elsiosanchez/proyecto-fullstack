<?php
// controllers/TicketController.php

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../utils/Response.php';

class TicketController {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index() {
        $stmt = $this->db->query("SELECT t.*, u.nombre as usuario_nombre FROM tickets t JOIN users u ON t.usuario_id = u.id ORDER BY t.created_at DESC");
        $tickets = $stmt->fetchAll();
        Response::json($tickets);
    }

    // Other CRUD methods would be here
}
