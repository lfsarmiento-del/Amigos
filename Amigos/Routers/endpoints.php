<?php

require_once __DIR__ . '/../app/Amigos/Controllers/AmigosController.php';

$controller = new AmigosController();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($uri == "/amigos" && $method == "GET") {
    $controller->getAll();
}

if ($uri == "/amigo" && $method == "POST") {
    $controller->create();
}

if (preg_match("/\/amigo\/(\d+)/", $uri, $matches)) {
    $id = $matches[1];

    if ($method == "GET") $controller->get($id);
    if ($method == "PUT") $controller->update($id);
    if ($method == "DELETE") $controller->delete($id);
}