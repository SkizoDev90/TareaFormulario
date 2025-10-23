<?php
    require_once 'configdb.php';
    require_once 'cargar.php'; 

    $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
    $sql="CREATE TABLE IF NOT EXISTS estudios (
        idEstudio TINYINT PRIMARY KEY AUTO_INCREMENT,
        nombreEstu VARCHAR(30) NOT NULL
    );
    CREATE TABLE IF NOT EXISTS estudios_usuario (
        idUsuario TINYINT,
        idEstudio TINYINT,
        PRIMARY KEY (idUsuario, idEstudio),
        FOREIGN KEY (idUsuario) REFERENCES registro_usu(idUsuario)ON DELETE CASCADE,
        FOREIGN KEY (idEstudio) REFERENCES estudios(idEstudio)ON DELETE CASCADE
    );";
    $conexion->multi_query($sql);
    $conexion->close(); /**cierro la conexion para liberar los datos y hacer otra query sino me crea conflicto*/

    $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
    $sqle = "SELECT*FROM estudios";
    $result=$conexion->query($sqle);
    if($result->num_rows == 0){
        $result->free();
        $sqleF="INSERT INTO estudios (nombreEstu)VALUES
            ('Graduado'),
            ('Bachiller'),
            ('Formacion Profesional'),
            ('Licenciatura')
        ;";
        $conexion->query($sqleF);
    }
    $conexion->close();
?>  