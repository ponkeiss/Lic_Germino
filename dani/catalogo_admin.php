<?php
    require_once '../Axel/funciones_db.php';
    $apps=intregar_app_encuesta();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo de preguntas</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header>
        <h1>Catálogo de preguntas</h1>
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
                    <?php  if (count($apps)>0): ?>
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
        <p>Proyecto final - Quinto semestre</p>
    </footer>
</body>
</html>