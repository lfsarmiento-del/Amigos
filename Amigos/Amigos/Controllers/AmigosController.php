<?php
require_once __DIR__ . '/../Repositories/AmigosRepository.php';

class AmigosController {

    private $repo;

    public function __construct() {
        $this->repo = new AmigosRepository();
    }

    public function getAll() {
        echo json_encode($this->repo->getAll());
    }

    public function get($id) {
        echo json_encode($this->repo->getById($id));
    }

    public function create() {
        $data = json_decode(file_get_contents("php://input"), true);
        $this->repo->create($data);
        echo json_encode(["mensaje" => "Amigo creado"]);
    }

    public function update($id) {
        $data = json_decode(file_get_contents("php://input"), true);
        $this->repo->update($id, $data);
        echo json_encode(["mensaje" => "Amigo actualizado"]);
    }

    public function delete($id) {
        $this->repo->delete($id);
        echo json_encode(["mensaje" => "Amigo eliminado"]);
    }
}