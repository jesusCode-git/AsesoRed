<h2>Editar Usuario</h2>
<form method="POST">
    <input type="ID" name="ID" value="<?php echo $usuario['ID']; ?>">
    <input type="Nombre" name="Nombre" value="<?php echo $usuario['Nombre']; ?>" required>
    <input type="Correo" name="Correo" value="<?php echo $usuario['Correo']; ?>" required>
    <input type="submit" name="actualizar" value="Actualizar">
</form>