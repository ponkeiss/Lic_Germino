<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eliminar aplicacion</title>
</head>
<body>
    <header class="titulo">
        <h1>Eliminar aplicaciones</h1>
        <div class="menu_crud">
            <li>
                <a href="agregar_admin.php">Registrar administradores</a>
                <a href="eliminar_admin.php">Eliminar administradores</a>
                <a href="agregar_app.php">Agregar aplicaciones</a>
                <a href="eliminar_app.php">Eliminar aplicaciones</a>
            </li>
        </div>
        <br>
        <p>
            El eliminado de las aplicaciones es logico, lo que quiere decir que no se eliminaran de la base de datos
            solo se desativaran
        </p>
    </header>
    <main class="cuerpo">
        <form method="POST" action="" enctype="multipart/form-data">
            <div class="formulario">
                <label for="app">Ingrese el nombre de la aplicacion que desea eliminar</label>
                <input type="text" name="app" id="app" required>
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