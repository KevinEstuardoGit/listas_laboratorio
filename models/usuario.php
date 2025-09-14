<?php
require_once "config/db.php";

class Usuario {
    private $conn;

    public function __construct() {
        $db = new DB();
        $this->conn = $db->conectar();
    }

    public function obtenerTodos() {
        $sql = $this->conn->prepare("SELECT * FROM usuarios");
        $sql->execute();
        return $sql->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId($id) {
        $sql = $this->conn->prepare("SELECT * FROM usuarios WHERE id=:id");
        $sql->bindParam(":id", $id);
        $sql->execute();
        return $sql->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($nombre, $email) {
        $sql = $this->conn->prepare("INSERT INTO usuarios (nombre, email) VALUES (:nombre, :email)");
        $sql->bindParam(":nombre", $nombre);
        $sql->bindParam(":email", $email);
        return $sql->execute();
    }

    public function actualizar($id, $nombre, $email) {
        $sql = $this->conn->prepare("UPDATE usuarios SET nombre=:nombre, email=:email WHERE id=:id");
        $sql->bindParam(":id", $id);
        $sql->bindParam(":nombre", $nombre);
        $sql->bindParam(":email", $email);
        return $sql->execute();
    }

    public function eliminar($id) {
        $sql = $this->conn->prepare("DELETE FROM usuarios WHERE id=:id");
        $sql->bindParam(":id", $id);
        return $sql->execute();
    }
}
