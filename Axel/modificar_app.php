<?php
    require_once "crud.php";
    require_once "bd_admin.php";
    session_start();
    $aplicaciones=aplicaciones();
    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }
    */
    if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modificar'])){
        $nombre_act=strval($_POST['app']);
        $nuevo_nombre=strval($_POST['app2']);
        $des=strval($_POST['des']);
        $zon=strval($_POST['pro']);
        $ex=modificar_app($nombre_act, $nuevo_nombre, $des, $zon);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_pdandmin.css">
    <title>Modificar app</title>
</head>
<body>
    <header class="titulo">
        <h1>Modificar aplicaciones</h1>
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
            Se modirficara todo dato, el nombre solo si no hay otro igual
        </p>
    </header>
    <main class="cuerpo">
        <form method="POST" action="">
            <div class="formulario">
                <label for="app">Ingrese el nombre de la aplicacion que desea modificar:</label>
                <input type="text" name="app" id="app" required>
                <br>
                <label for="app2">Ingrese nuevo nombre:</label>
                <input type="text" name="app2" id="app2" >
                <br>
                <label for="des">Nueva descripcion o añadir descripcion:</label>
                <textarea name="des" id="des"></textarea>
                <br>
                <label for="contra">¿Es productiva la aplicacion?</label>
                <select name="pro">
                    <option value="" selected hidden>Selecciona</option>
                    <option value="productivo">Si</option>
                    <option value="no productivo">No</option>
                </select>
                <br>
            </div>
            <div class="boton">
                <button type="submit" name="modificar">Modicar</button>
            </div>
            <?php
                if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['modificar'])){
                    if($ex==true){
                        echo "Se modifico corretamente";
                    }else{
                        echo "No se pudo modificar :c";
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