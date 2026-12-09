<?php
    // comentarios
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["login"])) {
            header("Location: login.php");
            exit();
        }
        if (isset($_POST["encuesta"])) {
            header("Location: ../dani/encuesta.php");
            exit();
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina de bienvenida</title>
    <link rel="stylesheet" href="style_bienvenida.css">
</head>
<body>
    <!-- PAGINA DE BIENVENIDA PARA TODOS LOS USUARIOS -->
    <form method="POST" action="">
        <button type="submit" name="login">Iniciar sesion</button>
        <h3>Bienvenidos chavales Bv</h3>
        <hr><br>
        <h2>USO DE DISPOSITIVOS MÓVILES ENTRE ESTUDIANTES</h2>
        <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum minima id blanditiis eveniet perspiciatis eius natus quasi quaerat soluta in explicabo, perferendis itaque ipsam velit! Perferendis nulla error laborum est?
        </p>
        <div class="contenido">
            <img src="../img/gato_bienvenida.jpg" alt="Gato de bienvenida">
            <div>
                <label>¿Nos ayudarias contestando una encuesta?</label>
                <br><br>
                <button type="submit" name="encuesta">Contestar encuesta</button>
            </div>
        </div>
    </form>
</body>
</html>