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
        //$hr_general = reporte_general();
    } catch (PDOException $e) {
        exit("Ocurrió un error al consultar los reportes.");
        exit("Ocurrió un error al consultar los reportes.");
    }

    // Datos para las gráficas (se pasan a JavaScript como JSON seguro)
    $val = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
    $gra_apps_nom = json_encode(array_column($apps, 'nombre'), $val);
    $gra_apps_dat = json_encode(array_map('intval', array_column($apps, 'cantidad')), $val);
    $gra_prod = json_encode([(float)$pro['total'], (float)$no_pro['total']], $val);
    $gra_prod_pro = json_encode([round((float)$pro['promedio'], 2), round((float)$no_pro['promedio'], 2)], $val);
    $gra_edades = json_encode(array_column($edades, 'grupo'), $val);
    $gra_edad_hr= json_encode(array_map('floatval', array_column($edades, 'total')), $val);
    $gra_edad_stu = json_encode(array_map('intval', array_column($edades, 'estudiantes')), $val);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>
    <link rel="stylesheet" href="../Axel/style_pdandmin.css">
    <style>
        .grafica { 
            position: relative; 
            width: 100%; 
            max-width: 640px; 
            height: 300px; 
            margin: 1rem auto; 
        }
    </style>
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
                <div class="grafica"><canvas id="graficaApps"></canvas></div>
                <br><hr>
            </section>
        </div>
        <div class="r2">
            <h3>Reporte de horas en apps productivas</h3>
            <section class="reporte">
                <!--<?=intval($hr_general);?>-->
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
                <h3>Comparación con aplicaciones productivas y no productivas:</h4>
                <div class="grafica"><canvas id="graficaProductividad" aria-label="Horas productivas contra no productivas" role="img"></canvas></div>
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
        <div class="grafica"><canvas id="graficaEdades"></canvas></div>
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
                    <a href="../Axel/menu_html.php">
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
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
        const colores = ['#573fdd', '#1fb2cc', '#f9474a', '#43e197', '#3f2bf0',
                         '#9bd829', '#d564b5', '#c94a57', '#7fdb9c', '#d785ab'];

         const colores2 = ['#4141ec', '#ed8114', '#ec2226', '#4ed7cc', '#3f2bf0',
                         '#f1c011', '#bd5ba2', '#e56673', '#53cb8b', '#e2cbc1'];

        // 1) Estudiantes por aplicación (barras horizontales)
        const elApps = document.getElementById('graficaApps');
        if (elApps) {
            new Chart(elApps, {
                type: 'bar',
                data: {
                    labels: <?= $gra_apps_nom ?>,
                    datasets: [{
                        label: 'Estudiantes que la utilizan',
                        data: <?= $gra_apps_dat ?>,
                        backgroundColor: colores
                    }]
                },
                options: {
                    indexAxis: 'y',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
                }
            });
        }

        // 2) Productivas vs. no productivas (dona: total) 
        new Chart(document.getElementById('graficaProductividad'), {
            type: 'doughnut',
            data: {
                labels: ['Productivas', 'No productivas'],
                datasets: [{
                    data: <?= $gra_prod ?>,
                    backgroundColor: ['#3f2bf0', '#f9474a']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: (ctx) => {
                                const prom = <?= $gra_prod_pro ?>[ctx.dataIndex];
                                return `${ctx.label}: ${ctx.parsed} h (promedio ${prom} h)`;
                            }
                        }
                    }
                }
            }
        });

        // 3) Horas por grupo de edad (barras + estudiantes en tooltip)
        const elEdades = document.getElementById('graficaEdades');
        if (elEdades){
            const estudiantes = <?= $gra_edad_stu?>;
            new Chart(elEdades, {
                type: 'bar',
                data: {
                    labels: <?= $gra_edades ?>,
                    datasets: [{
                        label: 'Total de horas en el móvil',
                        data: <?= $gra_edad_hr ?>,
                        backgroundColor: colores2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                afterLabel: (ctx) => `Estudiantes: ${estudiantes[ctx.dataIndex]}`
                            }
                        }
                    },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
    </script>

    <script src="script.js"></script>
</body>
</html>