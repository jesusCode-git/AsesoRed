<?php
class MvcController {
    public function enlacesPaginasController() {
        if(isset($_GET['action'])) {
            $enlaces = $_GET['action'];
        } else {
            $enlaces = "inicio";
        }
        include "views/modules/".$enlaces.".php";
    }

    public function vistaUsuariosController() {
        $datos = Datos::verUsuariosModel("usuarios");
        foreach ($datos as $row) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['email']}</td>
                <td><a href='usuario.basedatos.php?action=editar&id={$row['id']}'>Editar</a> | <a href='usuario.basedatos.php?action=eliminar&id={$row['id']}'>Eliminar</a></td>
            </tr>";
        }
    }

    public function agregarUsuarioController() {
        if(isset($_POST['nombre']) && isset($_POST['email'])) {
            $datos = ["nombre" => $_POST['nombre'], "email" => $_POST['email']];
            Datos::agregarUsuarioModel($datos, "usuarios");
            header("Location: usuario.basedatos?action=usuarios");
        }
    }

    public function editarUsuarioController() {
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            return Datos::editarUsuarioModel($id, "usuarios");
        }
    }

    public function actualizarUsuarioController() {
        if(isset($_POST['id'])) {
            $datos = ["id" => $_POST['id'], "nombre" => $_POST['nombre'], "email" => $_POST['email']];
            Datos::actualizarUsuarioModel($datos, "usuarios");
            header("Location: usuario.basedatos.php?action=usuarios");
        }
    }

    public function eliminarUsuarioController() {
        if(isset($_GET['id'])) {
            $id = $_GET['id'];
            Datos::eliminarUsuarioModel($id, "usuarios");
            header("Location: usuario.basedatos.php?action=usuarios");
        }
    }
}
?>