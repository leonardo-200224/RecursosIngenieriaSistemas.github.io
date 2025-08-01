  -- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-05-2021 a las 13:46:05
-- Versión del servidor: 10.4.14-MariaDB
-- Versión de PHP: 7.4.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;    
SET time_zone = "+00:00";

        
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `GRUSB`
--


--
-- Estructura de tabla para la tabla `User_STATUS`
--

DROP TABLE if EXISTS `detalle_permisos`, `estado`, `permisos`, `users`,`ASIGNATURAS`, `PROGRAMAS`, `INSTRUCCION` , `DOCUMENTACION`, `IMGBG`;

CREATE TABLE estado(
  Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  Estado varchar(45) NOT NULL
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

insert into estado (id, Estado) VALUES
(1,"pendiente"),
(2,"activo"),
(3,"innactivo");

--
-- Estructura de tabla para la tabla `PERMISOS`
--
CREATE TABLE permisos (
  Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre varchar(50) NOT NULL,
  tipo int NOT NULL
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO permisos (nombre, tipo) VALUES
('Configuracion', 1),
('Usuarios', 2),
('Cambiar Contraseña', 3),
('Añadir Contenido', 4),
('Modificar Contenido', 5),
('Eliminar Contenido', 6);

--
-- Estructura de tabla para la tabla `USER`
--
CREATE TABLE Users(
  Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre varchar(150) DEFAULT "",
  Usuario varchar(45) DEFAULT NULL UNIQUE,
  Pass varchar(45) DEFAULT NULL,
  Id_Estado_fk INT DEFAULT 1,
  FOREIGN KEY (Id_Estado_fk) REFERENCES estado(ID) on delete cascade on update cascade
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

/** contraseña admin adminpass12345**/

INSERT INTO Users (Id, Usuario,nombre, pass, Id_Estado_fk) VALUES
(1, 'admin','admin', '40f8088c04040df65f1478291b4f384b', 2);




--
-- Estructura de tabla para la tabla `detalle_permisos`
--

CREATE TABLE detalle_permisos (
  Id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  id_usuario int NOT NULL,
  id_permiso int NOT NULL,

  FOREIGN KEY (id_usuario) REFERENCES Users (ID) on delete cascade on update cascade,
  FOREIGN KEY (id_permiso) REFERENCES permisos(ID) on delete cascade on update cascade
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO detalle_permisos ( id_usuario, id_permiso) VALUES
( 1, 1),
( 1, 2),
( 1, 3),
( 1, 4),
( 1, 5),
( 1, 6);
CREATE TABLE IMGBG(
  ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ENLACE varchar(150) NOT NULL
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO IMGBG (ENLACE) VALUES 
('https://img.freepik.com/fotos-premium/textura-poliester-tela-tela-color-azul-oscuro-fondo-textil_35977-3862.jpg'),
('https://qph.cf2.quoracdn.net/main-qimg-68c4f7f7555f6e5e2e2cbdfed6c4d60a-lq'),
('https://cdn.pixabay.com/photo/2016/12/26/13/47/dark-1932208_1280.jpg'),
('https://es-blog.simplified.com/wp-content/uploads/blog/hot-pink-1024x533-2.png'),
('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRDNXyZeZtqeHfSxTCwPhqdYvo6bWg8kOvquQ&usqp=CAU'),
('https://www.caosyciencia.com/wp-content/uploads/2023/10/significado-del-color-violeta-1024x683.jpg'),
('https://img.freepik.com/fotos-premium/fondo-color-verde-menta-claro_190474-598.jpg'),
('https://img.freepik.com/vector-gratis/fondo-esmeralda-acuarela_23-2150266291.jpg'),
('https://i.pinimg.com/736x/3c/90/68/3c9068bfdf2c139d51b2ff89ed40a874.jpg');

CREATE TABLE ASIGNATURAS(
  ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  NOMBRE_ASIG varchar(50) NOT NULL UNIQUE,
  img_fk int DEFAULT 1,
  Id_Estado_fk INT DEFAULT 3,
  FOREIGN KEY (img_fk) REFERENCES IMGBG(ID) on delete cascade on update cascade,
  FOREIGN KEY (Id_Estado_fk) REFERENCES estado(ID) on delete cascade on update cascade
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

insert into ASIGNATURAS (NOMBRE_ASIG, img_fk,Id_Estado_fk) VALUES 
    ('ALGORITMIA Y PROGRAMACIÓN',1,2),
    ('ESTRUCTURA DE DATOS',2,2),
    ('BASES DE DATOS',3,2),
    ('REDES Y COMUNICACIONES',4,2),
    ('ARQUITECTURA DE SOFTWARE',5,2),
    ('INTELIGENCIA ARTIFICIAL',6,2),
    ('TECNOLOGÍAS WEB',7,2),
    ('ANÁLISIS NUMÉRICO',8,2),
    ('ARQUITECTURA DEL COMPUTADOR',9,2);


CREATE TABLE PROGRAMAS(
  ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  NOMBRE varchar(50) NOT NULL,
  ENLACE varchar(150) NOT NULL,
  id_ASIG int not null,
  FOREIGN key (id_ASIG) REFERENCES ASIGNATURAS(id) on delete cascade on update cascade
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO PROGRAMAS (NOMBRE,ENLACE,id_ASIG) VALUES 
                ('Visual Studio Code (VS Code)','https://code.visualstudio.com/',1),
                ('Git y GitHub','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',1),
                ('Ubuntu (Linux)','https://ubuntu.com/',1),('Visual Studio Code (VS Code)','https://code.visualstudio.com/',2),
('NetBeans','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',2),
('Visualgo','https://ubuntu.com/',2),
('MySQL','https://www.mysql.com/',3),
('Oracle','https://www.oracle.com/',3),
('PostgreSQL','https://www.postgresql.org/',3),
('Visual Studio Code (VS Code)','https://code.visualstudio.com/',4),
('Git y GitHub','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',4),
('Ubuntu (Linux)','https://ubuntu.com/',4),
('Visual Studio Code (VS Code)','https://code.visualstudio.com/',5),
('Git y GitHub','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',5),
('Ubuntu (Linux)','https://ubuntu.com/',5),
('Visual Studio Code (VS Code)','https://code.visualstudio.com/',6),
('Git y GitHub','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',6),
('Ubuntu (Linux)','https://ubuntu.com/',6),
('Visual Studio Code (VS Code)','https://code.visualstudio.com/',7),
('Git y GitHub','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',7),
('Ubuntu (Linux)','https://ubuntu.com/',7),
('Visual Studio Code (VS Code)','https://code.visualstudio.com/',8),
('Git y GitHub','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',8),
('Ubuntu (Linux)','https://ubuntu.com/',8),
('Visual Studio Code (VS Code)','https://code.visualstudio.com/',9),
('Git y GitHub','https://docs.github.com/en/get-started/start-your-journey/about-github-and-git',9),
('Ubuntu (Linux)','https://ubuntu.com/',9);


CREATE TABLE INSTRUCCION(
  ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  NOMBRE varchar(50) NOT NULL,
  ENLACE varchar(150) NOT NULL,
  id_ASIG int not null,
  FOREIGN key (id_ASIG) REFERENCES ASIGNATURAS(id) on delete cascade on update cascade
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO INSTRUCCION (NOMBRE,ENLACE,id_ASIG) VALUES
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',1),
('Git y GitHub','https://www.youtube.com/embed/jdXKwLNUfmg',1),
('Ubuntu (Linux)','https://www.youtube.com/embed/Q8yKlcUZveE',1),
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',2),
('NetBeans','https://www.youtube.com/embed/jdXKwLNUfmg',2),
('Visualgo','https://www.youtube.com/embed/Q8yKlcUZveE',2),
('PostgreSQL','https://www.youtube.com/embed/cHGaDfzJyY4',3),
('Oracle','https://www.youtube.com/embed/_ePJqeQ-eWg',3),
('MySQL','https://www.youtube.com/embed/_K2nOYwOq1E',3),
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',4),
('Git y GitHub','https://www.youtube.com/embed/jdXKwLNUfmg',4),
('Ubuntu (Linux)','https://www.youtube.com/embed/Q8yKlcUZveE',4),
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',5),
('Git y GitHub','https://www.youtube.com/embed/jdXKwLNUfmg',5),
('Ubuntu (Linux)','https://www.youtube.com/embed/Q8yKlcUZveE',5),
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',6),
('Git y GitHub','https://www.youtube.com/embed/jdXKwLNUfmg',6),
('Ubuntu (Linux)','https://www.youtube.com/embed/Q8yKlcUZveE',6),
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',7),
('Git y GitHub','https://www.youtube.com/embed/jdXKwLNUfmg',7),
('Ubuntu (Linux)','https://www.youtube.com/embed/Q8yKlcUZveE',7),
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',8),
('Git y GitHub','https://www.youtube.com/embed/jdXKwLNUfmg',8),
('Ubuntu (Linux)','https://www.youtube.com/embed/Q8yKlcUZveE',8),
('Visual Studio Code (VS Code)','https://www.youtube.com/embed/X_Z7d04x9-E',9),
('Git y GitHub','https://www.youtube.com/embed/jdXKwLNUfmg',9),
('Ubuntu (Linux)','https://www.youtube.com/embed/Q8yKlcUZveE',9);

CREATE TABLE DOCUMENTACION(
  ID INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  NOMBRE varchar(50) NOT NULL,
  ENLACE varchar(150) NOT NULL,
  ICON varchar(150),
  id_ASIG int not null,
  FOREIGN key (id_ASIG) REFERENCES ASIGNATURAS(id) on delete cascade on update cascade
)ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO DOCUMENTACION (NOMBRE,ENLACE,ICON,id_ASIG) VALUES 
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',1),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',1),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',1),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',1),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',1),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',1),
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',2),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',2),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',2),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',2),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',2),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',2),
('PostgreSQL - Documentación Oficial','https://www.postgresql.org/about/press/presskit16/es/','https://www.postgresql.org/media/img/about/press/elephant.png',3),
('MySQL - Documentación Oficial','https://dev.mysql.com/doc/','https://www.mysql.com/common/logos/logo-mysql-170x115.png',3),
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',4),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',4),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',4),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',4),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',4),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',4),
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',5),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',5),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',5),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',5),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',5),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',5),
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',6),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',6),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',6),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',6),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',6),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',6),
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',7),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',7),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',7),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',7),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',7),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',7),
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',8),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',8),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',8),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',8),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',8),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',8),
('Visual Studio Code (VS Code) - Documentación Oficial','https://code.visualstudio.com/docs','https://code.visualstudio.com/assets/images/code-stable.png',9),
('Visual Studio Code (VS Code) - Curso Gratuito','https://www.inars.net/blog/curso-visual-studio-code','https://code.visualstudio.com/assets/images/code-stable.png',9),
('Git y GitHub - Documentación Oficial de Git','https://git-scm.com/doc','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',9),
('Git y GitHub - Guía de GitHub','https://docs.github.com/es','https://git-scm.com/images/logos/downloads/Git-Logo-2Color.png',9),
('Ubuntu (Linux) - Tutoriales de Ubuntu','https://ubuntu.com/tutorials','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',9),
('Ubuntu (Linux) - Documentación de Ubuntu','https://help.ubuntu.com/','https://assets.ubuntu.com/v1/29985a98-ubuntu-logo32.png',9);