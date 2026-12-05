<?php
    include_once 'conexion.php';
    function e($valor) {
        return htmlspecialchars(
            (string)$valor,
            ENT_QUOTES,
            "UTF-8"
        );
    }

    function encontrar_admin($usuario, $contrasena){
        global $conexion;
        $sql="SELECT usuario, contrasena FROM administradores
            WHERE usuario = ?";

        $consulta=$conexion->prepare($sql);

        $consulta->execute([
            $usuario
        ]);
        
        $encontrado=$consulta->fetch(PDO::FETCH_ASSOC);
        $db_contra="";
        if(isset($encontrado)){
            $db_contra=$encontrado['contrasena'];
            if(password_verify($contrasena, $db_contra)){
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }

    //Encuesta
    function intrefar_app_encuesta(){
        global $conexion;

        $sql="SELECT nombre FROM aplicaciones";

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

        //
        $sql2="INSERT detalle_encuesta(encuesta_ID, aplicaciones_ID) VALUES
        (?,?)";

        $consulta=$conexion->prepare($sql);

        $consulta->execute([
            $encuesta_ID,
            $aplicaciones_ID
        ]);
    }
?>