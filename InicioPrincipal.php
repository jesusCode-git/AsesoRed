
    <link rel="stylesheet" href="styles.css">

<header class="fontnav">
        <div class="logo">AsesoRed</div>
        <nav>
            <a href="index.php?action=inicio">NUESTRA MISIÓN</a>
            <a href="index.php?action=asesores">ASESORES</a>
            <a href="index.php?action=maestros">MAESTROS</a>
            <a href="index.php?action=contactenos">CONTÁCTANOS</a>
        </nav>
        
</header>

<style>.fontnav{
            font-size: xx-large;

}</style>



<div class="inicio-container">
    <div class="inicio-overlay"></div>

    <div class="inicio-header">
        <div class="botones-derecha">
            <a href="registro.php" class="btn-top">REGISTRARSE</a>
            <span>|</span>
            <a href="login.php" class="btn-top">INICIAR SESIÓN</a>
        </div>
    </div>

    <div class="inicio-texto">
        <h1>ÚNETE A LA RED DE ASESORÍAS DEL IEST ANÁHUAC.</h1>
        <p>¿Encuentras complicaciones en alguna materia? Cuenta con nosotros, todas nuestras asesorías son impartidas por alumnos como tú, de manera gratuita. ¡Estamos aquí para apoyarte!</p>
    </div>

</div>

<STYle>.inicio-container {
        border: 5px solid black;

    position: relative;
    width: 100%;
    height: calc(100vh - 107px);
    background: url('ImagenesLanding/inicio.jpg') no-repeat center center/cover;
    color: white;
    font-family: Arial, sans-serif;
    overflow: hidden;
}

.inicio-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.7);
    z-index: 1;
}

.inicio-header {
    position: absolute;
    background-color: white;
    padding:30px;
    right: 10px;
    top:-10px;
    z-index: 2;
    border-radius:10px;
}

.botones-derecha {
    display: flex;
    align-items: center;
    gap: 10px;
}

.btn-top {
    background-color: white;
    color: black;
    padding: 6px 14px;
    border: 2px solid black;
    border-radius: 4px;
    text-decoration: none;
    font-weight: bold;
    font-size: 18px;
}

.inicio-texto {
    position: absolute;
    top: 50%;
    left: 100px;
    transform: translateY(-50%);
    z-index: 2;
    max-width: 70%;
}

.inicio-texto h1 {
    font-size: 56px;
    font-weight: bold;
    margin-bottom: 20px;
    
    color: white;
}

.inicio-texto p {
    font-size: 18px;
    line-height: 1.5;
    color: white;
}

.logo-inferior {
    position: absolute;
    bottom: 20px;
    right: 20px;
    width: 60px;
    z-index: 2;
}
</STYle>