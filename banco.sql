CREATE DATABASE quiz_pentest;

USE quiz_pentest;

CREATE TABLE resultados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    pontuacao INT NOT NULL,
    resultado VARCHAR(50) NOT NULL,
    data_realizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);