<?php
    include_once "../Axel/funciones_db.php";
    session_start();
    
    /*if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }*/

    try {
        $apps = reporte_apps();
        $pro = reporte_productivas();
        $no_pro = reporte_no_productivas();
        $edades = reporte_edades();
    } catch (PDOException $e) {
        exit("Ocurrió un error al consultar los reportes.");
        exit("Ocurrió un error al consultar los reportes.");
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>
    <link rel="stylesheet" href="../css/style_reportes.css">
</head>
<body>
    <header>
        <h1>Reportes del sistema</h1>
        <p>Uso de dispositivos móviles entre estudiantes</p>
        <p>Administrador: <?= e($_SESSION['datos']['user']) ?></p>
    </header>
    <!-- INFORMACION DE LOS REPORTES DE ESTADISTICAS DE LA INFORMACION OBTENIDA EN LA ENCUESTA -->
    <div class="r1">
        <h2>Reporte de horas de uso por aplicaciones en general</h2>
        <section class="reporte">
            <h3>Aplicaciones más utilizadas</h3>
            <?php if (count($apps) > 0): ?>
                <table>
                    <tr>
                        <th>Aplicación</th>
                        <th>Estudiantes que la utilizan</th>
                    </tr>
                    <?php foreach ($apps as $app): ?>
                        <tr>
                            <td><?= e($app['nombre']) ?></td>
                            <td><?= e($app['cantidad']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </section>
    </div>
    <div class="r2">
        <h2>Reporte de horas en apps productivas</h2>
        <section class="reporte">
            <h3>Total de horas:</h3>
            <p>
                <?= number_format($pro['total'], 2) ?> horas
            </p>
            <h3>Promedio:</h3>
            <p>
                <?= number_format($pro['promedio'], 2) ?> horas
            </p>
        </section>
    </div>
    <div class="r3">
        <h2>Reporte de horas en apps no productivas</h2> 
        <section class="reporte">
            <h3>Total de horas:</h3>
            <p>
                <?= number_format($no_pro['total'], 2) ?> horas
            </p>
            <h3>Promedio:</h3>
            <p>
                <?= number_format($no_pro['promedio'], 2) ?> horas
            </p>
        </section>
    </div>
    <div class="r4">
        <h2>Reporte de horas en el móvil por grupo de edades</h2>
        <section class="reporte">
            <?php if (count($edades) > 0): ?>
                <table>
                    <tr>
                        <th>Grupo de edad</th>
                        <th>Total de horas</th>
                        <th>Estudiantes</th>
                    </tr>
                    <?php foreach ($edades as $edad): ?>
                        <tr>
                            <td>
                                <?= e($edad['grupo']) ?>
                            </td>
                            <td>
                                <?= e($edad['total']) ?> horas
                            </td>
                            <td>
                                <?= e($edad['estudiantes']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>
        </section>
    </div>
</body>
</html>
