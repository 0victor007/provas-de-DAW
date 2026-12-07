-- Banco de dados do sistema do albergue
CREATE DATABASE IF NOT EXISTS albergue CHARACTER SET utf8mb4;
USE albergue;

-- Clientes do albergue
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    senha VARCHAR(255) NOT NULL
);

-- Administradores do albergue (login do admin.html)
CREATE TABLE administradores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    senha VARCHAR(255) NOT NULL
);

-- Quartos do albergue
CREATE TABLE quartos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    numero VARCHAR(10) NOT NULL,
    descricao VARCHAR(200)
);

-- Camas de cada quarto (status: livre ou ocupada)
CREATE TABLE camas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    quarto_id INT NOT NULL,
    codigo_cama VARCHAR(10) NOT NULL,
    status VARCHAR(10) NOT NULL DEFAULT 'livre',
    FOREIGN KEY (quarto_id) REFERENCES quartos(id)
);

-- Reservas feitas pelos clientes
CREATE TABLE agendamentos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    usuario_id INT NOT NULL,
    cama_id INT NOT NULL,
    data_checkin DATE NOT NULL,
    data_checkout DATE NOT NULL,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (cama_id) REFERENCES camas(id)
);

-- Dados de teste
-- Administrador de teste: admin@albergue.com / senha admin123
INSERT INTO administradores (nome, email, senha) VALUES
('Administrador', 'admin@albergue.com', '$6$admin001$6QQBDArl.DZp6k00WeD851NshbemYxaTTBr6yR1rU8XAxoRCatiBN1OSXJfKAQ5LuL06SInz8MAV0TYFeOOfH/');

-- Cliente de teste: maria@email.com / senha 123456
INSERT INTO usuarios (nome, email, senha) VALUES
('Maria Silva', 'maria@email.com', '$6$albergue1$EhLYyUYb4OajFQPTdA5WYIhUiRtqIbk.90RmRGT0t2CKwyIiobCLU9NycQeUdlz8vA4tq5iwb.a18wlWjhGYY1');

INSERT INTO quartos (numero, descricao) VALUES
('101', 'Quarto misto com 4 camas'),
('102', 'Quarto feminino com 2 camas'),
('201', 'Quarto misto com 6 camas');

INSERT INTO camas (quarto_id, codigo_cama, status) VALUES
(1, 'A1', 'livre'),
(1, 'A2', 'livre'),
(1, 'A3', 'ocupada'),
(2, 'B1', 'livre'),
(2, 'B2', 'livre'),
(3, 'C1', 'livre');

INSERT INTO agendamentos (usuario_id, cama_id, data_checkin, data_checkout) VALUES
(1, 1, '2027-01-10', '2027-01-15'),
(1, 4, '2027-02-01', '2027-02-05');
