<?php
    require_once 'configdb.php';
    
    class Select{
        public function cargarDatos(){
            $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
            $sql = "SELECT * FROM temas;";
            $resultado = $conexion->query($sql);
            $conexion->close();
            return $resultado;
        }
    }
    class Check{
        public function cargarCheck(){
            $conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD, BBDD);
            $sql = "SELECT * FROM estudios;";
            $resultado = $conexion->query($sql);
            $conexion->close();
            return $resultado;
        }
    }
?>