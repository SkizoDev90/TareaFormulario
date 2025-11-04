CREATE DATABASE IF NOT EXISTS usuario;
USE usuario;

CREATE TABLE IF NOT EXISTS temas(
    idTema TINYINT PRIMARY KEY AUTO_INCREMENT,
    nombreTema VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS estudios(
    idEstudio TINYINT PRIMARY KEY AUTO_INCREMENT,
    nombreEstu VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS generos(
    idGenero TINYINT PRIMARY KEY AUTO_INCREMENT,
    nomGenero VARCHAR(30) NOT NULL
);

CREATE TABLE IF NOT EXISTS registro(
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
    FOREIGN KEY (idTema) REFERENCES temas(idTema)
        ON DELETE SET NULL ON UPDATE CASCADE,
    FOREIGN KEY (idGenero) REFERENCES generos(idGenero)
        ON DELETE SET NULL ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS estudios_usuario(
    idUsuario TINYINT,
    idEstudio TINYINT,
    PRIMARY KEY (idUsuario, idEstudio),
    FOREIGN KEY (idUsuario) REFERENCES registro(idUsuario)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (idEstudio) REFERENCES estudios(idEstudio)
        ON DELETE CASCADE ON UPDATE CASCADE
);

INSERT INTO temas (nombreTema) VALUES
    ("Procesos de Desertización"),
    ("Cambios geopolíticos en el planeta"),
    ("Conectividad"),
    ("Cambio climático global");

INSERT INTO estudios (nombreEstu) VALUES
    ("Graduado"),
    ("Bachiller"),
    ("Formacion Profesional"),
    ("Licenciatura");

INSERT INTO generos (nomGenero) VALUES
    ("Masculino"),
    ("Femenino"),
    ("Otros");
