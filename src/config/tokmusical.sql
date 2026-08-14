CREATE DATABASE IF NOT EXISTS tokmusical;

USE tokmusical;


CREATE TABLE IF NOT EXISTS Curso (
ID_curso INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Nome_curso VARCHAR(30) NOT NULL,
Status_curso VARCHAR(7) NOT NULL
);

CREATE TABLE IF NOT EXISTS Professor (
ID_professor INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Senha_professor VARCHAR(255) NOT NULL,
Email_professor VARCHAR(100) NOT NULL UNIQUE,
Nome_professor VARCHAR(80) NOT NULL,
Telefone_professor VARCHAR(15) NOT NULL,
Status_professor VARCHAR(10) NOT NULL,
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
Status_aluno VARCHAR(10) NOT NULL,
Nome_aluno VARCHAR(80) NOT NULL
);



CREATE TABLE IF NOT EXISTS Aula (
ID_aula INT NOT NULL PRIMARY KEY AUTO_INCREMENT,
Dia_semana VARCHAR(13) NOT NULL,
Horario_final TIME NOT NULL,
Horario_inicio TIME NOT NULL,
Status_aula VARCHAR(10) NOT NULL,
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
Status_pagamento VARCHAR(10) NOT NULL,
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
    '123456',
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
    '123456',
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
