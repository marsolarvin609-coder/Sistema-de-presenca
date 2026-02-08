

CREATE DATABASE sistema_presenca
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;
USE sistema_presenca;


-- 1. Administrador (Sem alterações, está ok)
create table administrador(
    id_admin int primary key auto_increment,
    senha varchar(255) not null,
    email varchar(100) not null unique
);

-- 2. Formador (Corrigido data e unicidade)
create table formador (
    id_formador int primary key auto_increment,
    nome varchar(100) not null,
    genero varchar(10),
    data_nascimento date, -- Alterado para DATE
    email varchar(100) not null unique, -- Adicionado UNIQUE
    telefone varchar(20)
);

-- 3. Turma (Ligada ao formador)
create table turma (
    id_turma int primary key auto_increment,
    nome varchar(100) not null
);



-- 4. Modulo (Agora ligado à turma também, se necessário)
create table modulo (
    id_modulo int primary key auto_increment,
    nome varchar(100) not null,
    id_turma int, -- Opcional: para saber em qual turma este módulo ocorre
    foreign key (id_turma) references turma(id_turma)
);

-- 5. Biometria (OK)
create table biometria_facial (
    id_biometria int primary key auto_increment,
    codificacao_facial longtext not null,
    data_captura date not null
);

-- 6. Formando (Removido id_formador direto e trocado idade por data_nasc)
create table formando (
    id_formando int primary key auto_increment,
    nome varchar(100) not null,
    sexo varchar(10),
    data_nascimento date, -- Alterado de idade para data_nascimento
    telefone varchar(20),
    estado varchar(50),
    id_turma int,
    id_biometria int,
    foreign key (id_turma) references turma(id_turma),
    foreign key (id_biometria) references biometria_facial(id_biometria)
);

-- 7. Presença (Adicionado id_modulo para saber em qual aula ele esteve)
create table presenca (
    id_presenca int primary key auto_increment,
    data_presenca datetime not null, -- datetime captura hora também
    tipo varchar(20) not null, -- ex: 'Presente', 'Falta'
    id_formando int not null,
    id_modulo int, -- Saber a que aula se refere
    foreign key (id_formando) references formando(id_formando),
    foreign key (id_modulo) references modulo(id_modulo)
    
    
    
);



ALTER TABLE formador 
ADD COLUMN senha VARCHAR(255) NOT NULL;


ALTER TABLE formando
CHANGE COLUMN sexo genero VARCHAR(20);


INSERT INTO administrador (senha, email) 
VALUES ('$2y$10$2.RpxqvooUEXKzlfre/AV.IjeqyOMqdZ8uxo96RX5E2TAmAFvVF1K', 'admin@gmail.com'); 



SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS turma;
SET FOREIGN_KEY_CHECKS = 1;