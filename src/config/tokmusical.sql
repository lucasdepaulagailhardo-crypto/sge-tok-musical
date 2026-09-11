CREATE DATABASE IF NOT EXISTS tokmusical;

USE tokmusical;


CREATE TABLE IF NOT EXISTS Curso (
ID_curso INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Nome_curso VARCHAR(30) NOT NULL,
Status_curso ENUM('ATIVO', 'INATIVO') NOT NULL
);

CREATE TABLE IF NOT EXISTS Professor (
ID_professor INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Senha_professor VARCHAR(256) NOT NULL,
Email_professor VARCHAR(100) NOT NULL UNIQUE,
Nome_professor VARCHAR(80) NOT NULL,
Telefone_professor VARCHAR(15) NOT NULL,
Status_professor ENUM('ATIVO', 'INATIVO') NOT NULL,
Tipo_professor ENUM('ADM', 'PROF') NOT NULL
);

CREATE TABLE IF NOT EXISTS Aluno (
ID_aluno INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
RG_aluno VARCHAR(12) NOT NULL UNIQUE,
Endereco_aluno VARCHAR(50) NOT NULL,
Cpf_aluno VARCHAR(14) NOT NULL UNIQUE,
Telefone_aluno VARCHAR(15) NOT NULL,
Data_matricula DATE NOT NULL,
Data_nascimento DATE NOT NULL,
Telefone_responsavel VARCHAR(15),
Nome_responsavel VARCHAR(80),
Status_aluno ENUM('ATIVO', 'INATIVO') NOT NULL,
Nome_aluno VARCHAR(80) NOT NULL
);



CREATE TABLE IF NOT EXISTS Aula (
ID_aula INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Dia_semana VARCHAR(13) NOT NULL,
Horario_final TIME NOT NULL,
Horario_inicio TIME NOT NULL,
Status_aula ENUM('ATIVO', 'INATIVO') NOT NULL,
COD_aluno INT NOT NULL,
FOREIGN KEY (COD_aluno) REFERENCES Aluno(ID_aluno),
COD_professor INT NOT NULL, 
FOREIGN KEY (COD_professor) REFERENCES Professor (ID_professor),
COD_curso INT NOT NULL,
FOREIGN KEY (COD_curso) REFERENCES Curso (ID_curso)
)ENGINE=INNODB;

CREATE TABLE IF NOT EXISTS Pagamento (
ID_pagamento INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Valor DECIMAL(10,2) NOT NULL,
Data_vencimento DATE NOT NULL,
Data_pagamento DATE NOT NULL,
Mes_referencia DATE NOT NULL,
COD_aula INT NOT NULL,
FOREIGN KEY (COD_aula) REFERENCES Aula(ID_aula)
)ENGINE=INNODB;

INSERT INTO Professor (
    Senha_professor,
    Email_professor,
    Nome_professor,
    Telefone_professor,
    Status_professor,
    Tipo_professor
)
VALUES (
    '$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O',
    'miguel@email.com',
    'Miguel Amendola',
    '(17)99999-9999',
    'ATIVO',
    'ADM'
);

INSERT INTO Professor (
    Senha_professor,
    Email_professor,
    Nome_professor,
    Telefone_professor,
    Status_professor,
    Tipo_professor
)
VALUES (
    '$2y$10$xWP1vb8X4DUG5qgzSKPr7.yYgj8MzsC7cYOqIhN9f8Vf7jiEy1LTS',
    'josesabinoddd04@gmail.com',
    'José Sabino',
    '(17)38576-3079',
    'ATIVO',
    'PROF'
);

/* Senha pós alteração de senha (Hash): 12345678 */

ALTER TABLE Professor 
	ADD token_hash VARCHAR(64) NULL DEFAULT NULL,
	ADD token_hash_expiracao DATETIME DEFAULT NULL,
	ADD UNIQUE (token_hash);

-- 1. Inserindo Cursos (4 Cursos)
INSERT INTO Curso (Nome_curso, Status_curso) VALUES
('Violão', 'ATIVO'),
('Piano', 'ATIVO'),
('Bateria', 'ATIVO'),
('Canto', 'ATIVO');

-- 2. Inserindo Professores (3 novos professores para somar aos que você já criou)
INSERT INTO Professor (
    Senha_professor, 
    Email_professor, 
    Nome_professor, 
    Telefone_professor, 
    Status_professor, 
    Tipo_professor
) VALUES
('$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O', 'carlos.guitarra@email.com', 'Carlos Eduardo', '(17)98111-2233', 'ATIVO', 'PROF'),
('$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O', 'mariana.piano@email.com', 'Mariana Costa', '(17)98222-3344', 'ATIVO', 'PROF'),
('$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O', 'lucas.bateria@email.com', 'Lucas Ferreira', '(17)98333-4455', 'ATIVO', 'PROF');

-- 3. Inserindo Alunos (9 Alunos)
INSERT INTO Aluno (
    RG_aluno, Endereco_aluno, Cpf_aluno, Telefone_aluno, 
    Data_matricula, Data_nascimento, Telefone_responsavel, 
    Nome_responsavel, Status_aluno, Nome_aluno
) VALUES
('11.111.111-1', 'Rua das Flores, 100', '111.111.111-11', '(17)99101-0001', '2026-01-10', '2008-03-12', '(17)99101-0000', 'Roberto Silva', 'ATIVO', 'Lucas Silva'),
('22.222.222-2', 'Av. Brasil, 250', '222.222.222-22', '(17)99102-0002', '2026-01-15', '2010-06-25', '(17)99102-0000', 'Fernanda Oliveira', 'ATIVO', 'Beatriz Oliveira'),
('33.333.333-3', 'Rua São Paulo, 80', '333.333.333-33', '(17)99103-0003', '2026-01-20', '1998-11-05', NULL, NULL, 'ATIVO', 'Gabriel Souza'),
('44.444.444-4', 'Rua Bahia, 55', '444.444.444-44', '(17)99104-0004', '2026-02-01', '2009-01-18', '(17)99104-0000', 'Marcos Santos', 'ATIVO', 'Juliana Santos'),
('55.555.555-5', 'Av. Central, 1200', '555.555.555-55', '(17)99105-0005', '2026-02-03', '2007-09-30', '(17)99105-0000', 'Patrícia Lima', 'ATIVO', 'Enzo Lima'),
('66.666.666-6', 'Rua do Café, 310', '666.666.666-66', '(17)99106-0006', '2026-02-05', '1995-04-14', NULL, NULL, 'ATIVO', 'Camila Rocha'),
('77.777.777-7', 'Rua Projetada, 12', '777.777.777-77', '(17)99107-0007', '2026-02-10', '2011-12-01', '(17)99107-0000', 'Ricardo Almeida', 'ATIVO', 'Pedro Almeida'),
('88.888.888-8', 'Av. Saudade, 400', '888.888.888-88', '(17)99108-0008', '2026-02-12', '2002-07-22', NULL, NULL, 'ATIVO', 'Sofia Mendes'),
('99.999.999-9', 'Rua Paraná, 95', '999.999.999-99', '(17)99109-0009', '2026-02-15', '2012-08-10', '(17)99109-0000', 'Vanessa Martins', 'ATIVO', 'Matheus Martins');

-- 4. Inserindo Aulas (7 Aulas com duração exata de 50 minutos)
INSERT INTO Aula (
    Dia_semana, Horario_inicio, Horario_final, Status_aula, 
    COD_aluno, COD_professor, COD_curso
) VALUES
-- Aula 1: 08:00 às 08:50 (50 min)
('Segunda-feira', '08:00:00', '08:50:00', 'ATIVO', 1, 1, 1),

-- Aula 2: 09:00 às 09:50 (50 min)
('Segunda-feira', '09:00:00', '09:50:00', 'ATIVO', 2, 2, 2),

-- Aula 3: 10:00 às 10:50 (50 min)
('Terça-feira',   '10:00:00', '10:50:00', 'ATIVO', 3, 3, 3),

-- Aula 4: 14:00 às 14:50 (50 min)
('Quarta-feira',  '14:00:00', '14:50:00', 'ATIVO', 4, 4, 4),

-- Aula 5: 15:00 às 15:50 (50 min)
('Quinta-feira',  '15:00:00', '15:50:00', 'ATIVO', 5, 5, 1),

-- Aula 6: 16:00 às 16:50 (50 min)
('Sexta-feira',   '16:00:00', '16:50:00', 'ATIVO', 6, 1, 2),

-- Aula 7: 09:00 às 09:50 (50 min)
('Sábado',        '09:00:00', '09:50:00', 'ATIVO', 7, 3, 3);



/*
CREATE TABLE IF NOT EXISTS Curso (
    ID_curso INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    Nome_curso VARCHAR(30) NOT NULL,
    Status_curso ENUM('ATIVO', 'INATIVO') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Professor (
    ID_professor INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    Senha_professor VARCHAR(256) NOT NULL,
    Email_professor VARCHAR(100) NOT NULL UNIQUE,
    Nome_professor VARCHAR(80) NOT NULL,
    Telefone_professor VARCHAR(15) NOT NULL,
    Status_professor ENUM('ATIVO', 'INATIVO') NOT NULL,
    Tipo_professor ENUM('ADM', 'PROF') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Aluno (
    ID_aluno INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    RG_aluno VARCHAR(12) NOT NULL UNIQUE,
    Endereco_aluno VARCHAR(50) NOT NULL,
    Cpf_aluno VARCHAR(14) NOT NULL UNIQUE,
    Telefone_aluno VARCHAR(15) NOT NULL,
    Data_matricula DATE NOT NULL,
    Data_nascimento DATE NOT NULL,
    Telefone_responsavel VARCHAR(15),
    Nome_responsavel VARCHAR(80),
    Status_aluno ENUM('ATIVO', 'INATIVO') NOT NULL,
    Nome_aluno VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Aula (
    ID_aula INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    Dia_semana VARCHAR(13) NOT NULL,
    Horario_final TIME NOT NULL,
    Horario_inicio TIME NOT NULL,
    Status_aula ENUM('ATIVO', 'INATIVO') NOT NULL,
    COD_aluno INT NOT NULL,
    COD_professor INT NOT NULL,
    COD_curso INT NOT NULL,

    FOREIGN KEY (COD_aluno) REFERENCES Aluno(ID_aluno),
    FOREIGN KEY (COD_professor) REFERENCES Professor(ID_professor),
    FOREIGN KEY (COD_curso) REFERENCES Curso(ID_curso)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS Pagamento (
    ID_pagamento INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
    Valor DECIMAL(10,2) NOT NULL,
    Data_vencimento DATE NOT NULL,
    Data_pagamento DATE NOT NULL,
    Mes_referencia DATE NOT NULL,
    COD_aula INT NOT NULL,

    FOREIGN KEY (COD_aula) REFERENCES Aula(ID_aula)
) ENGINE=InnoDB;
*/