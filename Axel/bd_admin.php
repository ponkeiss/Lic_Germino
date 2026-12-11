<?php
    require_once 'funciones_db.php';
    session_start();
    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }
    */
    $administradores=administradores();
    $aplicaciones=aplicaciones();
    $encuesta=encuesta();
    $detalles_encuesta=detalle_encuesta();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style_pdandmin.css">
    <title>Vista de base de datos</title>
</head>
<body>
    <header class="titulo">
        <h1>Base de datos</h1>
    </header>
    <main class="cuerpo">
        <div class='tabla'>
            <h3>administradores</h3>
            <?php  if (count($administradores)>0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Usuario</th>
                            <th>contraseña</th>
                            <th>Imagen</th>
                        </tr>
                    </thead>
                
                    <tbody>
                        <?php foreach ($administradores as $administrador): ?>
                            <tr>
                                <td><?= e($administrador["ID"]) ?></td>
                                <td><?= e($administrador["usuario"]) ?></td>
                                <td><?= e($administrador["contrasena"]) ?></td>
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
                                <td><?= e($aplicacion["agregado"]) ?></td>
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

        <div class="tabla">
            <h3>Encuesta</h3>
            <?php  if (count($encuesta)>0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Edad</th>
                            <th>Sexo</th>
                            <th>Grado_escolar</th>
                            <th>Horas_general</th>
                            <th>Cant_app_pro</th>
                            <th>Cant_app_no_pro</th>
                            <th>Edad_pri_tel</th>
                            <th>Afecta_escuela</th>
                            <th>sin_telefono</th>
                            <th>Uso_telefono</th>
                            <th>Moderacion</th>
                            <th>Uso_dormir</th>
                            <th>Afecta_dormir</th>
                            <th>Horas_produc</th>
                            <th>Horas_no_produc</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($encuesta as $encues): ?>
                            <tr>
                                <td><?= e($encues["ID"]) ?></td>
                                <td><?= e($encues["edad"]) ?></td>
                                <td><?= e($encues["sexo"]) ?></td>
                                <td><?= e($encues["grado_escolar"]) ?></td>
                                <td><?= e($encues["horas_general"]) ?></td>
                                <td><?= e($encues["cant_app_pro"]) ?></td>
                                <td><?= e($encues["cant_app_no_pro"]) ?></td>
                                <td><?= e($encues["edad_pri_tel"]) ?></td>
                                <td><?= e($encues["afecta_escuela"]) ?></td>
                                <td><?= e($encues["sin_telefono"]) ?></td>
                                <td><?= e($encues["uso_telefono"]) ?></td>
                                <td><?= e($encues["moderacion"]) ?></td>
                                <td><?= e($encues["uso_dormir"]) ?></td>
                                <td><?= e($encues["afecta_dormir"]) ?></td>
                                <td><?= e($encues["horas_produc"]) ?></td>
                                <td><?= e($encues["horas_no_produc"]) ?></td>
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

        <div class="tabla">
            <h3>Detalle encuesta</h3>
            <?php  if (count($detalles_encuesta)>0): ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Encuesta_ID</th>
                            <th>Aplicaciones_ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalles_encuesta as $detalle_encuesta): ?>
                            <tr>
                                <td><?= e($detalle_encuesta["ID"]) ?></td>
                                <td><?= e($detalle_encuesta["encuesta_ID"]) ?></td>
                                <td><?= e($detalle_encuesta["aplicaciones_ID"]) ?></td>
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
    <footer>
        (menu)
    </footer>
</body>
</html>