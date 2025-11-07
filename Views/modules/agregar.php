<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["agregar"])) {
    
    header("Location: usuarios.basedatos.php");
    exit();
}
?>

<h2>Agregar Usuario</h2>
<form method="POST">
    <input type="text" name="nombre" placeholder="Nombre" required>
    <input type="email" name="correo" placeholder="Correo" required>
    <input type="submit" name="agregar" value="Agregar">
</form>
