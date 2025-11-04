<?php
    class Cargar extends Conexion{
        public function cargarDatos(){
            $this->conexion->select_db("usuario");
            $sql = "SELECT * FROM temas;";
            $resultado = $this->conexion->query($sql);
            while($fila=$resultado->fetch_assoc()){
                echo '<option value="'.$fila['idTema'].'">'.$fila['nombreTema'].'</option>';
            };
        }
        public function cargarCheck(){
            $this->conexion->select_db("usuario");
            $sql = "SELECT * FROM estudios;";
            $resultado = $this->conexion->query($sql);
            while($fila=$resultado->fetch_assoc()){
                echo '<input type="checkbox" name="estudios[]" value="'.$fila['idEstudio'].'">'.$fila['nombreEstu'].'<br>';
            }
        }
        public function cargarGenero(){
            $this->conexion->select_db("usuario");
            $sql = "SELECT * FROM generos;";
            $resultado = $this->conexion->query($sql);
            while($fila=$resultado->fetch_assoc()){
                echo '<input type="radio" name="genero" value="'.$fila["idGenero"].'">'.$fila["nomGenero"].'<br>';
            }
        }
    }
?>