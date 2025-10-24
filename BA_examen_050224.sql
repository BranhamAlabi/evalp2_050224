CREATE DATABASE BA_examen_050224;
USE BA_examen_050224;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) NOT NULL UNIQUE,
  contrasena VARCHAR(255) NOT NULL
);

INSERT INTO usuarios (usuario, contrasena)
VALUES ('admin', MD5('12345'));
