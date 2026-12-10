<?php
    include_once 'conexion.php';
    //Convertir en texto plano
    function e($valor) {
        return htmlspecialchars(
            (string)$valor,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    //Econtrar el administrador para login
    function encontrar_admin($usuario, $contrasena){
        //Poder usar la conexión en las funciones
        global $conexion;

        //Verificamos que todo salga bien, si no mandamos un mensaje de error tecnico
        try{
            //Hacemos una consulta para buscarlo
            $sql="SELECT usuario, contrasena, imagen FROM administradores
            WHERE usuario = ?";

            //La preparamos
            $consulta=$conexion->prepare($sql);

            //Metemos el valor asignado con ?
            $consulta->execute([
                $usuario
            ]);
        
            //Guardamos los datos encontrados para despues usarlos
            $encontrado=$consulta->fetch(PDO::FETCH_ASSOC);

            //iniciamo una variable para guardar la contraseña
            $db_contra="";

            //Hacemos un if para diferentes casos y si no hay ningun dato da false
            if(isset($encontrado)){
                $db_contra=$encontrado['contrasena'];

                //verificamos la contraseña si es correcta almacena los datos del administrador y devuelve un arreglo
                if(password_verify($contrasena, $db_contra)){
                    $datos=['user'=>$encontrado['usuario'], 'img'=>$encontrado['imagen'], 'autenticado'=> true];
                    return $datos;
                }else{
                    return false;
                }
            }else{
                return false;
            }
        }catch(PDOException $e){
            error_log("Erro al encontrar el administrador en encontrar_admin(): ". $e->getMessage());
            return false;
        }
    }

    //Agregar las aplicaciones agregadas a la encuesta y catalogo
    function intregar_app_encuesta(){
        global $conexion;

        $sql="SELECT nombre FROM aplicaciones
        WHERE agregado=1";

        $consulta=$conexion->query($sql);

        $apps=$consulta->fetchAll(PDO::FETCH_ASSOC);

        return $apps;
    }
    
    function anadir_encuesta($edad, $sexo, $grado_esc, $horas_g, $can_app_pro, $can_app_no_pro, $apps_usadas, $edad_pri_tel, 
    $afecta_escuela, $sin_telef, $uso_telef, $moderacion, $uso_dormir, $afecta_dormir, $hr_produc, $hr_no_produc){
        global $conexion;

        $sql="INSERT encuesta(edad, sexo, grado_escolar, horas_general, cant_app_pro, 
            cant_app_no_pro, edad_pri_tel, afecta_escuela, sin_telefono, uso_telefono, 
            moderacion, uso_dormir, afecta_dormir, horas_produc, horas_no_produc)
            VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        
        $consulta=$conexion->prepare($sql);

        $consulta->execute([
            $edad, 
            $sexo, 
            $grado_esc, 
            $horas_g, 
            $can_app_pro, 
            $can_app_no_pro, 
            $edad_pri_tel, 
            $afecta_escuela, 
            $sin_telef, 
            $uso_telef, 
            $moderacion, 
            $uso_dormir, 
            $afecta_dormir, 
            $hr_produc, 
            $hr_no_produc
        ]);

        //Encontrar la ultima encuesta realizada
        $sql2="SELECT id FROM encuesta
        ORDER BY id DESC
        LIMIT 1";

        $consulta2=$conexion->query($sql2);

        $id_encuesta=$consulta2->fetch(PDO::FETCH_ASSOC);

        //Encontrar los id de las aplicaciones
        $sql3="SELECT id FROM aplicaciones
        WHERE nombre = ?";
        $id_apps=[];
        $i=0;
        $consulta3=$conexion->prepare($sql3);
        foreach($apps_usadas as $app_usada){
            $consulta3->execute([
                $app_usada
            ]);
            $id_apps[$i]=$consulta3->fetchAll(PDO::FETCH_ASSOC);
            $i++;   
        }

        //insertar las aplicaciones con las encuesta con la que iba
        $sql="INSERT detalle_encuesta(encuesta_ID, aplicaciones_ID) VALUES
        (?,?)";

        $consulta=$conexion->prepare($sql);

        foreach($id_apps as $id_app){
            $consulta->execute([
                $id_encuesta,
                $id_app
            ]);
        }
    }

    //mostrar tablas
    function encuesta(){
        global $conexion;

        $sql="SELECT * FROM encuesta";

        $consulta=$conexion->query($sql);

        $encuesta=$consulta->fetchAll(PDO::FETCH_ASSOC);

        return $encuesta;
    }
    function aplicaciones(){
        global $conexion;

        $sql="SELECT * FROM aplicaciones";

        $consulta=$conexion->query($sql);

        $aplicaciones=$consulta->fetchAll(PDO::FETCH_ASSOC);

        return $aplicaciones;
    }
    function administradores(){
        global $conexion;

        $sql="SELECT * FROM administradores";

        $consulta=$conexion->query($sql);

        $administradores=$consulta->fetchAll(PDO::FETCH_ASSOC);

        return $administradores;
    }
    function detalle_encuesta(){
        global $conexion;

        $sql="SELECT * FROM detalle_encuesta";

        $consulta=$conexion->query($sql);

        $detalle_encuesta=$consulta->fetchAll(PDO::FETCH_ASSOC);

        return $detalle_encuesta;
        $consulta->execute([
            $encuesta_ID,
            $aplicaciones_ID
        ]);
    }

    // funcionsillas para los reportes

    function reporte_apps() {
        global $conexion;
        $sql = "SELECT
                    a.nombre,
                    COUNT(DISTINCT d.encuesta_ID) AS cantidad
                FROM aplicaciones a
                INNER JOIN detalle_encuesta d
                    ON a.ID = d.aplicaciones_ID
                GROUP BY a.ID, a.nombre
                ORDER BY cantidad DESC";
        $consulta = $conexion->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    function reporte_productivas() {
        global $conexion;
        $sql = "SELECT
                    COALESCE(SUM(horas_produc), 0) AS total,
                    COALESCE(AVG(horas_produc), 0) AS promedio,
                    COUNT(*) AS estudiantes
                FROM encuesta";
        $consulta = $conexion->query($sql);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    function reporte_no_productivas() {
        global $conexion;
        $sql = "SELECT
                    COALESCE(SUM(horas_no_produc), 0) AS total,
                    COALESCE(AVG(horas_no_produc), 0) AS promedio,
                    COUNT(*) AS estudiantes
                FROM encuesta";
        $consulta = $conexion->query($sql);
        return $consulta->fetch(PDO::FETCH_ASSOC);
    }

    function reporte_edades() {
        global $conexion;
        $sql = "SELECT
                    CASE
                        WHEN edad BETWEEN 0 AND 15 THEN '0-12 años'
                        WHEN edad BETWEEN 13 AND 18 THEN '12-18 años'
                        WHEN edad BETWEEN 19 AND 45 THEN '19-45 años'
                        ELSE '45 años o más'
                    END AS grupo,
                    SUM(horas_general) AS total,
                    COUNT(*) AS estudiantes
                FROM encuesta
                GROUP BY grupo
                ORDER BY MIN(edad)";
        $consulta = $conexion->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

?>