<?php
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'usuario';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

require_once "controllers/UsuarioController.php";

$usuarioController = new UsuarioController();

switch ($action) {
    case "index": $usuarioController->index(); break;
    case "create": $usuarioController->create(); break;
    case "store": $usuarioController->store($_POST['nombre'], $_POST['email']); break;
    case "edit": $usuarioController->edit($_GET['id']); break;
    case "update": $usuarioController->update($_POST['id'], $_POST['nombre'], $_POST['email']); break;
    case "delete": $usuarioController->delete($_GET['id']); break;
    case "destroy": $usuarioController->destroy($_POST['id']); break;
    default: echo "Acción no válida";
}
