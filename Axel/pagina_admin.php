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
        (menu)
    </footer>
</body>
</html>