<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Inicio Administrador - AsesoRed</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
.logo, a{
            text-decoration: none;
                        border: none;

}


        html, body {
            width: 100%;
            height: 100%;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            background-color: #0f0f0f;
        }

        .container {
            width: 100%;
            height: 100%;
            background-color: #f96302;
            padding: 30px 60px;
            display: flex;
            flex-direction: column;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            border-radius: 15px;
            padding: 20px 25px;
        }

        .top-bar .logo {
            font-weight: bold;
            font-size: 300%;
            color: black;
        }

        .top-bar .role {
            font-weight: bold;
            font-size: 300%;
        }

        .top-bar .user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 200%;
        }

        h1 {
            text-align: center;
            color: white;
            font-size: 32px;
            margin: 35px 0;
            text-shadow: 1px 1px #000;
        }

        .grid {
            display: flex;
            flex-direction: column;
            gap: 40px;
            margin-top: 35px ;

            justify-content: center;
            align-items: center;
        }

        .row {
            display: flex;
            gap: 40px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .item {
            background-color: white;
            border-radius: 20px;
            padding: 25px 15px;
            text-align: center;
            width: 260px;
            height: 260px;
            transition: 0.3s;
            box-shadow: 0 3px 6px rgba(0,0,0,0.3);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .item:hover {
            transform: scale(1.05);
            cursor: pointer;
        }

        .item img {
            width: 120px;
            height: 120px;
            margin-bottom: 10px;
        }

.imagenusuario{
      width: 60px;
            height: 60px;
}

        .item p {
            font-weight: bold;
            font-size: 25px;
            margin: 0;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px;
            }

            .top-bar {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }

            .row {
                flex-direction: column;
                align-items: center;
            }

            .item {
                width: 100%;
                max-width: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="top-bar">
            <?php
session_start();

// Verifica si el usuario ha iniciado sesión
if (!isset($_SESSION["user_id"])) {
    // Si no, redirige al login
    header("Location: login.php");
    exit;
}
?>
           <a href="logout.php"> <div class="logo">← AsesoRed</div></a>
            <div class="role">ADMINISTRADOR</div>
            <div class="user">
                <span>JESUS AURA</span>
                <img src="iconos/usuario.jpg" alt="Usuario" width="25" class= "imagenusuario">
            </div>
        </div>

        <h1>Bienvenid@ NOMBRE DE USUARIO</h1>

        <div class="grid">
            <div class="row">
                <div class="item">
                    <a href="Administrador/Estudiantes/index.php"><img src="iconos/alumnos.jpg" alt="Alumnos"></a>
                    <p>Alumnos</p>
                </div>
                <div class="item">
                    <img src="iconos/materias.jpg" alt="Materias">
                    <p>Materias</p>
                </div>
                <div class="item">
                    <img src="iconos/grupos-de-estudio.jpg" alt="Grupos de Estudio">
                    <p>Grupos de Estudio</p>
                </div>
                <div class="item">
                    <img src="iconos/maestros.jpg" alt="Maestros">
                    <p>Maestros</p>
                </div>
            </div>

            <div class="row">
                <div class="item">
                    <img src="iconos/horarios.jpg" alt="Horarios">
                    <p>Horarios</p>
                </div>
                <div class="item">
                    <img src="iconos/asesores.jpg" alt="Asesores">
                    <p>Asesores</p>
                </div>
                <div class="item">
                    <img src="iconos/citas.jpg" alt="Citas">
                    <p>Citas</p>
                </div>
                
            </div>
        </div>
    </div>
</body>
</html>
