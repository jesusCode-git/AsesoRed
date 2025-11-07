<?php
class MvcController {
    public function enlacesPaginasController() {
        if(isset($_GET['action'])) {
            $enlaces = $_GET['action'];
        } else {
            $enlaces = "inicio";
        }
        include "Views/modules/".$enlaces.".php";
    }

    public function vistaUsuariosController() {
        $datos = Datos::verUsuariosModel("alumno");
        foreach ($datos as $row) {
            echo "<tr>
                <td>{$row['ID']}</td>
                <td>{$row['Nombre']}</td>
                <td>{$row['Correo']}</td>
                <td><a href='index.php?action=editar&ID={$row['ID']}'>Editar</a> | <a href='index.php?action=eliminar&ID={$row['ID']}'>Eliminar</a></td>
            </tr>";
        }
    }

    public function agregarUsuarioController() {
        if(isset($_POST['Nombre']) && isset($_POST['Correo'])) {
            $datos = ["Nombre" => $_POST['Nombre'], "Correo" => $_POST['Correo']];
            Datos::agregarUsuarioModel($datos, "alumno");
            header("Location: index.php?action=usuarios");
        }
    }

    public function editarUsuarioController() {
        if(isset($_GET['ID'])) {
            $id = $_GET['ID'];
            return Datos::editarUsuarioModel($id, "alumno");
        }
    }

    public function actualizarUsuarioController() {
        if(isset($_POST['ID'])) {
            $datos = ["ID" => $_POST['ID'], "Nombre" => $_POST['Nombre'], "Correo" => $_POST['Correo']];
            Datos::actualizarUsuarioModel($datos, "alumno");
            header("Location: index.php?action=usuarios");
        }
    }

    public function eliminarUsuarioController() {
        if(isset($_GET['ID'])) {
            $id = $_GET['ID'];
            Datos::eliminarUsuarioModel($id, "alumno");
            header("Location: index.php?action=usuarios");
        }
    }
}
?>