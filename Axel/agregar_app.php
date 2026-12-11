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
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])){
        $app=strval($_POST['app']);
        $pro=strval($_POST['pro']);
        $des=strval($_POST['des']);

        $ex=agregar_app($app, $pro, $des);
    }
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['activar'])){
        $app2=strval($_POST['app2']);

        $ex2=activar_app($app2);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_pdandmin.css">
    <title>Registros de apps</title>
</head>
<body>
    <header class="titulo">
        <h1>Agregar aplicaciones</h1>
        <div class="menu_crud">
            <li>
                <a href="agregar_admins.php">Registrar administradores</a>
                <a href="eliminar_admin.php">Eliminar administradores</a>
                <a href="modificar_admin.php">Modicar administrador</a>
                <a href="agregar_app.php">Agregar aplicaciones</a>
                <a href="eliminar_app.php">Eliminar aplicaciones</a>
                <a href="modificar_app.php">Modicar aplicacion</a>
            </li>
        </div>
    </header>
    <main class="cuerpo">
        <form method="POST" action="">
            <div class="formulario">
                <label for="app">Ingrese el nombre de la aplicacion:</label>
                <input type="text" name="app" id="app" required>
                <br>
                <label for="des">Agrega un descripcion(opcional):</label>
                <textarea name="des" id="des"></textarea>
                <br>
                <label for="contra">¿Es productiva la aplicacion?</label>
                <select name="pro" required>
                    <option value="" selected hidden>Selecciona</option>
                    <option value="productivo">Si</option>
                    <option value="no productivo">No</option>
                </select>
                <br>
            </div>
            <div class="boton">
                <button type="submit" name="agregar">Agregar</button>
            </div>
            <?php
                if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])){
                    if($ex==true){
                        echo "<p>Se registro correctamente</p>";
                    }elseif($ex==false){
                        echo "<p>No se pudo registrar</p>";
                    }
                }
            ?>
        </form>
        <form method="POST" action="">
            <p>Activar app desactivada</p>
            <div class="formulario">
                <label for="app">Ingrese el nombre de la aplicacion para activar:</label>
                <input type="text" name="app2" id="app2">
            </div>
            <div class="boton">
                <button type="submit" name="activar">Activar</button>
            </div>
            <?php
                if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['activar'])){
                    if($ex2==true){
                        echo "<p>Se activo correctamente</p>";
                    }elseif($ex2==false){
                        echo "<p>No se pudo registrar</p>";
                    }
                }
            ?>
        </form>

    </main>
    <footer class="btn">
        <a href="menu_html.php">
            <button type="submit" name="regresar">Regresar</button>
        </a>
    </footer>
</body>
</html>