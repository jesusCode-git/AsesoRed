<?php
session_start();
require 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Nombre = $_POST["Nombre"];
    $Contrasena = password_hash($_POST["Contrasena"], PASSWORD_DEFAULT);
    $Rol = $_POST["Rol"];

    if ($Rol === "estudiante") {
        $stmt = $conn->prepare("INSERT INTO alumno (Nombre, Contrasena) VALUES (?, ?)");
    } elseif ($Rol === "asesor") {
        $stmt = $conn->prepare("INSERT INTO asesor (Nombre, Contrasena) VALUES (?, ?)");
    } elseif ($Rol === "maestro") {
        $stmt = $conn->prepare("INSERT INTO maestro (Nombre, Contrasena) VALUES (?, ?)");
    }
    elseif ($Rol === "administrador") {
        $stmt = $conn->prepare("INSERT INTO administrador (Nombre, Contrasena) VALUES (?, ?)");
    }
    $stmt->bind_param("ss", $Nombre, $Contrasena);

    if ($stmt->execute()) {
        $mensaje = "Registrado correctamente. <a href='login.php'>Inicia sesión aquí</a>";
    } else {
        $mensaje = "Error: El usuario ya existe o ocurrió otro error.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - AsesoRed</title>
    <style>
        body {
            background-color: #f96302;
            margin: 0;
    font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

  .logo {
            text-align: center;
            margin-bottom: 20px;

        }
        a{
                                    text-decoration:none;

        }
        img {
            width: 250px;
            height:200px;
        }

        h1 {
            font-size: 40px;
            color: white;
            text-shadow: 2px 2px black;
        }

        .form-box {
            background-color: white;
            padding: 30px;

            border-radius: 20px;
            box-shadow: 0px 10px 20px rgba(0,0,0,0.3);
            width: 300px;
        }

        input, select {
            width: 100%;
                                    font-size: 20px;

            margin-bottom: 15px;
            padding: 10px;
            border: none;
            border-radius: 10px;
            background-color: #f2f2f2;
        }

        input[type="submit"] {
            background-color: #f96302;
            color: white;
            padding: 12px 20px;
            border: none;
            width: 100%;
            border-radius: 25px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        

        .link {
            color: white;
            margin-top: 15px;
            font-size: 28px;
            text-shadow: 1px 1px #000;
        }

        .link a {
            color: white;
            font-weight: bold;
            text-decoration: none;
        }

        p {
            margin-top: 10px;
            color: white;
        }
    </style>
</head>
<body>
      <a href="inicioPrincipal.php"> <img src="ImagenesLanding/logo.png" alt="Logo A" class="logo-img"></a>
     <a href="inicioPrincipal.php"><h1>AsesoRed</h1></a>
    <div class="form-box">
        <form method="POST">
            <input type="text" name="Nombre" placeholder="Usuario" required>
            <input type="password" name="Contrasena" placeholder="Contraseña" required>
            <select name="Rol" required>
                <option value="">Tipo de usuario</option>
                <option value="estudiante">Estudiante</option>
                <option value="asesor">Asesor</option>
                <option value="maestro">Maestro</option>
                <option value="administrador">Administrador</option>

            </select>
            <input type="submit" value="Registrarse">
        </form>
    </div>
    <?php if (!empty($mensaje)): ?>
    <div class="link"><?= $mensaje ?></div>
<?php else: ?>
    <div class="link">¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a></div>
<?php endif; ?>

</body>
</html>
