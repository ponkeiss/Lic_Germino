<?php
    require_once "crud.php";
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['agregar'])){
        $user=strval($_POST['app']);
        $conta=strval($_POST['pro']);
        $img=strval($_POST['des']);

        agregar_admin($user, $conta, $img);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registros</title>
</head>
<body>
    <header class="titulo">
        <h1>Registros de administradores</h1>
        <div class="menu_crud">
            <li>
                <a href="agregar_admin.php">Registrar administradores</a>
                <a href="eliminar_admin.php">Eliminar administradores</a>
                <a href="agregar_app.php">Agregar aplicaciones</a>
                <a href="eliminar_app.php">Eliminar aplicaciones</a>
            </li>
        </div>
    </header>
    <main class="cuerpo">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="formulario">
                <label for="user">Ingrese un usuario:</label>
                <input type="text" name="user" id="user" required>
                <br>
                <label for="contra">Ingrese la contraseña:</label>
                <input type="text" name="contra" id="contra" required>
                <br>
                <label for="img">Ingrse una imagen(opcional):</label>
                <input type="file" name="img" id="img" accept="image/jpeg, image/png, image/webp, image/jpg, image/gif">
                <br>
            </div>
            <div class="boton">
                <button type="submit" name="registrar">Registrar</button>
            </div>
        </form>
    </main>
    <footer>
        (menu)
    </footer>
</body>
</html>