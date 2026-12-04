<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <!-- PAGINA DE LOGIN PARA USUARIOS ADMINISTRADORES -->
    <form method="POST" action="">
        <label for="user">Usuario:</label>
        <input type="string" step="any" name="user" id="user" required>
        <br>
        <label for="pass">Password:</label>
        <input type="string" step="any" name="pass" id="pass" required>
        <br><br>
        <button type="submit" name="login">Login</button>
    </form>
    <?php
        if ( $_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login']) ) {
            $user = strval($_POST['user']);
            $pass = strval($_POST['pass']);
        }
    ?>
</body>
</html>