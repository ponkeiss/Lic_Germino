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
    <link rel="stylesheet" href="../Axel/style_pdandmin.css">
</head>
<body>
    <header class="titulo">
        <h1>Reportes del sistema</h1>
    </header>
    <main>
        <p>Uso de dispositivos móviles entre estudiantes</p>
        <p>Administrador: <?= e($_SESSION['datos']['user']) ?></p>
        <hr><br>
        <!-- INFORMACION DE LOS REPORTES DE ESTADISTICAS DE LA INFORMACION OBTENIDA EN LA ENCUESTA -->
        <div class="r1">
            <h3>Reporte de horas de uso por aplicaciones en general</h3>
            <section class="reporte">
                <br>
                <h4>- Aplicaciones más utilizadas:</h4>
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
                <br><hr>
            </section>
        </div>
        <div class="r2">
            <h3>Reporte de horas en apps productivas</h3>
            <section class="reporte">
                <br>
                <h4>- Total de horas:</h4>
                <p>
                    <?= number_format($pro['total'], 2) ?> horas
                </p>
                <h4>- Promedio:</h4>
                <p>
                    <?= number_format($pro['promedio'], 2) ?> horas
                </p>
                <br><hr>
            </section>
        </div>
        <div class="r3">
            <h3>Reporte de horas en apps no productivas</h3> 
            <section class="reporte">
                <br>
                <h4>- Total de horas:</h4>
                <p>
                    <?= number_format($no_pro['total'], 2) ?> horas
                </p>
                <h4>- Promedio:</h4>
                <p>
                    <?= number_format($no_pro['promedio'], 2) ?> horas
                </p>
                <br><hr>
            </section>
        </div>
        <div class="r4">
            <h3>Reporte de horas en el móvil por grupo de edades</h3>
            <section class="reporte">
                <br>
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
                <br>
            </section>
        </div>
    </main>
    <footer>
        <nav class="navegacion" aria-label="Navegación principal">
            <ul>
                <li class="list">
                    <a href="../Axel/pagina_admin.php" aria-current="page">
                        <span class="icon"><ion-icon name="home-outline"></ion-icon></span>
                        <span class="text">Inicio</span>
                    </a>
                </li>
                <li class="list">
                    <a href="../Axel/catalogo_admin.php">
                        <span class="icon">
                            <ion-icon name="help-outline"></ion-icon>
                        </span>
                        <span class="text">Catalogo</span>
                    </a>
                </li>
                <li class="list">
                    <a href="../Axel/agregar_admins.php">
                        <span class="icon">
                            <ion-icon name="cloud-upload-outline"></ion-icon>
                        </span>
                        <span class="text">CRUD</span>
                    </a>
                </li>
                <li class="list active">
                    <a href="reportes_admin.php">
                        <span class="icon">
                            <ion-icon name="document-text-outline"></ion-icon>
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
