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
        <nav class="navegacion" aria-label="Navegación principal">
            <ul>
                <li class="list">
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
                        <span class="text">Catalogo</span>
                    </a>
                </li>
                <li class="list active">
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
                            <ion-icon name="camera-outline"></ion-icon>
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