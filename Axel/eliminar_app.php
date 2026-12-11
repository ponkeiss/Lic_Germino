<?php
    require_once "crud.php";
    require_once "funciones_db.php";
    session_start();
    $aplicaciones=aplicaciones();
    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }
    */
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar'])){
        $app=strval($_POST['app']);
        $ex=eleminar_app($app);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_pdandmin.css">
    <title>Eliminar aplicacion</title>
</head>
<body>
    <header class="titulo">
        <h1>Eliminar aplicaciones</h1>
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
        <br>
        <p>
            El eliminado de las aplicaciones es logico, lo que quiere decir que no se eliminaran de la base de datos
            solo se desativaran
        </p>
    </header>
    <main class="cuerpo">
        <form method="POST" action="">
            <div class="formulario">
                <label for="app">Ingrese el nombre de la aplicacion que desea eliminar</label>
                <input type="text" name="app" id="app" required>
            </div>
            <div class="boton">
                <button type="submit" name="eliminar">Eliminar</button>
            </div>
            <?php
                if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar'])){
                    if($ex==true){
                        echo "<p>Se elimino correctamente</p>";
                    }elseif($ex==false){
                        echo "<p>No se pudo eliminar</p>";
                    }
                }
            ?>
        </form>
        <div class="tabla">
            <h3>Aplicaciones</h3>
            <?php  if (count($aplicaciones)>0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>zona_productiva</th>
                            <th>Descripcion</th>
                            <th>Agregado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($aplicaciones as $aplicacion): ?>
                            <tr>
                                <td><?= e($aplicacion["ID"]) ?></td>
                                <td><?= e($aplicacion["nombre"]) ?></td>
                                <td><?= e($aplicacion["zona_productiva"]) ?></td>
                                <td><?= e($aplicacion["descripcion"]) ?></td>
                                <td><?= e($aplicacion["agregado"]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else:?>
                <div class="no">
                    <label for="">No se encontro ningun registro</label>
                </div>
            <?php endif;?>
        </div>
    </main>
    <footer class="btn">
        <a href="menu_html.php">
            <button type="submit" name="regresar">Regresar</button>
        </a>
    </footer>
</body>
</html>