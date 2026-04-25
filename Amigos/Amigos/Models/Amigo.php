<?php

class Amigo {
    public $id;
    public $nombre;
    public $apodo;
    public $telefono;
    public $email;

    public function __construct($data) {
        $this->id = $data['id'] ?? null;
        $this->nombre = $data['nombre'];
        $this->apodo = $data['apodo'] ?? null;
        $this->telefono = $data['telefono'];
        $this->email = $data['email'] ?? null;
    }
}