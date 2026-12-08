<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar registro</title>
</head>
<body>
    <header class="titulo">
        <h1>Eliminar administradores</h1>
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
        <form method="POST" action="">
            <div class="formulario">
                <label for="user">Ingrese el usuario que desea eliminar:</label>
                <input type="text" name="user" id="user" required>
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