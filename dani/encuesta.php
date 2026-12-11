<?php
    require_once '../Axel/funciones_db.php';
    $appss=aplicaciones();
    if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['enviar'])) {
        $edad = intval($_POST['edad']);
        $sexo = "";
        if (isset($_POST['sexo1'])) {
            $sexo = strval($_POST['sexo1']);
        }elseif(isset($_POST['sexo2'])){
            $sexo = strval($_POST['sexo2']);
        }
        $grado_esc = strval($_POST['gra']);
        $horas_g = intval($_POST['horas_pantalla']);
        $can_app_pro = intval($_POST['apps_pro']);
        $can_app_no_pro = intval($_POST['apps_nopro']);
        $edad_pri_tel = intval($_POST['edcel']);
        $afecta_escuela = strval($_POST['ren']);
        $sin_telef = strval($_POST['sen']);
        $uso_telef = strval($_POST['uso']);
        $moderacion = strval($_POST['mod']);
        $uso_dormir = strval($_POST['uso_dor']);
        $afecta_dormir = strval($_POST['sue']);
        $hr_produc = intval($_POST['horas_pro']);
        $hr_no_produc = intval($_POST['horas_nopro']);
        $apps = $_POST['apps'] ?? [];
        $resultado=anadir_encuesta($edad, $sexo, $grado_esc, $horas_g, $can_app_pro, $can_app_no_pro, $apps, $edad_pri_tel, $afecta_escuela, $sin_telef, $uso_telef, $moderacion, $uso_dormir, $afecta_dormir, $hr_produc, $hr_no_produc
        );
    }
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta</title>
    <link rel="stylesheet" href="../andi/style_encuesta.css">
</head>
<body>
    <header>
        <h1>Encuesta sobre el uso de dispositivos móviles</h1>
    </header>
    <main>
        <section>
            <h2>Encuesta</h2>
            <form action="encuesta.php" method="POST">
                <section>
                    <h3>Datos generales</h3>
                    <label>Ingresa tu edad:</label>
                    <input type="number" name="edad" min=0 max=122 required>
                    <br><br>
                    <label>¿Cuál es tu sexo?</label>
                    <br>
                    <input type="radio" name="sexo1" value="femenino">
                    <label>Femenino</label>
                    <input type="radio" name="sexo1" value="masculino">
                    <label>Masculino</label>
                    <br><br>
                    <label>¿Cuál es tu grado academico actual?</label>
                    <br>
                    <select name="gra" required>
                        <option value="" selected hidden>Selecciona</option>
                        <option value="ninguno">Ninguno</option>
                        <option value="secundaria">Secundaria</option>
                        <option value="preparatoria">Preparatoria</option>
                        <option value="universidad">Universidad</option>
                    </select>
                </section>
                <section>
                    <h3>Uso del celular</h3>
                    <label>¿Cuántas horas pasas en pantalla al día?</label>
                    <br>
                    <input type="number" name="horas_pantalla" min=0 max=24 required>
                    <br><br>
                    <label>¿Cuántas horas de las que usas el celular son para aplicaciones productivas?</label>
                    <br>
                    <input type="number" name="horas_pro" min=0 max=24 required>
                    <br><br>
                    <label>¿Cuántas horas de las que usas el celular son para aplicaciones no productivas?</label>
                    <br>
                    <input type="number" name="horas_nopro" min=0 max=24 required>
                    <br><br>
                    <label>¿Cuáles son las aplicaciones que mas usas?</label>
                    <br>
                    <?php  if ($appss!=false or count($appss)>0): ?>
                        <select id="apps" name="apps[]" multiple>
                            <?php foreach ($appss as $app): ?>
                               <option value="<?=e($app["nombre"])?>"><?=e($app["nombre"])?></option> 
                            <?php endforeach; ?>
                        </select>
                    <?php else:?>
                        <div class="no">
                            <label for="">No se han añadido apps</label>
                        </div>
                    <?php endif;?>
                    <br><br>
                    <label>¿Cuántas de las aplicaciones que mas usas son productivas?</label>
                    <br>
                    <input type="number" name="apps_pro" min=0 max=225 required>
                    <br><br>
                    <label>¿Cuántas de las aplicaciones que mas usas no son productivas?</label>
                    <br>
                    <input type="number" name="apps_nopro" min=0 max=225 required>
                    <br><br>
                    <label>¿A qué edad tuviste tu primer celular?</label>
                    <br>
                    <input type="number" name="edcel" min=0 max=122 required>
                    <br><br>
                </section>
                <section>
                    <h3>Hábitos y rendimiento</h3>
                    <label>¿Consideras que el celular afecta tu rendimiento escolar?</label>
                    <br>
                    <select name="ren" required>
                        <option value="" selected hidden>Selecciona</option>
                        <option value="si">Si</option>
                        <option value="no">No</option>
                        <option value="medianamente">Medianamente</option>
                        <option value="no aplica">No aplica</option>
                    </select>
                    <br><br>
                    <label>¿Consideras que el celular afecta tu horario de sueño?</label>
                    <br>
                    <select name="sue" required>
                        <option value="" selected hidden>Selecciona</option>
                        <option value="nada">Nada</option>
                        <option value="poco">Poco</option>
                        <option value="mucho">Mucho</option>
                    </select>
                    <br><br>
                    <label>¿Utilizas el celular antes de dormir?</label>
                    <br>
                    <input type="radio" name="uso_dor" value="si">
                    <label>Si</label>
                    <input type="radio" name="uso_dor" value="no">
                    <label>No</label>
                    <input type="radio" name="uso_dor" value="a veces">
                    <label>A veces</label>
                    <br><br>
                    <label>¿Cómo te sientes cuando no tienes tu celular?</label>
                    <br>
                    <select name="sen" required>
                        <option value="" selected hidden>Selecciona</option>
                        <option value="mal">Mal</option>
                        <option value="normal">Normal</option>
                        <option value="bien">Bien</option>
                    </select>
                    <br><br>
                    <label>¿Cuál es el uso principal que le das al celular?</label>
                    <br>
                    <select name="uso" required>
                        <option value="" selected hidden>Selecciona</option>
                        <option value="entretenimiento">Entretenimiento</option>
                        <option value="estudio">Estudio</option>
                        <option value="trabajo">Trabajo</option>
                    </select>
                    <br><br>
                    <label>¿De que forma usas el celular?</label>
                    <br>
                    <select name="mod" required>
                        <option value="" selected hidden>Selecciona</option>
                        <option value="saludable">Saludable</option>
                        <option value="moderada">Moderada</option>
                        <option value="excesivo">Excesivo</option>
                    </select>
                    <br><br>
                </section>
                <button type="submit" name="enviar">Enviar encuesta</button>
            </form>
        </section>
    </main>
    <footer>
        <p>Proyecto final - Quinto semestre</p>
    </footer>
    <?php
        if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['enviar'])) {
            if ($resultado === true) {
                echo "Encuesta registrada correctamente";
            }elseif ($resultado === false) {
                echo "No se pudo registrar la encuesta";
            }
        }
    ?>
</body>
</html>