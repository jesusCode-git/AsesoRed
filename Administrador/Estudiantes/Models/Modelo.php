<?php
class Conexion {
    public static function conectar() {
        return new PDO("mysql:host=localhost;dbname=Asesored", "root", "");
    }
}

class Datos {
    public static function verUsuariosModel($tabla) {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public static function agregarUsuarioModel($datos, $tabla) {
        $stmt = Conexion::conectar()->prepare("INSERT INTO $tabla (Nombre, Correo) VALUES (:Nombre, :Correo)");
        $stmt->bindParam(":Nombre", $datos["Nombre"]);
        $stmt->bindParam(":Correo", $datos["Correo"]);
        $stmt->execute();
    }

    public static function editarUsuarioModel($id, $tabla) {
        $stmt = Conexion::conectar()->prepare("SELECT * FROM $tabla WHERE ID = :ID");
        $stmt->bindParam(":ID", $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public static function actualizarUsuarioModel($datos, $tabla) {
        $stmt = Conexion::conectar()->prepare("UPDATE $tabla SET Nombre = :Nombre, Correo = :Correo WHERE ID = :ID");
        $stmt->bindParam(":Nombre", $datos["Nombre"]);
        $stmt->bindParam(":Correo", $datos["Correo"]);
        $stmt->bindParam(":ID", $datos["ID"]);
        $stmt->execute();
    }

    public static function eliminarUsuarioModel($id, $tabla) {
        $stmt = Conexion::conectar()->prepare("DELETE FROM $tabla WHERE ID = :ID");
        $stmt->bindParam(":ID", $id);
        $stmt->execute();
    }
}
?>