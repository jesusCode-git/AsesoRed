<div class="container">
        <div class="top-bar">
            <?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
           <a href="logout.php"> <div class="logo">← AsesoRed</div></a>
            <div class="role">ADMINISTRADOR</div>
            <div class="user">
                <span>Jesus Hoyos</span>
                <img src="../../../AsesoRed/iconos/usuario.jpg" alt="Usuario" width="25" class= "imagenusuario">
            </div>
        </div>
<DIV class="contenedor">

<h2 class="ListaUsuarios">Lista de Usuarios</h2>
<a href="index.php?action=agregar" class="agregarUsuario">Agregar Usuario</a>
<table border="1" cellpadding="10" class="grid">
<tr><th>ID</th><th>Nombre</th><th>Email</th><th>Acciones</th></tr>
<?php 
$mvc = new MvcController();
$mvc->vistaUsuariosController();
?>
</table>


</DIV>
<style>
.agregarUsuario{
    margin-top:10px;
    margin-bottom:10px;

    background-color: white;
    padding: 5px 5px;
    border: 5px solid black;S
}
.contenedor{
    display: flex;
            flex-direction: column;
            align-items: center;
}
.listausuarios{
            font-size: 220%;
            margin-top:10px;
}


    * {
            margin: 0;
            box-sizing: border-box;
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
            font-size: 220%;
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
            font-size: 180%;
        }

        h1 {
            text-align: center;
            color: white;
            font-size: 32px;
            margin: 35px 0;
            text-shadow: 1px 1px #000;
        }
.grid{
    background-color: white;
}


.imagenusuario{
      width: 60px;
            height: 60px;
}



        </style>