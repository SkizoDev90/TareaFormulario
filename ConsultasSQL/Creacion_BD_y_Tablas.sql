CREATE DATABASE IF NOT EXISTS registro_usuario;
USE registro_usuario;

CREATE TABLE temas (
    idTema TINYINT PRIMARY KEY AUTO_INCREMENT,
    nombreTema VARCHAR(30) NOT NULL
);

CREATE TABLE estudios (
    idEstudio TINYINT PRIMARY KEY AUTO_INCREMENT,
    nombreEstu VARCHAR(30) NOT NULL
);

CREATE TABLE registro_usu (
    idUsuario TINYINT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(30) NOT NULL,
    apellidos VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    fechaNac DATE NULL,
    tlf CHAR(9) UNIQUE NOT NULL,
    sex CHAR(6) NULL,
    pwd VARCHAR(50) NOT NULL,
    idTema TINYINT,
    FOREIGN KEY (idTema) REFERENCES temas(idTema)
);
CREATE TABLE estudios_esuario (
    idUsuario TINYINT,
    idEstudio TINYINT,
    PRIMARY KEY (idUsuario, idEstudio),
    FOREIGN KEY (idUsuario) REFERENCES registro_usu(idUsuario),
    FOREIGN KEY (idEstudio) REFERENCES estudios(idEstudio)
);
