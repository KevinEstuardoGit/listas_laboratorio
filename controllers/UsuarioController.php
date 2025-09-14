<?php
require_once "models/Usuario.php";

class UsuarioController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
    }

    public function index() {
        $usuarios = $this->usuarioModel->obtenerTodos();

        ob_start();
        require "views/usuarios/index.php";
        $contenido = ob_get_clean();

        require "views/layout.php";
    }

    public function create() {
        ob_start();
        require "views/usuarios/create.php";
        $contenido = ob_get_clean();

        require "views/layout.php";
    }

    public function store($nombre, $email) {
        $this->usuarioModel->crear($nombre, $email);
        header("Location: index.php?controller=usuario&action=index");
        exit;
    }

    public function edit($id) {
        $usuario = $this->usuarioModel->obtenerPorId($id);

        ob_start();
        require "views/usuarios/edit.php";
        $contenido = ob_get_clean();

        require "views/layout.php";
    }

    public function update($id, $nombre, $email) {
        $this->usuarioModel->actualizar($id, $nombre, $email);
        header("Location: index.php?controller=usuario&action=index");
        exit;
    }

    public function delete($id) {
        $usuario = $this->usuarioModel->obtenerPorId($id);

        ob_start();
        require "views/usuarios/delete.php";
        $contenido = ob_get_clean();

        require "views/layout.php";
    }

    public function destroy($id) {
        $this->usuarioModel->eliminar($id);
        header("Location: index.php?controller=usuario&action=index");
        exit;
    }
}
