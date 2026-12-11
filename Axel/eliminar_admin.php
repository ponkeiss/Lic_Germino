<?php
    session_start();
    require_once "crud.php";
    require_once "funciones_db.php";
    $administradores=administradores();
    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }
    */
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['eliminar'])){
        $user=strval($_POST['user']);
        $ex=eleminar_admin($user);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_pdandmin.css">
    <title>Eliminar registro</title>
</head>
<body>
    <header class="titulo">
        <h1>Eliminar administradores</h1>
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
                <label for="user">Ingrese el usuario que desea eliminar:</label>
                <input type="text" name="user" id="user" required>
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
        <div class='tabla'>
            <h3>Administradores</h3>
            <?php  if (count($administradores)>0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>contraseña</th>
                            <th>Imagen</th>
                        </tr>
                    </thead>
                
                    <tbody>
                        <?php foreach ($administradores as $administrador): ?>
                            <tr>
                                <td><?= e($administrador["ID"]) ?></td>
                                <td><?= e($administrador["usuario"]) ?></td>
                                <td><?= e($administrador["contrasena"]) ?></td>
                                <td><?= e($administrador["imagen"]) ?></td>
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