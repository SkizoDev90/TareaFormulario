<?php
    class Instalacion extends Conexion{
        public function añadirTablas(){
            try{
                $sql="CREATE DATABASE IF NOT EXISTS usuario;";
                $this->conexion->query($sql);
                $this->conexion->select_db("usuario");
                /*añadimos la tabla temas*/
                $sql="CREATE TABLE if NOT EXISTS temas(
                    idTema TINYINT PRIMARY KEY AUTO_INCREMENT,
                    nombreTema VARCHAR(30) NOT NULL
                    );";
                $this->conexion->query($sql);

                /*añadimos la tabla estudios*/
                $sql="CREATE TABLE if NOT EXISTS estudios(
                    idEstudio TINYINT PRIMARY KEY AUTO_INCREMENT,
                    nombreEstu VARCHAR(30) NOT NULL
                    );";
                $this->conexion->query($sql);

                /*añadimos la tabla generos*/
                $sql="CREATE TABLE if NOT EXISTS generos(
                    idGenero TINYINT PRIMARY KEY AUTO_INCREMENT,
                    nomGenero VARCHAR (30) NOT NULL
                    );";
                $this->conexion->query($sql);

                /*añadimos la tabla registro*/
                $sql="CREATE TABLE if NOT EXISTS registro(
                    idUsuario TINYINT PRIMARY KEY AUTO_INCREMENT,
                    nombre VARCHAR(30) NOT NULL,
                    apellidos VARCHAR(50) NOT NULL,
                    email VARCHAR(100) UNIQUE NOT NULL,
                    fechaNac DATE NULL,
                    tlf CHAR(9) UNIQUE NOT NULL,
                    sex CHAR(6) NULL,
                    pwd VARCHAR(50) NOT NULL,
                    idTema TINYINT,
                    idGenero TINYINT, 
                    FOREIGN KEY (idTema) REFERENCES temas(idTema),
                    FOREIGN KEY (idGenero) REFERENCES generos(idGenero)
                );";
                $this->conexion->query($sql);

                /*añadimos la tabla intermedia*/
                $sql="CREATE TABLE if NOT EXISTS estudios_usuario(
                    idUsuario TINYINT,
                    idEstudio TINYINT,
                    PRIMARY KEY (idUsuario, idEstudio),
                    FOREIGN KEY (idUsuario) REFERENCES registro(idUsuario),
                    FOREIGN KEY (idEstudio) REFERENCES estudios(idEstudio)
                );";
                $this->conexion->query($sql);
                return true;
            }catch(mysqli_sql_exception $error){
                echo $error;
                return false;
            }
        }
        public function añadirFilas(){
            $this->conexion->select_db("usuario");
            try{
                $sql="Select*from temas";
                $result=$this->conexion->query($sql);
                if($result->num_rows == 0){
                    /*Inser para temas */
                    $sql='INSERT INTO temas (nombreTema)VALUES
                        ("Procesos de Desertización"),
                        ("Cambios geopolíticos en el planeta"),
                        ("Conectividad"),
                        ("Cambio climático global");';
                    $this->conexion->query($sql);
                }
                $sql="Select*from estudios";
                $result=$this->conexion->query($sql);
                if($result->num_rows == 0){
                    /*Inser para estudios*/
                    $sql='INSERT INTO estudios (nombreEstu)VALUES
                        ("Graduado"),
                        ("Bachiller"),
                        ("Formacion Profesional"),
                        ("Licenciatura");';
                    $this->conexion->query($sql);
                }
                $sql="Select*from generos";
                $result=$this->conexion->query($sql);
                if($result->num_rows == 0){
                    /*Inser para genero*/
                    $sql='INSERT INTO generos (nomGenero)VALUES
                        ("Masculino"),
                        ("Femenino"),
                        ("Otros");';
                    $this->conexion->query($sql);
                }
                return true;
            }catch(mysqli_sql_exception $error){
                echo $error;
                return false;
            }
        }           
    }
?>  