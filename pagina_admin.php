<?php
    include_once "funciones_db.php";
    session_start();

    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../login.php");
        exit();
    }
    */

?>
<!-- Pagina de Bienvenida de admins -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="estilo_admin.css">
    <title>Bienvenido</title>
</head>
<body>
    <header class="titulo">
        <h1>Pagina de inicio</h1>
    </header>
    <main class="cuerpo">
        <div  class="mensaje">
            <p>
                Bienvenido administrador <?=e($_SESSION['datos']['user'])?>, aqui podra hacer diferentes ajustes
                a la encuesta, aplicaciones y administradores, espero que tenga un buen día :D
            </p>
        </div>
    </main>
    <aside class="imagen">
        <img src=<?=e($_SESSION['datos']['img'])?> alt="">
    </aside>
    <footer>
        <nav class="navegacion" aria-label="Navegación principal">
            <ul>
                <li class="list active">
                    <a href="pagina_admin.php" aria-current="page">
                        <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                        <span class="text">Inicio</span>
                    </a>
                </li>
                <li class="list">
                    <a href="catalogo_admin.php">
                        <span class="icon">
                            <ion-icon name="person-outline"></ion-icon>
                        </span>
                        <span class="text">Perfil</span>
                    </a>
                </li>
                <li class="list">
                    <a href="mensaje.html">
                        <span class="icon">
                            <ion-icon name="chatbubble-outline"></ion-icon>
                        </span>
                        <span class="text">Mensaje</span>
                    </a>
                </li>
                <li class="list">
                    <a href="fotos.html">
                        <span class="icon">
                            <ion-icon name="camera-outline"></ion-icon>
                        </span>
                        <span class="text">Fotos</span>
                    </a>
                </li>
                <li class="list"> 
                    <a href="ajustes.html">
                        <span class="icon">
                            <ion-icon name="settings-outline"></ion-icon>
                        </span>
                        <span class="text">Ajustes</span>
                    </a>
                </li>
                 <li class="list">
                    <a href="fos.html">
                        <span class="icon">
                            <ion-icon name="camera-outline"></ion-icon>
                        </span>
                        <span class="text">Fotos</span>
                    </a>
                </li>
                <li class="list"> 
                    <a href="aju.html">
                        <span class="icon">
                            <ion-icon name="settings-outline"></ion-icon>
                        </span>
                        <span class="text">Ajustes</span>
                    </a>
                </li>
                <div class="indicador" aria-hidden="true"></div>
            </ul>
        </nav>
    </footer>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script src="script.js"></script>
</body>
</html>