<?php
    require_once "crud.php";
    require_once "funciones_db.php";
    session_start();
    $administradores=administradores();
    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }
    */

    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modificar'])){
        $user_act=strval($_POST['user']);
        $nuevo_user=strval($_POST['user2']);
        $ex=modificar_admin($user_act, $nuevo_user);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_pdandmin.css">
    <title>Modificar admin</title>
</head>
<body>
    <header class="titulo">
        <h1>Modicar datos de admin</h1>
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
        <p>
            Ojo solo se podra modicar el nombre del usuario si no existe otro igual y la imagen
        </p>
    </header>
    <main class="cuerpo">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="formulario">
                <label for="user">Ingrese un usuario que desea modificar:</label>
                <input type="text" name="user" id="user" required>
                <br>
                <label for="user2">Ingrese el nuevo usuario:</label>
                <input type="text" name="user2" id="user2">
                <br>
                <label for="img">Ingrse la nueva imagen:</label>
                <input type="file" name="img" id="img" accept="image/jpeg, image/png, image/webp, image/jpg, image/gif">
                <br>
            </div>
            <div class="boton">
                <button type="submit" name="modificar">Modificar</button>
            </div>
            <?php
                if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modificar'])){
                    if($ex==true){
                        echo "<p>Se modifico correctamente</p>";
                    }elseif($ex==false){
                        echo "<p>No se pudo modificar</p>";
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
                            <th>Imagen</th>
                        </tr>
                    </thead>
                
                    <tbody>
                        <?php foreach ($administradores as $administrador): ?>
                            <tr>
                                <td><?= e($administrador["ID"]) ?></td>
                                <td><?= e($administrador["usuario"]) ?></td>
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