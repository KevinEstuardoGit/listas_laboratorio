<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

require_once "bd.php";
$db = new DB();
$conn = $db->conectar();

$method = $_SERVER['REQUEST_METHOD'];

// Obtener datos del request (JSON)
$data = json_decode(file_get_contents("php://input"));

switch ($method) {
    case "GET":
        $sql = $conn->prepare("SELECT * FROM usuarios");
        $sql->execute();
        echo json_encode($sql->fetchAll(PDO::FETCH_ASSOC));
        break;

    case "POST":
        $sql = $conn->prepare("INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)");
        $sql->bindParam(":nombre", $data->nombre);
        $sql->bindParam(":email", $data->email);
        if ($sql->execute()) {
            echo json_encode(["mensaje" => "Usuario creado"]);
        } else {
            echo json_encode(["mensaje" => "Error al crear usuario"]);
        }
        break;

    case "PUT":
        $sql = $conn->prepare("UPDATE usuarios SET nombre=:nombre, email=:email WHERE id=:id");
        $sql->bindParam(":id", $data->id);
        $sql->bindParam(":nombre", $data->nombre);
        $sql->bindParam(":email", $data->email);
        if ($sql->execute()) {
            echo json_encode(["mensaje" => "Usuario actualizado"]);
        } else {
            echo json_encode(["mensaje" => "Error al actualizar usuario"]);
        }
        break;

    case "DELETE":
        $sql = $conn->prepare("DELETE FROM usuarios WHERE id=:id");
        $sql->bindParam(":id", $data->id);
        if ($sql->execute()) {
            echo json_encode(["mensaje" => "Usuario eliminado"]);
        } else {
            echo json_encode(["mensaje" => "Error al eliminar usuario"]);
        }
        break;
}
