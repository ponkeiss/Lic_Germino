<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <!-- PAGINA DE LOGIN PARA USUARIOS ADMINISTRADORES -->
    <form method="POST" action="">
        <h1>LOGIN</h1>
        <br>
        <label for="user">Usuario:</label>
        <input type="string" step="any" name="user" id="user" required>
        <br>
        <label for="pass">Password:</label>
        <input type="string" step="any" name="pass" id="pass" required>
        <br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <footer class="btn_reg">
        <a href="bienvenida.php">
            <button type="submit" name="regresar">Regresar</button>
        </a>
    </footer>
    <?php
        session_start();
        require_once __DIR__ . '/../Axel/funciones_db.php';
        // para logear gg
        if ( $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login']) ) {
            $user = strval($_POST['user']);
            $pass = strval($_POST['pass']);
            // validar si usuario y contrasena coinciden con la base de datos
            $val = encontrar_admin($user, $pass);
            if ($val !== false && $val['autenticado']){
                //guardar datos
                session_regenerate_id(true);
                $_SESSION['datos']=$val;
                // enviar a la pagina de admin
                header("location: /../Lic_Germino/Axel/pagina_admin.php");
                exit();
            }else{
                // rechazar operacion y marcar error
                exit("Usuario o password incorecto");
            }
        }
        
    ?>
</body>
</html>