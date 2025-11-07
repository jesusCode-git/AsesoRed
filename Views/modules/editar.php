<h2>Editar Administrador</h2>

<?php
require_once "ADMIN/AdminController.php";

$controller = new MvcController();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["actualizar"])) {
    $controller->actualizarUsuarioController();
}

$usuario = $controller->editarUsuarioController();
?>

<form method="POST">
    <input type="hidden" name="id" value="<?php echo $usuario['ID']; ?>">

    <label>Nombre:</label>
    <input type="text" name="nombre" value="<?php echo $usuario['Nombre']; ?>" required>

    <label>Apellido:</label>
    <input type="text" name="apellido" value="<?php echo $usuario['Apellido']; ?>" required>

    <label>Correo:</label>
    <input type="email" name="correo" value="<?php echo $usuario['Correo']; ?>" required>

    <input type="submit" name="actualizar" value="Actualizar">
</form>
