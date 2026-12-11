<?php
    include_once "funciones_db.php";
    session_start();

    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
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
    <link rel="stylesheet" href="style_pdandmin.css">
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
                            <ion-icon name="help-outline"></ion-icon>
                        </span>
                        <span class="text">Catalogo de preguntas</span>
                    </a>
                </li>
                <li class="list">
                    <a href="agregar_admins.php">
                        <span class="icon">
                            <ion-icon name="cloud-upload-outline"></ion-icon>
                        </span>
                        <span class="text">CRUD</span>
                    </a>
                </li>
                <li class="list">
                    <a href="../andi/reportes_admin.php">
                        <span class="icon">
                            <ion-icon name="document-text-outline"></ion-icon>
                        </span>
                        <span class="text">Reportes</span>
                    </a>
                </li>
                <li class="list logout"> 
                    <a href="../dani/cerrar.php">
                        <span class="icon">
                            <ion-icon name="log-out-outline"></ion-icon>
                        </span>
                        <span class="text">Cerrar sesion</span>
                    </a>
                </li>
                <div class="indicador" aria-hidden="true"></div>
            </ul>
        </nav>
        <p>Proyecto final - Quinto semestre</p>
    </footer>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <script src="script.js"></script>
</body>
</html>