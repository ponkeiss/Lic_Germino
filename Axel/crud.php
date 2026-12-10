<?php
    include_once 'conexion.php';

    //Admin
    function agregar_admin($user, $contrasena, $imagen='../img/gato_german.jpg'){
        global $conexion;


        $sql="INSERT administradores(usuario, contrasena, imagen)
        VALUES(?, ?, ?)";

        $consulta=$conexion->prepare($sql);

        $consulta->execute([
            $user,
            $contrasena,
            $imagen
        ]);
    }

    function eleminar_admin($nombre){
        global $conexion;

        $sql="DELETE FROM administradores WHERE nombre = ?";

        $consulta=$conexion->prepare($sql);

        $consulta->execute([
            $nombre
        ]);
    }

    //aplicaciones
    function agregar_app($nombre, $zon, $des=null){
        global $conexion;

        $sql="INSERT aplicaciones(nombre, zona_productiva, descripcion)
        VALUES(?, ?, ?)";

        $consulta=$conexion->prepare($sql);

        $consulta->execute([
            $nombre,
            $zon,
            $des
        ]);
    }

    function eleminar_app($nombre){
        global $conexion;

        $sql="UPDATE aplicaciones
        SET agregado=0
        WHERE nombre = ?";

        $consulta=$conexion->prepare($sql);

        $consulta->execute([
            $nombre
        ]);
    }
?>