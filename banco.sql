CREATE DATABASE IF NOT EXISTS kanban_php CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kanban_php;

CREATE TABLE IF NOT EXISTS usuarios (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    nome       VARCHAR(100) NOT NULL,
    email      VARCHAR(150) NOT NULL UNIQUE,
    senha      VARCHAR(255) NOT NULL,
    criado_em  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projetos (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id  INT NOT NULL,
    titulo      VARCHAR(150) NOT NULL,
    descricao   TEXT,
    criado_em   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tarefas (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    projeto_id  INT NOT NULL,
    titulo      VARCHAR(150) NOT NULL,
    descricao   TEXT,
    status      ENUM('a_fazer', 'em_andamento', 'concluido') DEFAULT 'a_fazer',
    prioridade  ENUM('baixa', 'media', 'alta') DEFAULT 'media',
    prazo       DATE NULL,
    ordem       INT NOT NULL DEFAULT 0,
    criado_em   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (projeto_id) REFERENCES projetos(id) ON DELETE CASCADE
);

-- -------------------------------------------------------
-- Se o banco JÁ EXISTE, execute os ALTER TABLE abaixo
-- em vez de recriar as tabelas:
-- -------------------------------------------------------
-- ALTER TABLE tarefas
--     ADD COLUMN prioridade  ENUM('baixa','media','alta') DEFAULT 'media' AFTER status,
--     ADD COLUMN prazo       DATE NULL                                     AFTER prioridade,
--     ADD COLUMN ordem       INT NOT NULL DEFAULT 0                        AFTER prazo;
