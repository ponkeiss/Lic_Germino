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
            if($encontrado){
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
        
            //Mensaje si algo sale mal, saber donde
        }catch(PDOException $e){
            error_log("Erro al encontrar el administrador en encontrar_admin(): ". $e->getMessage());
            return false;
        }
    }

    //Agregar las aplicaciones agregadas a la encuesta y catalogo
    function intregar_app_encuesta(){
        //Para poder user la conexión en las funcion
        global $conexion;

        //Verificamos que todo salga bien, si no mandamos un mensaje de error tecnico
        try{
            //creamos una consulta para guardar laa aplicaciones que solo esten activas
            $sql="SELECT nombre FROM aplicaciones
            WHERE agregado=1";

            //La ejecuamos, no se necetia prepare ya que no se mete ningun dato
            $consulta=$conexion->query($sql);

            //Lo guardamos en una variable para despues regresarla
            $apps=$consulta->fetchAll(PDO::FETCH_ASSOC);

            return $apps;

            //Mensaje si algo sale mal, saber donde ocurrio
        }catch(PDOException $e){
            error_log("Error al obtener las apps en intregar_app_encuesta(): ". $e->getMessage());
            return false;
        }
    }
    
    //funcion para añadir los datos de la encuesta
    function anadir_encuesta($edad, $sexo, $grado_esc, $horas_g, $can_app_pro, $can_app_no_pro, $apps_usadas, $edad_pri_tel, 
    $afecta_escuela, $sin_telef, $uso_telef, $moderacion, $uso_dormir, $afecta_dormir, $hr_produc, $hr_no_produc){
        global $conexion;

        try{
            //iniciamos una trancicion
            $conexion->beginTransaction();
            //realizamos un insert para guardar losd atos de la encuesta
            $sql="INSERT INTO encuesta(edad, sexo, grado_escolar, horas_general, cant_app_pro, 
                cant_app_no_pro, edad_pri_tel, afecta_escuela, sin_telefono, uso_telefono, 
                moderacion, uso_dormir, afecta_dormir, horas_produc, horas_no_produc)
                VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        
            $consulta=$conexion->prepare($sql);

            //metemos los datos y que se inserten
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

            //Obtenemos el id de la encuesta insertada
            $id_encuesta= $conexion->lastInsertId();

            //Encontrar los id de las aplicaciones
            $sql2="SELECT id FROM aplicaciones
            WHERE nombre = ?";

            $consulta2=$conexion->prepare($sql2);

            //insertar las aplicaciones con las encuesta con la que iba
            $sql3="INSERT INTO detalle_encuesta(encuesta_ID, aplicaciones_ID) VALUES
            (?,?)";

            $consulta3=$conexion->prepare($sql3);

            //hacemos un foreach para que se aguarde las veces que hay aplicaciones
            foreach($apps_usadas as $app_usada){
                $consulta2->execute([
                    $app_usada
                ]);

                //obtenemos solo el id
                $id_app=$consulta2->fetchColumn();

                //realizamos una cantidad de inserte segun las aplicaciones escogidas
                 $consulta3->execute([
                    $id_encuesta,
                    $id_app
                ]);
            }
            // Confirmar todos los cambios
            $conexion->commit();
            return true;
        }catch(PDOException $e){
            error_log("Error al insertar los datos de la encuesta en anadir_encuesta(): ". $e->getMessage());
            return false;
        }
    }

    //mostrar tablas

    //Obtener todos los datos de la tabla encuesta
    function encuesta(){
        global $conexion;

        //Verificamos que todo salga bien
        try{

            //Hacemos la consulta y se realiza, despues la guadarmos
            $sql="SELECT * FROM encuesta";

            $consulta=$conexion->query($sql);

            $encuesta=$consulta->fetchAll(PDO::FETCH_ASSOC);

            return $encuesta;

        }catch(PDOException $e){
            //damos el error
            error_log("Error al obtener los datos de la tabla encuesta en encuesta(): ". $e->getMessage());
            return false;
        }
    }

    //Obtener todos los datos de la tabla aplicaciones
    function aplicaciones(){
        global $conexion;

        //Verificamos que todo salga bien
        try{
            //hacemos la consulta, la realizamos y guadarmos los datos
            $sql="SELECT * FROM aplicaciones";

            $consulta=$conexion->query($sql);

            $aplicaciones=$consulta->fetchAll(PDO::FETCH_ASSOC);

            return $aplicaciones;
        }catch(PDOException $e){
            //damos el error
            error_log("Error al obtener los datos de la tabla aplicacion en aplicaciones(): ". $e->getMessage());
            return false;
        }
    }

    //Obtener todos los datos de la tabla administradores
    function administradores(){
        global $conexion;

        //Verificamos que todo salga bien
        try{
            //Realizamos la consulta la ejecutamos y guardamos los datos
            $sql="SELECT * FROM administradores";

            $consulta=$conexion->query($sql);

            $administradores=$consulta->fetchAll(PDO::FETCH_ASSOC);

            return $administradores;
        }catch(PDOException $e){
            //damos el error
            error_log("Error al obtener los datos de la tabla administrador en administradores(): ". $e->getMessage());
            return false;
        }
    }

    //Obtener todos los datos de la tabla de detalle_encuesta
    function detalle_encuesta(){
        global $conexion;

        //verificamos que todo salga bien
        try{
            //Hacemos la consulta, la ejecutamos y guardamos los datos obtenidos
            $sql="SELECT * FROM detalle_encuesta";

            $consulta=$conexion->query($sql);

            $detalle_encuesta=$consulta->fetchAll(PDO::FETCH_ASSOC);

            return $detalle_encuesta;
        }catch(PDOException $e){
            //damos el error
            error_log("Error al obtener los datos de la tabla detalle_encuesta en detalle_encuesta(): ". $e->getMessage());
            return false;
        }
    }

    // funcionsillas para los reportes

    function reporte_apps() {
        global $conexion;
        $sql = "SELECT
                    a.nombre,
                    COUNT(DISTINCT d.encuesta_ID) AS cantidad
                FROM aplicaciones a
                LEFT JOIN detalle_encuesta d
                    ON a.ID = d.aplicaciones_ID
                GROUP BY a.ID, a.nombre
                ORDER BY cantidad DESC, a.nombre ASC";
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
                        WHEN edad BETWEEN 0 AND 12 THEN '0-12 años'
                        WHEN edad BETWEEN 13 AND 18 THEN '13-18 años'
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

    /*function reporte_general(){
        global $conexion;
        $sql = "SELECT sum(horas_general) as hr_gen FROM encuesta";
        $consulta = $conexion->query($sql);
        return $consulta->fetchColumn();
    }*/
?>