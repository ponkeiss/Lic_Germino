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
            El celular es una herramienta clave para estudiar, organizarse y resolver apuros, pero el uso excesivo provoca problemas frecuentes entre los estudiantes:
            Falta de concentración: Las notificaciones constantes interrumpen el estudio y hacen que "cinco minutos" frente a la pantalla se conviertan fácilmente en media hora o más.
            Mal descanso: Revisar el teléfono antes de dormir reduce las horas y la calidad del sueño, lo que afecta la energía y el rendimiento en clase al día siguiente.
            Procrastinación: Se vuelve fácil usar el celular como excusa para postergar tareas o trabajos importantes, generando prisas y entregas de última hora.
            Distracción y presión social: Dividir la atención en clase y compararse con lo que otros publican en redes puede afectar el enfoque y el bienestar diario.
            Dependencia: Estar sin batería o lejos del teléfono genera incomodidad o ansiedad en muchas personas.
            En resumen, el problema no es tener el celular, sino perder el control del tiempo y dejar que desplace el descanso, la concentración y las actividades escolares.
        </p>
       <div class="contenido-grafica">
            <p>Según datos de la Organización para la Cooperación y el Desarrollo Económicos (OCDE) en México el teléfono celular se utiliza principalmente para la comunicación y el entretenimiento, encabezando la lista la mensajería instantánea con un 90.8 %, seguida por el acceso a contenido de audio y video (77.8 %) y a redes sociales (76.3 %). En un segundo plano aparecen actividades más prácticas o recreativas, como tránsito y navegación (45.7 %), jugar (33.1 %), adquirir bienes o servicios (31.5 %), editar fotos o videos (29.1 %) y acceder a banca móvil (25.2 %).</p>

            <div class="carrusel">
                <img src="../img/graficon.jpg" class="imagen activa" alt="Gráfica">
                <img src="../img/joroba.jpg" class="imagen" alt="Joroba">
                <img src="../img/mente.jpg" class="imagen" alt="Mente">

                <button type="button" id="anterior">❮</button>
                <button type="button" id="siguiente">❯</button>
            </div>
        </div>
        <p>
            Si nos ponemos a pensarlo dos segundos, el celular se convirtió en nuestro compañero más fiel: nos despierta en la mañana, nos salva cuando no entendemos un tema, nos guía cuando nos perdemos y nos conecta con todo el mundo desde la palma de la mano. Nadie puede negar que es una herramienta increíble que nos facilita la vida como estudiantes.
            El detalle está en que, sin darnos cuenta, muchas veces cambiamos los papeles. Pasamos de usar el teléfono para resolver algo puntual a desbloquearlo por puro reflejo cada cinco minutos, aunque no tengamos ninguna notificación. Nos preocupamos muchísimo cuando la batería baja al 10 %, pero casi nunca revisamos cuánta energía, descanso o concentración nos queda a nosotros después de pasar horas deslizando la pantalla.
            Al final del día, las tendencias cambian, los videos infinitos nunca se acaban y los mensajes siempre pueden esperar un rato; lo único que no se recupera es el tiempo que se nos va en automático. Hacer una pausa para observar nuestros propios hábitos digitales no significa satanizar la tecnología ni desconectarse del mundo, sino recuperar el control y decidir cuándo vale la pena estar en línea y cuándo toca estar presentes en la vida real.
        </p>
        <div class="contenido">
            <img src="../img/gato_bienvenida.jpg" alt="Gato de bienvenida">
            <div>
                <label>¿Nos ayudarias contestando una encuestita?</label>
                <br><br>
                <button type="submit" name="encuesta">Contestar encuesta</button>
            </div>
        </div>
        <p>
            ojito que contestar esta encuesta no cura la adicción al fonsito, pero sí nos ayuda a recaudar datos para nuestra basesita y que asi nuestro equipo tal vez no repruebe. Prometemos no juzgar si tu app más usada es TikTok por ver videos de gatitos con ia bailando.
        </p>
    </form>
    <script src="script.js"></script>
</body>
</html>