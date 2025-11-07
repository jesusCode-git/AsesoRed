<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proyecto MVC con CRUD</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "Views/modules/navegacion.php"; ?>
    <div class="container">
        <?php
        require_once "Controllers/controller.php";
        $mvc = new MvcController();

        if (isset($_GET["action"])) {
            if ($_GET["action"] == "usuarios") {
                include "Views/modules/usuarios.php";
            } elseif ($_GET["action"] == "agregar") {
                include "Views/modules/agregar.php";
            } elseif ($_GET["action"] == "editar") {
                $usuario = $mvc->editarUsuarioController();
                include "Views/modules/editar.php";
            } elseif ($_GET["action"] == "eliminar") {
                $mvc->eliminarUsuarioController();
            } else {
                $mvc->enlacesPaginasController();
            }
        } else {
            $mvc->enlacesPaginasController();
        }

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            if (isset($_POST["agregar"])) {
                $mvc->agregarUsuarioController();
            } elseif (isset($_POST["actualizar"])) {
                $mvc->actualizarUsuarioController();
            }
        }
        ?>
    </div>
</body>
</html>