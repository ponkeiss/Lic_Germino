<?php
    require_once "crud.php";
    require_once "funciones_db.php";
    session_start();
    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }
    */
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])){
        $user=strval($_POST['user']);
        $conta=strval($_POST['contra']);

        $ex=agregar_admin($user, $conta);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_pdandmin.css">
    <title>Crud</title>
</head>
<body>
    <header class="titulo">
        <h1>CRUD</h1>
        <nav class="menu_crud">
            <li>
                <a href="agregar_admins.php">Registrar administradores</a>
                <a href="eliminar_admin.php">Eliminar administradores</a>
                <a href="modificar_admin.php">Modicar administrador</a>
                <a href="agregar_app.php">Agregar aplicaciones</a>
                <a href="eliminar_app.php">Eliminar aplicaciones</a>
                <a href="modificar_app.php">Modicar aplicacion</a>
            </li>
        </nav>
    </header>
    <main class="cuerpo">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="formulario">
                <label for="user">Ingrese un usuario:</label>
                <input type="text" name="user" id="user" required>
                <br><br>
                <label for="contra">Ingrese la contraseña:</label>
                <input type="text" name="contra" id="contra" required>
                <br><br>
                <label for="img">Ingrse una imagen(opcional):</label>
                <input type="file" name="img" id="img" accept="image/jpeg, image/png, image/webp, image/jpg, image/gif">
                <br>
            </div>
            <div class="boton">
                <button type="submit" name="registrar">Registrar</button>
            </div>
            <?php
                if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])){
                    if($ex==true){
                        echo "<p>Se registro correctamente</p>";
                    }elseif($ex==false){
                        echo "<p>No se pudo registrar</p>";
                    }
                }
            ?>
        </form>
    </main>
    <footer>
            <a href="menu_html.php">
                <button type="submit" name="regresar">Regresar</button>
            </a>
    </footer>
</body>
</html>