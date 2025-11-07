<?php
class Conexion {
    public static function conectar() {
        return new PDO("mysql:host=localhost;dbname=asesored", "root", "");
    }
}

class Datos {
    public static function verUsuariosModel($tabla) {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function agregarUsuarioModel($datos, $tabla) {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (nombre, correo) VALUES (:nombre, :correo)");
        $stmt->bindParam(":nombre", $datos["nombre"]);
        $stmt->bindParam(":correo", $datos["correo"]);
        $stmt->execute();
    }

    public static function editarUsuarioModel($id, $tabla) {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function actualizarUsuarioModel($datos, $tabla) {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET nombre = :nombre, correo = :correo WHERE id = :id");
        $stmt->bindParam(":nombre", $datos["nombre"]);
        $stmt->bindParam(":correo", $datos["correo"]);
        $stmt->bindParam(":id", $datos["id"]);
        $stmt->execute();
    }

    public static function eliminarUsuarioModel($id, $tabla) {
        $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE id = :id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
    }
}
?>