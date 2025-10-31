CREATE DATABASE todolist;
USE todolist;

-- Tabela de usuários
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL
);

-- Tabela de tarefas
CREATE TABLE tasks (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  descricao VARCHAR(200) NOT NULL,
  setor VARCHAR(100) NOT NULL,
  prioridade VARCHAR(20) NOT NULL,
  data_cadastro DATETIME NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'a fazer',
  FOREIGN KEY (usuario_id) REFERENCES users(id)
);