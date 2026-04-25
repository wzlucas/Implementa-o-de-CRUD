CREATE TABLE IF NOT EXISTS montadoras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    pais VARCHAR(100) NOT NULL,
    ano_fundacao INT NOT NULL,
    website VARCHAR(255) NULL,
    logo VARCHAR(255) NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_usuario VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    perfil VARCHAR(20) NOT NULL DEFAULT 'usuario',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Inserindo várias montadoras famosas
INSERT INTO montadoras (nome, pais, ano_fundacao, website, logo)
VALUES
('Toyota', 'Japão', 1937, 'https://www.toyota.com', 'https://placehold.co/300x200'),
('Ford', 'Estados Unidos', 1903, 'https://www.ford.com', 'https://placehold.co/300x200'),
('Volkswagen', 'Alemanha', 1937, 'https://www.vw.com', 'https://placehold.co/300x200'),
('Honda', 'Japão', 1948, 'https://www.honda.com', 'https://placehold.co/300x200'),
('Chevrolet', 'Estados Unidos', 1911, 'https://www.chevrolet.com', 'https://placehold.co/300x200'),
('Mercedes-Benz', 'Alemanha', 1926, 'https://www.mercedes-benz.com', 'https://placehold.co/300x200'),
('BMW', 'Alemanha', 1916, 'https://www.bmw.com', 'https://placehold.co/300x200'),
('Hyundai', 'Coreia do Sul', 1967, 'https://www.hyundai.com', 'https://placehold.co/300x200'),
('Kia', 'Coreia do Sul', 1944, 'https://www.kia.com', 'https://placehold.co/300x200'),
('Nissan', 'Japão', 1933, 'https://www.nissan-global.com', 'https://placehold.co/300x200'),
('Peugeot', 'França', 1810, 'https://www.peugeot.com', 'https://placehold.co/300x200'),
('Renault', 'França', 1899, 'https://www.renault.com', 'https://placehold.co/300x200'),
('Fiat', 'Itália', 1899, 'https://www.fiat.com', 'https://placehold.co/300x200'),
('Ferrari', 'Itália', 1939, 'https://www.ferrari.com', 'https://placehold.co/300x200'),
('Lamborghini', 'Itália', 1963, 'https://www.lamborghini.com', 'https://placehold.co/300x200'),
('Mitsubishi', 'Japão', 1870, 'https://www.mitsubishi-motors.com', 'https://placehold.co/300x200'),
('Subaru', 'Japão', 1953, 'https://www.subaru.com', 'https://placehold.co/300x200'),
('Mazda', 'Japão', 1920, 'https://www.mazda.com', 'https://placehold.co/300x200'),
('Volvo', 'Suécia', 1927, 'https://www.volvocars.com', 'https://placehold.co/300x200'),
('Jaguar', 'Reino Unido', 1922, 'https://www.jaguar.com', 'https://placehold.co/300x200'),
('Land Rover', 'Reino Unido', 1948, 'https://www.landrover.com', 'https://placehold.co/300x200'),
('Tesla', 'Estados Unidos', 2003, 'https://www.tesla.com', 'https://placehold.co/300x200');

-- Usuário administrador para controle de acesso
INSERT INTO usuarios (nome_usuario, email, senha, perfil)
VALUES ('admin', 'admin@email.com', 
'$2y$10$TKh8H1.PfQx37YgCzwiKb.KjNyWgaHb9cbcoQgdIVFlYg7B77UdFm', 'admin');

-- admin@email.com 
-- senha: admin123
