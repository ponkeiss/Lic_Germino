<?php
    include_once 'conexion.php';

    //Función para agregar administrador
    function agregar_admin($user, $contrasena){
        global $conexion;

        //Imagen por defaul
        $imagen='../img/gato_german.jpg';

        //Variable para guardar la ruta de la imagen
        $direccion_img = null;

        //Verificamos por si hay un error
        try{

            //Vemos si se selecciono una imagen
            if(isset($_FILES['img']) && $_FILES['img']['error'] !== UPLOAD_ERR_NO_FILE){
                //Revisar si se subio con exito
                if($_FILES['img']['error'] !== UPLOAD_ERR_OK){
                    error_log("Error al subir la imagen");
                    return false;
                }

                //Ponemos un tamaño limite de 5 MB
                $max_img = 5 * 1024 * 1024;

                if($_FILES['img']['size']> $max_img){
                    error_log("La imagen supera el tamaño permitido");
                    return false;
                }

                //Comprobar el tipo del archivo
                $info = new finfo(FILEINFO_MIME_TYPE);
                $tipo = $info->file($_FILES['img']['tmp_name']);

                $tipos_per= [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp',
                    'image/gif'  => 'gif'
                ];

                if (!array_key_exists($tipo, $tipos_per)) {
                    error_log("Tipo de imagen no permitido.");
                    return false;
                }

                // Comprobar si es una imagen valida
                if (getimagesize($_FILES['img']['tmp_name']) === false) {
                    error_log("El archivo no es una imagen valida");
                    return false;
                }

                //Generar un nombre
                $extension = $tipos_per[$tipo];
                $nombre = bin2hex(random_bytes(16)) . '.' . $extension;

                //Ruta de destino
                $direccion_img = __DIR__ . '/../img/' . $nombre;

                //Mover a la carpeta destinada
                if (!move_uploaded_file(
                    $_FILES['img']['tmp_name'],
                    $direccion_img
                )) {
                    error_log("No se pudo guardar la imagen");
                    return false;
                }

                //Direción que va a guardar en mysql
                $imagen = '../img/' . $nombre;
            }

            //Encriptar la contraseña
            $has=password_hash($contrasena, PASSWORD_DEFAULT);

            //vemo si no hay otro igual
            $sql2="SELECT COUNT(*) FROM administradores 
            WHERE usuario = ?";
            $consulta2=$conexion->prepare($sql2);
            $consulta2->execute([$user]);

            if ($consulta2->fetchColumn() > 0) {
                error_log("El usuario ya se registro: " . $user);

                // Borrar imagen si se avía subido
                if ($direccion_img !== null && is_file($direccion_img)) {
                    unlink($direccion_img);
                }

                return false;
            }

            //Hacemos la un insert
            $sql="INSERT INTO administradores(usuario, contrasena, imagen)
            VALUES(?, ?, ?)";

            $consulta=$conexion->prepare($sql);

            $consulta->execute([
                $user,
                $has,
                $imagen
            ]);

            return true;

        }catch(PDOException $e){
            error_log("Error al agregar administrador en agregar_admin(): ". $e->getMessage());

            // borrar foto si fallo el insert
            if ($direccion_img !== null && is_file($direccion_img)) {
                unlink($direccion_img);
            }
            return false;
        }
    }

    //Función para eliminar administradores
    function eleminar_admin($nombre){
        global $conexion;
        //verificamos que no pase nada
        try{
            //realizamos la consulta y devolvemos true si sirve
            $sql="DELETE FROM administradores WHERE usuario = ?";

            $consulta=$conexion->prepare($sql);

            $consulta->execute([
                $nombre
            ]);
            return true;
        }catch(PDOException $e){
            error_log("Error al eliminar un administrador en eleminar_admin(): ". $e->getMessage());

            return false;
        }
    }

    //Agregar aplicaciones
    function agregar_app($nombre, $zon, $des=null){
        global $conexion;

        try{
            //verificamos que no exista otra
            $sql2="SELECT COUNT(*) FROM aplicaciones 
            WHERE nombre = ?";
            $consulta2=$conexion->prepare($sql2);
            $consulta2->execute([$nombre]);

            if ($consulta2->fetchColumn() > 0) {
                error_log("La plicación ya se encuentra regitrada: " . $nombre);

                return false;
            }

            //hacemo el insert y devolvemos tru si sale bien
            $sql="INSERT INTO aplicaciones(nombre, zona_productiva, descripcion)
            VALUES(?, ?, ?)";

            $consulta=$conexion->prepare($sql);

            $consulta->execute([
                $nombre,
                $zon,
                $des
            ]);
            return true;

        }catch(PDOException $e){
            //error si sale algo mal
            error_log("Error al agregar una aplicación en agregar_app(): ". $e->getMessage());

            return false;
        }
    }

    //Activar aplicación
    function activar_app($nombre){
        global $conexion;
        try{
            //hacemos el update
            $sql = "UPDATE aplicaciones SET
             agregado=1
             WHERE nombre = ? AND agregado = 0";
             
            $consulta=$conexion->prepare($sql);

            $consulta->execute([
                $nombre
            ]);
            return true;
        }catch(PDOException $e){
            //error si sale algo mal
            error_log("Error al activar app en activar_app(): ". $e->getMessage());

            return false;
        }
    }

    function eleminar_app($nombre){
        global $conexion;
        //Comprovamos que salga bien
        try{
            //hacemos el update y regresamos true si sale bien todo
            $sql="UPDATE aplicaciones
            SET agregado=0
            WHERE nombre = ?  AND agregado = 1";

            $consulta=$conexion->prepare($sql);

            $consulta->execute([
                $nombre
            ]);
            return true;
        }catch(PDOException $e){
            //error si sale algo mal
            error_log("Al hacer borrado logico en  eleminar_app(): ". $e->getMessage());

            return false;
        } 
    }

    // Modificar administrador
    function modificar_admin($user_act, $nuevo_user = null){
        global $conexion;

        $direccion_img = null;

        try{

            //Vemos que el administrador exista
            $sql="SELECT COUNT(*) FROM administradores WHERE usuario = ?";
            $consulta=$conexion->prepare($sql);
            $consulta->execute([$user_act]);

            if($consulta->fetchColumn() == 0) {
                return false;
            }

            $cam = [];
            $datos = [];

            // Vemos si cambio de usuario
            if($nuevo_user !== null && trim($nuevo_user) !== '') {

                $nuevo_user = trim($nuevo_user);

                // vemos si no hay alguien más ahí
                $sql = "SELECT COUNT(*) FROM administradores
                        WHERE usuario = ? AND usuario <> ?";

                $consulta = $conexion->prepare($sql);
                $consulta->execute([$nuevo_user, $user_act]);

                if($consulta->fetchColumn() > 0) {
                    error_log("El usuario ya fue registrado: " . $nuevo_user);
                    return false;
                }

                $cam[] = "usuario = ?";
                $datos[] = $nuevo_user;
            }

            // ver si cambio de imagem
            if(isset($_FILES['img']) && $_FILES['img']['error'] !== UPLOAD_ERR_NO_FILE) {

                if($_FILES['img']['error'] !== UPLOAD_ERR_OK) {
                    error_log("Error al subir la imagen del administrador");
                    return false;
                }

                // Tamaño máximo de la foto es de 5 MB
                $max_img = 5 * 1024 * 1024;

                if($_FILES['img']['size'] > $max_img) {
                    error_log("La imagen supero el tamaño permitido");
                    return false;
                }

                // Ver si es una foto de verdad
                $info = new finfo(FILEINFO_MIME_TYPE);
                $tipo = $info->file($_FILES['img']['tmp_name']);

                $tipos_per = [
                    'image/jpeg' => 'jpg',
                    'image/png'  => 'png',
                    'image/webp' => 'webp',
                    'image/gif'  => 'gif'
                ];

                if(!array_key_exists($tipo, $tipos_per)) {
                    error_log("Tipo de imagen no permitido.");
                    return false;
                }

                if(getimagesize($_FILES['img']['tmp_name']) === false) {
                    error_log("El archivo no es una imagen permitida");
                    return false;
                }

                //Generar nombre para la imagen
                $extension = $tipos_per[$tipo];
                $nombre = bin2hex(random_bytes(16)) . '.' . $extension;

                //Guardar imagen
                $direccion_img = __DIR__ . '/../img/' . $nombre;

                if(!move_uploaded_file(
                    $_FILES['img']['tmp_name'],
                    $direccion_img
                )) {
                    error_log("No se pudo guardar la nueva imagen");
                    return false;
                }

                $imagen = '../img/' . $nombre;

                $cam[] = "imagen = ?";
                $datos[] = $imagen;
            }

            //Ver si pusieron algo en los campos
            if (count($cam) === 0) {
                return false;
            }

            // Actualizar los datos
            $sql = "UPDATE administradores SET "
                 . implode(", ", $cam)
                . " WHERE usuario = ?";

            $valores[] = $usuario_actual;

                $consulta = $conexion->prepare($sql);
                $consulta->execute($valores);

                return true;

        }catch (PDOException $e) {

                error_log(
                    "Error al modificar administrador en modificar_admin(): "
                    . $e->getMessage()
                );

                // Eliminar la imagen nueva si ocurrió un error
                if ($direccion_img !== null && is_file($direccion_img)) {
                    unlink($direccion_img);
                }

            return false;
        }
    }

    // Modificar aplicación
    function modificar_app($nombre_act, $nuevo_nombre = null, $des = null, $zon = null){
        global $conexion;

        try{

            //Vemos si la aplicación existe
            $sql = "SELECT COUNT(*) FROM aplicaciones WHERE nombre = ?";
            $consulta = $conexion->prepare($sql);
            $consulta->execute([$nombre_act]);

            if($consulta->fetchColumn() == 0){
                return false;
            }

            $cam = [];
            $datos = [];

            //Vemos si cambio el nombre
            if($nuevo_nombre !== null && trim($nuevo_nombre) !== ''){

                $nuevo_nombre = trim($nuevo_nombre);

                //Vemos si no hay otro igual
                $sql = "SELECT COUNT(*) FROM aplicaciones
                    WHERE nombre = ? AND nombre <> ?";

                $consulta = $conexion->prepare($sql);
                $consulta->execute([$nuevo_nombre, $nombre_act]);

                if($consulta->fetchColumn() > 0){
                    error_log("El nombre ya existe: " . $nuevo_nombre);
                    return false;
                }

                $cam[] = "nombre = ?";
                $datos[] = $nuevo_nombre;
            }

            //Vemos si quiero poner una descripción o cambiar
            if($des !== null && trim($des) !== ''){
                $cam[] = "descripcion = ?";
                $datos[] = trim($des);
            }

            //Ver si quiere cambiar la zona productiva
            if($zon !== null && $zon !== ''){
                $cam[] = "zona_productiva = ?";
                $datos[] = $zon;
            }

            //Si no hay cambios
            if(count($cam) === 0){
                return false;
            }

            //Actualizamos los campos que llegaron
            $sql = "UPDATE aplicaciones SET "
                 . implode(", ", $cam)
                 . " WHERE nombre = ?";

            $datos[] = $nombre_act;

            $consulta = $conexion->prepare($sql);
            $consulta->execute($datos);

            return true;

        }catch(PDOException $e){
            error_log("Error al modificar aplicación en modificar_app(): ". $e->getMessage());

            return false;
        }
    }

?>