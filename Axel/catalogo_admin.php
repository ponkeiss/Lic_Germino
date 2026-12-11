<?php
    require_once 'funciones_db.php';
    session_start();

    /*
    if (!isset($_SESSION['datos']['autenticado']) ||
        $_SESSION['datos']['autenticado'] !== true) {

        header("Location: ../andi/login.php");
        exit();
    }*/
        
    $apps=intregar_app_encuesta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de preguntas</title>
    <link rel="stylesheet" href="style_pdandmin.css">
</head>
<body>
   <header class="titulo">
        <h1>Catalogo de preguntas</h1>
    </header>
    <main>
        <section>
            <h2>Preguntas de la encuesta</h2>
            <p>Este catálogo contiene las preguntas que se presentarán a los encuestados.</p>
        </section>
        <section>
            <h3>1. Datos generales</h3>
            <article>
                <p><strong>Pregunta 1:</strong> Ingresa tu edad.</p>
                <p>Tipo de respuesta: Numérica abierta</p>
            </article>
            <article>
                <p><strong>Pregunta 2:</strong> ¿Cuál es tu sexo?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Femenino</li>
                    <li>Masculino</li>
                </ul>
            </article>
            <article>
                <p><strong>Pregunta 3:</strong> ¿Cuál es tu grado académico actual?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Ninguno</li>
                    <li>Secundaria</li>
                    <li>Preparatoria</li>
                    <li>Universidad</li>
                </ul>
            </article>
        </section>
        <section>
            <h3>2. Uso del celular</h3>
            <article>
                <p><strong>Pregunta 4:</strong> ¿Cuántas horas pasas en pantalla al día?</p>
                <p>Tipo de respuesta: Numérica abierta</p>
            </article>
            <article>
                <p><strong>Pregunta 5:</strong> ¿Cuántas horas de las que usas el celular son para aplicaciones productivas?</p>
                <p>Tipo de respuesta: Numérica abierta</p>
            </article>
            <article>
                <p><strong>Pregunta 6:</strong> ¿Cuántas horas de las que usas el celular son para aplicaciones no productivas?</p>
                <p>Tipo de respuesta: Numérica abierta</p>
            </article>
            <article>
                <p><strong>Pregunta 7:</strong> ¿Cuáles son las aplicaciones que más usas?</p>
                <p>Tipo de respuesta: Opción programada (selección múltiple)</p>
                <ul>
                    <?php  if ($apps !=false or count($apps)>0): ?>
                        <?php foreach ($apps as $app): ?>
                            <li><?=e($app["nombre"])?></li>
                        <?php endforeach; ?>
                    <?php else:?>
                    <div class="no">
                            <label for="">No se han añadido apps</label>
                        </div>
                    <?php endif;?>
                </ul>
            </article>
            <article>
                <p><strong>Pregunta 8:</strong> ¿Cuántas de las aplicaciones que más usas son productivas?</p>
                <p>Tipo de respuesta: Numérica abierta</p>
            </article>
            <article>
                <p><strong>Pregunta 9:</strong> ¿Cuántas de las aplicaciones que más usas no son productivas?</p>
                <p>Tipo de respuesta: Numérica abierta</p>
            </article>
            <article>
                <p><strong>Pregunta 10:</strong> ¿A qué edad tuviste tu primer celular?</p>
                <p>Tipo de respuesta: Numérica abierta</p>
            </article>
        </section>
        <section>
            <h3>3. Hábitos y rendimiento</h3>
            <article>
                <p><strong>Pregunta 11:</strong> ¿Consideras que el celular afecta tu rendimiento escolar?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Sí</li>
                    <li>No</li>
                    <li>Medianamente</li>
                    <li>No aplica</li>
                </ul>
            </article>
            <article>
                <p><strong>Pregunta 12:</strong> ¿Consideras que el celular afecta tu horario de sueño?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Nada</li>
                    <li>Poco</li>
                    <li>Mucho</li>
                </ul>
            </article>
            <article>
                <p><strong>Pregunta 13:</strong> ¿Utilizas el celular antes de dormir?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Sí</li>
                    <li>No</li>
                    <li>A veces</li>
                </ul>
            </article>
            <article>
                <p><strong>Pregunta 14:</strong> ¿Cómo te sientes cuando no tienes tu celular?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Mal</li>
                    <li>Normal</li>
                    <li>Bien</li>
                </ul>
            </article>
            <article>
                <p><strong>Pregunta 15:</strong> ¿Cuál es el uso principal que le das al celular?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Entretenimiento</li>
                    <li>Estudio</li>
                    <li>Trabajo</li>
                </ul>
            </article>
            <article>
                <p><strong>Pregunta 16:</strong> ¿De qué forma usas el celular?</p>
                <p>Tipo de respuesta: Opción programada</p>
                <ul>
                    <li>Saludable</li>
                    <li>Moderada</li>
                    <li>Excesivo</li>
                </ul>
            </article>
        </section>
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
                <li class="list active">
                    <a href="catalogo_admin.php">
                        <span class="icon">
                            <ion-icon name="help-outline"></ion-icon>
                        </span>
                        <span class="text">Catalogo</span>
                    </a>
                </li>
                <li class="list">
                    <a href="menu_html.php">
                        <span class="icon">
                            <ion-icon name="cloud-upload-outline"></ion-icon>
                        </span>
                        <span class="text">CRUD</span>
                    </a>
                </li>
                <li class="list">
                    <a href="../andi/reportes_admin.php">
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