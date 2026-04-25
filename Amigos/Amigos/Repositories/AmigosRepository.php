<?php
require_once __DIR__ . '/../../../config/database.php';

class AmigosRepository {

    private $conn;

    public function __construct() {
        $this->conn = Database::connect();
    }

    public function getAll() {
        $sql = "SELECT * FROM amigos";
        return $this->conn->query($sql)->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id) {
        $sql = "SELECT * FROM amigos WHERE id = $id";
        return $this->conn->query($sql)->fetch_assoc();
    }

    public function create($data) {
        $sql = "INSERT INTO amigos (nombre, apodo, telefono, email)
                VALUES ('{$data['nombre']}', '{$data['apodo']}', '{$data['telefono']}', '{$data['email']}')";
        return $this->conn->query($sql);
    }

    public function update($id, $data) {
        $sql = "UPDATE amigos SET 
                nombre='{$data['nombre']}',
                apodo='{$data['apodo']}',
                telefono='{$data['telefono']}',
                email='{$data['email']}'
                WHERE id=$id";
        return $this->conn->query($sql);
    }

    public function delete($id) {
        $sql = "DELETE FROM amigos WHERE id=$id";
        return $this->conn->query($sql);
    }
}