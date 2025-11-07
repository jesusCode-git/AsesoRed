<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>AsesoRed</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include "Views/modules/navegacion.php"; ?>

    <div class="container">
        <?php
        require_once "Controllers/controller.php";
        $mvc = new MvcController();

        if (isset($_GET["action"])) {
            $mvc->enlacesPaginasController();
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
