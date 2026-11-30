CREATE DATABASE IF NOT EXISTS agendamento_camas CHARACTER SET utf8mb4;
USE agendamento_camas;

CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    senha VARCHAR(100) NOT NULL
);

CREATE TABLE camas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    descricao VARCHAR(100) NOT NULL
);

CREATE TABLE agendamentos (
    ID INT PRIMARY KEY AUTO_INCREMENT,
    DT_inicio DATETIME NOT NULL,
    DT_fim DATETIME NOT NULL,
    ID_cama INT NOT NULL,
    ID_cliente INT NOT NULL,
    FOREIGN KEY (ID_cama) REFERENCES camas(id),
    FOREIGN KEY (ID_cliente) REFERENCES usuarios(id)
);

INSERT INTO usuarios (nome, email, senha) VALUES
('Maria Silva', 'maria@email.com', '123456'),
('João Souza', 'joao@email.com', '123456');

INSERT INTO camas (descricao) VALUES
('Cama 01'),
('Cama 02'),
('Cama 03');

INSERT INTO agendamentos (DT_inicio, DT_fim, ID_cama, ID_cliente) VALUES
('2026-12-01 08:00:00', '2026-12-01 10:00:00', 1, 1),
('2026-12-01 10:00:00', '2026-12-01 12:00:00', 2, 2);
