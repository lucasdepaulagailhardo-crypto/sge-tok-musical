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
RG_aluno VARCHAR(12) UNIQUE,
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




USE tokmusical;


INSERT INTO Professor (
    Senha_professor,
    Email_professor,
    Nome_professor,
    Telefone_professor,
    Status_professor,
    Tipo_professor
)
VALUES
(
    '$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O',
    'carlos.guitarra@email.com',
    'Carlos Eduardo',
    '(17) 98111-2233',
    'ATIVO',
    'PROF'
),
(
    '$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O',
    'mariana.piano@email.com',
    'Mariana Costa',
    '(17) 98222-3344',
    'ATIVO',
    'PROF'
),
(
    '$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O',
    'lucas.bateria@email.com',
    'Lucas Ferreira',
    '(17) 98333-4455',
    'ATIVO',
    'PROF'
),
(
    '$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O',
    'renata.teclado@email.com',
    'Renata Oliveira',
    '(17) 90000-0401',
    'ATIVO',
    'PROF'
),
(
    '$2y$10$ExBweZNnx2deXiKlYtxEkOI4CYpCenBnJO67PnyqLHkjr0BoQIa5O',
    'bruno.ukulele@email.com',
    'Bruno Martins',
    '(17) 90000-0402',
    'ATIVO',
    'PROF'
);



INSERT INTO Curso (
    Nome_curso,
    Valor_curso,
    Status_curso
)
VALUES
('Violão', 200.00, 'ATIVO'),
('Piano', 300.00, 'ATIVO'),
('Bateria', 400.00, 'ATIVO'),
('Canto', 100.00, 'ATIVO'),
('Teclado', 180.00, 'ATIVO'),
('Ukulele', 150.00, 'ATIVO'),
('Musicalizacao', 120.00, 'ATIVO');


INSERT INTO Aluno (
    RG_aluno,
    Cpf_aluno,
    Cep_aluno,
    Rua_aluno,
    Bairro_aluno,
    Cidade_aluno,
    Telefone_aluno,
    Data_matricula,
    Data_nascimento,
    Telefone_responsavel,
    Nome_responsavel,
    Status_aluno,
    Nome_aluno
)
VALUES
(
    '60.123.456-7',
    '381.604.729-78',
    '15010-000',
    'Rua Pedro Amaral, 2800',
    'Centro',
    'São José do Rio Preto',
    '(17) 90000-0501',
    '2026-06-01',
    '2013-04-12',
    '(17) 90000-0601',
    'Fernanda Souza',
    'ATIVO',
    'Gabriel Henrique Souza'
),
(
    '61.123.456-7',
    '527.193.846-82',
    '15015-000',
    'Rua Prudente de Moraes, 2800',
    'Centro',
    'São José do Rio Preto',
    '(17) 90000-0502',
    '2026-06-05',
    '2011-08-20',
    '(17) 90000-0602',
    'Patrícia Oliveira',
    'ATIVO',
    'Laura Beatriz Oliveira'
),
(
    '62.123.456-7',
    '164.827.395-55',
    '15025-000',
    'Rua Tiradentes, 2800',
    'Centro',
    'São José do Rio Preto',
    '(17) 90000-0503',
    '2026-06-10',
    '2005-11-03',
    NULL,
    NULL,
    'ATIVO',
    'Pedro Lucas Martins'
),
(
    '63.123.456-7',
    '693.508.217-02',
    '15010-000',
    'Rua Siqueira Campos, 2800',
    'Centro',
    'São José do Rio Preto',
    '(17) 90000-0504',
    '2026-06-15',
    '2014-02-18',
    '(17) 90000-0604',
    'Roberto Ferreira',
    'ATIVO',
    'Mariana Costa Ferreira'
),
(
    '64.123.456-7',
    '248.361.579-19',
    '15015-000',
    'Rua Jorge Tibiriçá, 2700',
    'Centro',
    'São José do Rio Preto',
    '(17) 90000-0505',
    '2026-07-01',
    '2009-07-25',
    '(17) 90000-0605',
    'Juliana Lima',
    'ATIVO',
    'Rafael Augusto Lima'
),
(
    '65.123.456-7',
    '715.942.683-55',
    '15025-000',
    'Rua Silva Jardim, 2700',
    'Centro',
    'São José do Rio Preto',
    '(17) 90000-0506',
    '2026-07-10',
    '2007-03-14',
    NULL,
    NULL,
    'ATIVO',
    'Beatriz Almeida Santos'
);



INSERT INTO Aula (
    Dia_semana,
    Horario_inicio,
    Horario_final,
    Valor_aula,
    Status_aula,
    COD_aluno,
    COD_professor,
    COD_curso
)
VALUES
(
    'Segunda-feira', '10:00:00', '10:50:00', 180.00, 'ATIVO',
    (SELECT ID_aluno FROM Aluno WHERE Nome_aluno = 'Gabriel Henrique Souza'),
    (SELECT ID_professor FROM Professor WHERE Email_professor = 'renata.teclado@email.com'),
    (SELECT ID_curso FROM Curso WHERE Nome_curso = 'Teclado')
),
(
    'Terca-feira', '11:00:00', '11:50:00', 150.00, 'ATIVO',
    (SELECT ID_aluno FROM Aluno WHERE Nome_aluno = 'Laura Beatriz Oliveira'),
    (SELECT ID_professor FROM Professor WHERE Email_professor = 'bruno.ukulele@email.com'),
    (SELECT ID_curso FROM Curso WHERE Nome_curso = 'Ukulele')
),
(
    'Quarta-feira', '13:00:00', '13:50:00', 120.00, 'ATIVO',
    (SELECT ID_aluno FROM Aluno WHERE Nome_aluno = 'Pedro Lucas Martins'),
    (SELECT ID_professor FROM Professor WHERE Email_professor = 'renata.teclado@email.com'),
    (SELECT ID_curso FROM Curso WHERE Nome_curso = 'Musicalizacao')
),
(
    'Quinta-feira', '14:00:00', '14:50:00', 180.00, 'ATIVO',
    (SELECT ID_aluno FROM Aluno WHERE Nome_aluno = 'Mariana Costa Ferreira'),
    (SELECT ID_professor FROM Professor WHERE Email_professor = 'renata.teclado@email.com'),
    (SELECT ID_curso FROM Curso WHERE Nome_curso = 'Teclado')
),
(
    'Sexta-feira', '15:00:00', '15:50:00', 150.00, 'ATIVO',
    (SELECT ID_aluno FROM Aluno WHERE Nome_aluno = 'Rafael Augusto Lima'),
    (SELECT ID_professor FROM Professor WHERE Email_professor = 'bruno.ukulele@email.com'),
    (SELECT ID_curso FROM Curso WHERE Nome_curso = 'Ukulele')
),
(
    'Sabado', '09:00:00', '09:50:00', 120.00, 'ATIVO',
    (SELECT ID_aluno FROM Aluno WHERE Nome_aluno = 'Beatriz Almeida Santos'),
    (SELECT ID_professor FROM Professor WHERE Email_professor = 'renata.teclado@email.com'),
    (SELECT ID_curso FROM Curso WHERE Nome_curso = 'Musicalizacao')
);



INSERT INTO Pagamento (
    Valor,
    Data_vencimento,
    Data_pagamento,
    Mes_referencia,
    COD_aula
)
VALUES
(
    180.00, '2026-10-10', '2026-10-08', '2026-10-01',
    (
        SELECT A.ID_aula
        FROM Aula A
        INNER JOIN Aluno Al ON A.COD_aluno = Al.ID_aluno
        WHERE Al.Nome_aluno = 'Gabriel Henrique Souza'
    )
),
(
    150.00, '2026-10-10', '2026-10-09', '2026-10-01',
    (
        SELECT A.ID_aula
        FROM Aula A
        INNER JOIN Aluno Al ON A.COD_aluno = Al.ID_aluno
        WHERE Al.Nome_aluno = 'Laura Beatriz Oliveira'
    )
),
(
    120.00, '2026-10-10', '2026-10-10', '2026-10-01',
    (
        SELECT A.ID_aula
        FROM Aula A
        INNER JOIN Aluno Al ON A.COD_aluno = Al.ID_aluno
        WHERE Al.Nome_aluno = 'Pedro Lucas Martins'
    )
),
(
    180.00, '2026-10-15', '2026-10-12', '2026-10-01',
    (
        SELECT A.ID_aula
        FROM Aula A
        INNER JOIN Aluno Al ON A.COD_aluno = Al.ID_aluno
        WHERE Al.Nome_aluno = 'Mariana Costa Ferreira'
    )
),
(
    150.00, '2026-10-15', '2026-10-13', '2026-10-01',
    (
        SELECT A.ID_aula
        FROM Aula A
        INNER JOIN Aluno Al ON A.COD_aluno = Al.ID_aluno
        WHERE Al.Nome_aluno = 'Rafael Augusto Lima'
    )
),
(
    120.00, '2026-10-15', '2026-10-14', '2026-10-01',
    (
        SELECT A.ID_aula
        FROM Aula A
        INNER JOIN Aluno Al ON A.COD_aluno = Al.ID_aluno
        WHERE Al.Nome_aluno = 'Beatriz Almeida Santos'
    )
);