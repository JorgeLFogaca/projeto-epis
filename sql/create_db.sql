CREATE DATABASE IF NOT EXISTS sistema_epis;
USE sistema_epis;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario VARCHAR(50) UNIQUE NOT NULL,
  senha VARCHAR(255) NOT NULL
);

CREATE TABLE funcionario (
  id_Funcionario INT AUTO_INCREMENT PRIMARY KEY,
  nome_Funcionario VARCHAR(100) NOT NULL,
  setor_Funcionario VARCHAR(50)
);

CREATE TABLE itens_uniforme (
  id_Uniforme INT AUTO_INCREMENT PRIMARY KEY,
  descricao VARCHAR(100) NOT NULL,
  tamanho_item VARCHAR(10),
  valor_higienizacao DECIMAL(10,2)
);

CREATE TABLE entrega (
  id_Entrega INT AUTO_INCREMENT PRIMARY KEY,
  id_Funcionario INT,
  data_Entrega DATE,
  FOREIGN KEY (id_Funcionario) REFERENCES funcionario(id_Funcionario)
);

CREATE TABLE itens_entregues (
  id_ItemEntregue INT AUTO_INCREMENT PRIMARY KEY,
  id_Entrega INT,
  id_Uniforme INT,
  quantidade INT,
  FOREIGN KEY (id_Entrega) REFERENCES entrega(id_Entrega),
  FOREIGN KEY (id_Uniforme) REFERENCES itens_uniforme(id_Uniforme)
);

CREATE TABLE devolucao (
  id_Devolucao INT AUTO_INCREMENT PRIMARY KEY,
  id_Funcionario INT,
  data_Devolucao DATE,
  valor_rescisao DECIMAL(10,2),
  FOREIGN KEY (id_Funcionario) REFERENCES funcionario(id_Funcionario)
);

CREATE TABLE itens_devolvidos (
  id_ItemDevolvido INT AUTO_INCREMENT PRIMARY KEY,
  id_Devolucao INT,
  id_Uniforme INT,
  quantidade INT,
  FOREIGN KEY (id_Devolucao) REFERENCES devolucao(id_Devolucao),
  FOREIGN KEY (id_Uniforme) REFERENCES itens_uniforme(id_Uniforme)
);

CREATE TABLE relatorio (
  id_relatorio INT AUTO_INCREMENT PRIMARY KEY,
  id_Funcionario INT,
  data_geracao DATETIME,
  conteudo TEXT,
  FOREIGN KEY (id_Funcionario) REFERENCES funcionario(id_Funcionario)
);

CREATE TABLE atualizacao_sistema (
  id_Atualizacao INT AUTO_INCREMENT PRIMARY KEY,
  data_Atualizacao DATETIME,
  pessoa VARCHAR(100),
  descricao TEXT
);

-- Inserir usuário admin
INSERT INTO usuarios (usuario, senha)
VALUES ('admin', SHA2('admin123', 256));
