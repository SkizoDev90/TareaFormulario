<?php
    require_once 'configdb.php';
    class Conexion{        
        protected $conexion;
        public function __construct() {
            try{
                $this->conexion = new mysqli(SERVIDOR, USUARIO, PASSWORD,BD);
            }catch(mysqli_sql_exception $error){
                echo $error;
            }
        }
    }
?>