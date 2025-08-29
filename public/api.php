<?php
session_start();
header("Content-Type: application/json");

// Inicializar datos en sesión si aún no existen
if (!isset($_SESSION['data'])) {
    $_SESSION['data'] = [];
}

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        // Retorna todos los datos almacenados
        echo json_encode($_SESSION['data']);
        break;
    case 'POST':
        // Agrega una nueva fila
        $input = json_decode(file_get_contents('php://input'), true);
        $_SESSION['data'][] = $input;
        echo json_encode(["status" => "success"]);
        break;
    case 'PUT':
        // Actualiza una fila existente (se envía el índice por parámetro "id")
        if(isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $input = json_decode(file_get_contents('php://input'), true);
            if(isset($_SESSION['data'][$id])) {
                $_SESSION['data'][$id] = $input;
                echo json_encode(["status" => "success"]);
            } else {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Fila no encontrada"]);
            }
        }
        break;
    case 'DELETE':
        // Elimina una fila existente (se envía el índice por parámetro "id")
        if(isset($_GET['id'])) {
            $id = intval($_GET['id']);
            if(isset($_SESSION['data'][$id])) {
                array_splice($_SESSION['data'], $id, 1);
                echo json_encode(["status" => "success"]);
            } else {
                http_response_code(404);
                echo json_encode(["status" => "error", "message" => "Fila no encontrada"]);
            }
        }
        break;
    default:
        http_response_code(405);
        echo json_encode(["status" => "error", "message" => "Método no permitido"]);
        break;
}
?>
