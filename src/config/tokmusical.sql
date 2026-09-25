CREATE DATABASE IF NOT EXISTS tokmusical;

USE tokmusical;


CREATE TABLE IF NOT EXISTS Curso (
ID_curso INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Nome_curso VARCHAR(30) NOT NULL,
Valor_curso DECIMAL (10,2) NOT NULL,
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
Cpf_aluno VARCHAR(14) NOT NULL UNIQUE,
Cep_aluno VARCHAR(9) NOT NULL,
Rua_aluno VARCHAR(80) NOT NULL,
Bairro_aluno VARCHAR(60) NOT NULL,
Cidade_aluno VARCHAR(33) NOT NULL,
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
Valor_aula DECIMAL (10,2) NOT NULL,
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
    '$2y$10$l0w/d50WFMMmBw70s/lITehqSU6Wc7m/K2cz8Jmxan6cRjHLc1iq2',
    'miguelamendolaa@gmail.com',
    'Miguel Amendola',
    '(17) 99670-1986',
    'ATIVO',
    'ADM'
);
/*@Mig123qwer*/

INSERT INTO Professor (
    Senha_professor,
    Email_professor,
    Nome_professor,
    Telefone_professor,
    Status_professor,
    Tipo_professor
)
VALUES (
    '$2y$10$jrdRiSjWER3Pz79IC7rSmObK9bR9pF9lq8tH5e4Ht4sC24Wn5sPVq',
    'josesabinoddd04@gmail.com',
    'José Sabino',
    '(17) 38576-3079',
    'ATIVO',
    'PROF'
);
/*04052009J*/

/* Senha pós alteração de senha (Hash): 12345678 */

ALTER TABLE Professor 
	ADD token_hash VARCHAR(64) NULL DEFAULT NULL,
	ADD token_hash_expiracao DATETIME DEFAULT NULL,
	ADD UNIQUE (token_hash);

INSERT INTO Curso (Nome_curso, Valor_curso, Status_curso) VALUES
('Violão', 200.00, 'ATIVO'),
('Piano', 300.00, 'ATIVO'),
('Bateria', 400.00, 'ATIVO'),
('Canto', 100.00, 'ATIVO');

INSERT INTO Professor (
    Senha_professor, 
    Email_professor, 
    Nome_professor, 
    Telefone_professor, 
    Status_professor, 
    Tipo_professor
) VALUES
('$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O', 'carlos.guitarra@email.com', 'Carlos Eduardo', '(17) 98111-2233', 'ATIVO', 'PROF'),
('$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O', 'mariana.piano@email.com', 'Mariana Costa', '(17) 98222-3344', 'ATIVO', 'PROF'),
('$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O', 'lucas.bateria@email.com', 'Lucas Ferreira', '(17) 98333-4455', 'ATIVO', 'PROF');

INSERT INTO Aluno (
    RG_aluno, Cpf_aluno, Cep_aluno, Rua_aluno, Bairro_aluno, Cidade_aluno, Telefone_aluno,
    Data_matricula, Data_nascimento, Telefone_responsavel, Nome_responsavel, Status_aluno, Nome_aluno
) VALUES
('11.111.111-1', '111.111.111-11', '15025-000', 'Rua das Flores, 100', 'Centro', 'São José do Rio Preto', '(17) 99101-0001', '2026-01-10', '2008-03-12', '(17) 99101-0000', 'Roberto Silva', 'ATIVO', 'Lucas Silva'),
('22.222.222-2', '222.222.222-22', '15040-000', 'Av. Brasil, 250', 'Vila Redentora', 'São José do Rio Preto', '(17) 99102-0002', '2026-01-15', '2010-06-25', '(17) 99102-0000', 'Fernanda Oliveira', 'ATIVO', 'Beatriz Oliveira'),
('33.333.333-3', '333.333.333-33', '15015-000', 'Rua São Paulo, 80', 'Boa Vista', 'São José do Rio Preto', '(17) 99103-0003', '2026-01-20', '1998-11-05', NULL, NULL, 'ATIVO', 'Gabriel Souza'),
('44.444.444-4', '444.444.444-44', '15060-000', 'Rua Bahia, 55', 'Jardim Bela Vista', 'São José do Rio Preto', '(17) 99104-0004', '2026-02-01', '2009-01-18', '(17) 99104-0000', 'Marcos Santos', 'ATIVO', 'Juliana Santos'),
('55.555.555-5', '555.555.555-55', '15085-000', 'Av. Central, 1200', 'Vila Toninho', 'São José do Rio Preto', '(17) 99105-0005', '2026-02-03', '2007-09-30', '(17) 99105-0000', 'Patrícia Lima', 'ATIVO', 'Enzo Lima'),
('66.666.666-6', '666.666.666-66', '15026-000', 'Rua do Café, 310', 'Higienópolis', 'São José do Rio Preto', '(17) 99106-0006', '2026-02-05', '1995-04-14', NULL, NULL, 'ATIVO', 'Camila Rocha'),
('77.777.777-7', '777.777.777-77', '15070-000', 'Rua Projetada, 12', 'Jardim Tarraf', 'São José do Rio Preto', '(17) 99107-0007', '2026-02-10', '2011-12-01', '(17) 99107-0000', 'Ricardo Almeida', 'ATIVO', 'Pedro Almeida'),
('88.888.888-8', '888.888.888-88', '15090-000', 'Av. Saudade, 400', 'Jardim Tarraf II', 'São José do Rio Preto', '(17) 99108-0008', '2026-02-12', '2002-07-22', NULL, NULL, 'ATIVO', 'Sofia Mendes'),
('99.999.999-9', '999.999.999-99', '15030-000', 'Rua Paraná, 95', 'Santa Rosa', 'São José do Rio Preto', '(17) 99109-0009', '2026-02-15', '2012-08-10', '(17) 99109-0000', 'Vanessa Martins', 'ATIVO', 'Matheus Martins');

INSERT INTO Aula (
    Dia_semana, Horario_inicio, Horario_final, Valor_aula, Status_aula, 
    COD_aluno, COD_professor, COD_curso
) VALUES
('Segunda-feira', '08:00:00', '08:50:00', 300.00, 'ATIVO', 1, 1, 1),

('Segunda-feira', '09:00:00', '09:50:00', 300.00, 'ATIVO', 2, 2, 2),

('Terça-feira', '10:00:00', '10:50:00', 300.00, 'ATIVO', 3, 3, 3),

('Quarta-feira', '14:00:00', '14:50:00', 300.00, 'ATIVO', 4, 4, 4),

('Quinta-feira', '15:00:00', '15:50:00', 300.00, 'ATIVO', 5, 5, 1),

('Sexta-feira',  '16:00:00', '16:50:00', 300.00, 'ATIVO', 6, 1, 2),

('Sábado', '09:00:00', '09:50:00', 300.00, 'ATIVO', 7, 3, 3);