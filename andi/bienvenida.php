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
            ¿Cuántas horas llevas hoy en el cel? (No mientas, esas ojerotas te delatan) .Sabemos que dijiste "nada más veo un TikTok y me duermo" hace dos horas. Como sabemos que no puedes soltar esa pantalla ni tantito, aprovecha que ya estás aquí y ayúdanos a salvar el semestre. Contesta esta mini encuesta sobre cómo usamos el celular los estudiantes. Toma menos de 2 minutos (menos de lo que tardas en elegir qué ver mientras comes), plisss andali :3
        </p>
        <p>
            "El celular es una herramienta clave para estudiar, organizarse y resolver apuros, pero el uso excesivo provoca problemas frecuentes entre los estudiantes:
            Falta de concentración: Las notificaciones constantes interrumpen el estudio y hacen que "cinco minutos" frente a la pantalla se conviertan fácilmente en media hora o más.
            Mal descanso: Revisar el teléfono antes de dormir reduce las horas y la calidad del sueño, lo que afecta la energía y el rendimiento en clase al día siguiente.
            Procrastinación: Se vuelve fácil usar el celular como excusa para postergar tareas o trabajos importantes, generando prisas y entregas de última hora.
            Distracción y presión social: Dividir la atención en clase y compararse con lo que otros publican en redes puede afectar el enfoque y el bienestar diario.
            Dependencia: Estar sin batería o lejos del teléfono genera incomodidad o ansiedad en muchas personas.
            En resumen, el problema no es tener el celular, sino perder el control del tiempo y dejar que desplace el descanso, la concentración y las actividades escolares."
        </p>
        <p>
            ojito que contestar esta encuesta no cura la adicción al fonsito, pero sí nos ayuda a recaudar datos para nuestra basesita y que asi nuestro equipo tal vez no repruebe. Prometemos no juzgar si tu app más usada es TikTok por ver videos de gatitos con ia bailando
        </p>
        <div class="contenido">
            <img src="../img/gato_bienvenida.jpg" alt="Gato de bienvenida">
            <div>
                <label>¿Nos ayudarias contestando una encuestita?</label>
                <br><br>
                <button type="submit" name="encuesta">Contestar encuesta</button>
            </div>
        </div>
    </form>
</body>
</html>