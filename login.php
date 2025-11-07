<?php
session_start();
require 'conexion.php';

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Nombre = $_POST["Nombre"];
    $Contrasena = $_POST["Contrasena"];

    $roles = ["alumno" => "estudiante", "asesor" => "asesor", "maestro" => "maestro", "administrador" => "administrador"];

    foreach ($roles as $tabla => $rol) {
        $stmt = $conn->prepare("SELECT id, Contrasena FROM $tabla WHERE Nombre = ?");
        $stmt->bind_param("s", $Nombre);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($id, $hash);
            $stmt->fetch();

            if (password_verify($Contrasena, $hash)) {
                $_SESSION["user_id"] = $id;
                $_SESSION["username"] = $Nombre;
                $_SESSION["Rol"] = $rol;

                if ($rol === "estudiante") {
                    header("Location: loginTemporal.php");
                } elseif ($rol === "asesor") {
                    header("Location: loginTemporal.php");
                } elseif ($rol === "maestro") {
                    header("Location: loginTemporal.php");
                } elseif ($rol === "administrador") {
                    header("Location: administrador.php");
                }
                exit;
            } else {
                $mensaje = "Contraseña incorrecta.";
            }
        }
        $stmt->close();
    }

    if (!$mensaje) {
        $mensaje = "Usuario no encontrado.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login - AsesoRed</title>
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

        a {
            text-decoration: none;
        }

        img {
            width: 250px;
            height: 200px;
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

        input {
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
            <input type="submit" value="Iniciar sesión">
        </form>
    </div>
    <div class="link">¿No tienes cuenta? <a href="registro.php">Regístrate aquí</a></div>
    <p><?= $mensaje ?></p>
</body>
</html>
