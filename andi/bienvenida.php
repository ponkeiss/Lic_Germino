<?php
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
</head>
<body>
    <!-- PAGINA DE BIENVENIDA PARA TODOS LOS USUARIOS -->
    <h3>Bienvenidos chavales</h3>
    <form method="POST" action="">
        <button type="submit" name="login">Iniciar sesion</button>
        <hr>
        <h2>USO DE DISPOSITIVOS MÓVILES ENTRE ESTUDIANTES</h2>
        <p>
            Lorem ipsum dolor sit amet consectetur adipisicing elit. Earum minima id blanditiis eveniet perspiciatis eius natus quasi quaerat soluta in explicabo, perferendis itaque ipsam velit! Perferendis nulla error laborum est?
        </p>
        <img src="../img/gato_bienvenida.jpg" alt="Gato de bienvenida">
        <label>¿Nos ayudarias contestando una encuesta?</label>
        <br><br>
        <button type="submit" name="encuesta">Contestar encuesta</button>
    </form>
</body>
</html>