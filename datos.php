<?php   
        include 'configdb.php'; 
        $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);

        $name = $_POST["named"];
        $aped = $_POST["aped"];
        $mail = $_POST["mail"];
        $genero = $_POST["genero"];
        $temas = $_POST['temas'];
        $estudios = $_POST["estudios"];
        $fech = $_POST["fech"];
        $phone = $_POST["phone"];
        $pwd = $_POST["pwd"];
        $pwdC = $_POST["pwdC"];
        $legal = $_POST["legal"];

        if(empty($name)){echo "Nombre no introducido"."<br>";}
        if(empty($aped)){echo "Apellido no introducido"."<br>";}
        if(empty($mail)){echo "email no introducido"."<br>";}
        if(empty($fech)){echo "No hay fecha seleccionada"."<br>";}
        if(empty($phone)){echo "Telefono no introducido"."<br>";}
        if(empty($genero)){echo "Genero no seleccionado"."<br>";}
        if(!isset($temas)){echo "No hay tema seleccionado"."<br>";}
        if(!isset($estudios)){echo "No hay estudio seleccionado"."<br>";}
        if(empty($pwd)){
            echo "Contraseña no introducida"."<br>";

        }else if(empty($pwdC)){
            echo "Confirme contraseña"."<br>";
        }else if($pwd == $pwdC){
            echo "Contraseña correcta"."<br>";
        }else{
            echo "Contraseña incorrecta"."<br>";
        }
        if(empty($legal)){echo "Debe aceptar los terminos"."<br>";}
/*//Forzar a que el check este marcado
        //comprobamos que esten todos los campos bien y si lo estan procedemos a a insertar
        if(!empty($name) && !empty($aped) && isset($temas) && !empty($mail) && !empty($phone) && (!empty($pwdC) && $pwd == $pwdC) && !empty($legal) ){
            //si hay algo en el array del check 
            if(isset($estudios)){
                //comprobamos si es null para los valores
                $fecha = empty($fech) ? "NULL" : "'$fech'";
                $valor_genero = empty($genero) ? "NULL" : "'$genero'";
                $sql="INSERT INTO registro_usu (nombre,apellidos,email,fechaNac,tlf,sex,pwd,idTema)VALUES('".$name."','".$aped."','".$mail."',".$fecha.",'".$phone."',".$valor_genero.",'".$pwd."',".$temas.");";
                if($conexion->query($sql)){
                    if($conexion->affected_rows > 0){
                        //buscamos el id que corresponde con el nombre introducido
                            $ultimoId=$conexion->insert_id;
                            //recorremos $estudios ya que es un array y vamos insertando tantas filas como elementos del array
                            foreach($estudios as $valor){
                                $sqlE = "INSERT INTO estudios_usuario (idUsuario,idEstudio) VALUES (".$ultimoId.",".$valor.");";
                                //Si por lo que sea no se hace la query devuelve el error
                                if(!$resultado=$conexion->query($sqlE)){echo "Error: ". $conexion->error;};
                            };
                            echo "Registro Completado";
                    }else{
                        echo "Error: Al buscar por ese nombre";
                    };
                }else{
                    echo "No se han realizado cambios";
                };
            }else{
                echo "Debes Ingresar la titulacion";
            };
        }else{
            echo "Error: Al introducir datos";
        };*/
//permitir check vacios
    if(!empty($name) && !empty($aped) && isset($temas) && !empty($mail) && !empty($phone) && (!empty($pwdC) && $pwd == $pwdC) && !empty($legal) ){
            //si hay algo en el array del check 
                $fecha = empty($fech) ? "NULL" : "'$fech'";
                $valor_genero = empty($genero) ? "NULL" : "'$genero'";
                $sql="INSERT INTO registro_usu (nombre,apellidos,email,fechaNac,tlf,sex,pwd,idTema)VALUES('".$name."','".$aped."','".$mail."',".$fecha.",'".$phone."',".$valor_genero.",'".$pwd."',".$temas.");";
                if($conexion->query($sql)){
                    if($conexion->affected_rows > 0){
                        //si tenemos estudios los introducimos sino nada
                        if(isset($estudios)){
                            //buscamos el id que corresponde con el nombre introducido
                            $ultimoId=$conexion->insert_id;
                            //recorremos $estudios ya que es un array y vamos insertando tantas filas como elementos del array
                            foreach($estudios as $valor){
                                $sqlE = "INSERT INTO estudios_usuario (idUsuario,idEstudio) VALUES (".$ultimoId.",".$valor.");";
                                //Si por lo que sea no se hace la query devuelve el error
                                if(!$resultado=$conexion->query($sqlE)){echo "Error: ". $conexion->error;};
                            };
                            echo "Registro Completado";
                        }
                    }else{
                        echo "Error: Al buscar por ese nombre";
                    };
                }else{
                    echo "No se han realizado cambios";
                };
        }else{
            echo "Error: Al introducir datos";
        };
?>