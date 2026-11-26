-- =====================================================================
-- UFB - Universidade Federal da Burrice | Script do banco (MySQL/MariaDB)
-- Execute este arquivo inteiro no phpMyAdmin (aba "Importar" ou "SQL").
-- =====================================================================
CREATE DATABASE IF NOT EXISTS universidade_burrice
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE universidade_burrice;

DROP TABLE IF EXISTS estudantes;
DROP TABLE IF EXISTS cursos;

-- Tabela "pai" (lado 1 do relacionamento)
CREATE TABLE cursos (
  id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome         VARCHAR(80)  NOT NULL,
  descricao    VARCHAR(255) NOT NULL,
  vagas        SMALLINT UNSIGNED NOT NULL,
  nivel_minimo TINYINT UNSIGNED  NOT NULL DEFAULT 1,
  criado_em    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cursos_nome (nome),
  CONSTRAINT ck_cursos_vagas  CHECK (vagas > 0),
  CONSTRAINT ck_cursos_nivel  CHECK (nivel_minimo BETWEEN 1 AND 10)
) ENGINE=InnoDB;

-- Tabela "filha" (lado N do relacionamento)
CREATE TABLE estudantes (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome             VARCHAR(100) NOT NULL,
  email            VARCHAR(120) NOT NULL,
  idade            TINYINT UNSIGNED NOT NULL,
  nivel_raciocinio TINYINT UNSIGNED NOT NULL,
  status           ENUM('Cursando','Em Recuperação','Perdido','Formado') NOT NULL DEFAULT 'Cursando',
  curso_id         INT UNSIGNED NOT NULL,
  data_ingresso    DATE NOT NULL,
  criado_em        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_estudantes_email (email),
  KEY idx_estudantes_curso (curso_id),
  KEY idx_estudantes_nome (nome),
  CONSTRAINT ck_estud_idade CHECK (idade BETWEEN 16 AND 90),
  CONSTRAINT ck_estud_nivel CHECK (nivel_raciocinio BETWEEN 1 AND 10),
  -- ON DELETE RESTRICT: não deixa apagar um curso que ainda tem estudantes
  CONSTRAINT fk_estudantes_curso FOREIGN KEY (curso_id)
    REFERENCES cursos (id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ------------- CARGA DE DADOS: cursos e estudantes de exemplo -------------
INSERT INTO cursos (nome, descricao, vagas, nivel_minimo) VALUES
('Introdução à Lâmpada',                              'Ligar, desligar e trocar a lâmpada. Aula 1: o interruptor não é brinquedo. Aula 2: lâmpada não se lambe.', 12, 1),
('Leitura de Placas e Rótulos',                       'Se a porta diz PUXE, a gente puxa. Treinamento intensivo de leitura de placas, rótulos e bulas inteiras.', 10, 2),
('Contagem Avançada',                                 'Como contar até 20 sem tirar o sapato. A prova final é feita com a turma sentada.', 10, 2),
('Agricultura Básica',                                'Descubra por que a planta bebe água, e não refrigerante. Aula prática com vaso e regador.', 8, 1),
('Tecnologia em Copiar e Colar',                      'Domine o Ctrl+C e o Ctrl+V. Na prova, o nome do autor original também é copiado.', 8, 3),
('Engenharia de Controle Remoto',                     'Estudo avançado sobre qual botão liga e qual botão desliga. Pilhas não incluídas.', 6, 4),
('Engenharia de Wi-Fi e Reinicialização de Roteadores', 'Desligar, esperar dez segundos e ligar de novo. Resolve 90% dos problemas, e o resto também.', 8, 3),
('Segurança Digital para Compartilhadores de Senha',  'Aprenda a criar uma senha forte e, em seguida, contá-la para todo mundo no grupo da família.', 6, 5),
('Desenvolvimento de Aplicativos que Não Funcionam',  'Aulas práticas de criação de apps com botão que não clica e tela que fecha sozinha.', 10, 4),
('Sistemas de Informação Desinformada',               'Como coletar muitos dados e não entender nenhum. Inclui planilhas com 400 colunas vazias.', 8, 3),
('Robótica para Pessoas que Não Sabem Montar LEGO',   'Montar o robô sem sobrar peça. Spoiler: sempre sobra. Manual ilustrado com letras grandes.', 6, 5),
('Administração de Empresas que Não Existem',         'Gestão de empresas fictícias, CNPJ imaginário e reuniões sem pauta.', 8, 2),
('Gestão de Crises Criadas pelo Próprio Gestor',      'Como causar o problema, culpar o estagiário e resolver quando já ninguém lembra.', 3, 6),
('Bacharelado em Marketing Patrocinado por Carl''s Jr.', 'Este curso é oferecido a você por Carl''s Jr.', 15, 1);

INSERT INTO estudantes (nome, email, idade, nivel_raciocinio, status, curso_id, data_ingresso) VALUES
('Marcos Oliveira',   'marcos.oliveira@ufb.edu.br',   29, 8, 'Cursando',       13, '2026-01-10'),
('Camila Duarte',     'camila.duarte@ufb.edu.br',     24, 9, 'Formado',         8, '2025-11-03'),
('Rafael Nunes',      'rafael.nunes@ufb.edu.br',      31, 6, 'Cursando',        9, '2026-01-22'),
('Beatriz Salgado',   'beatriz.salgado@ufb.edu.br',   22, 4, 'Cursando',        6, '2026-02-02'),
('Thiago Lima',       'thiago.lima@ufb.edu.br',       27, 7, 'Em Recuperação', 11, '2026-02-14'),
('Juliana Prado',     'juliana.prado@ufb.edu.br',     35, 3, 'Cursando',        5, '2026-02-20'),
('Diego Ferraz',      'diego.ferraz@ufb.edu.br',      19, 5, 'Cursando',        8, '2026-03-01'),
('Larissa Moura',     'larissa.moura@ufb.edu.br',     26, 8, 'Formado',        10, '2025-10-15'),
('Gustavo Pires',     'gustavo.pires@ufb.edu.br',     40, 2, 'Perdido',         3, '2026-03-09'),
('Fernanda Costa',    'fernanda.costa@ufb.edu.br',    23, 6, 'Cursando',       13, '2026-03-18'),
('André Batista',     'andre.batista@ufb.edu.br',     33, 9, 'Cursando',       11, '2026-03-25'),
('Patrícia Neves',    'patricia.neves@ufb.edu.br',    28, 5, 'Cursando',       12, '2026-04-04'),
('Bruno Teixeira',    'bruno.teixeira@ufb.edu.br',    21, 3, 'Cursando',        7, '2026-04-12'),
('Helena Rocha',      'helena.rocha@ufb.edu.br',      30, 7, 'Formado',         9, '2025-12-01'),
('Leonardo Ramos',    'leonardo.ramos@ufb.edu.br',    25, 4, 'Em Recuperação',  6, '2026-04-19'),
('Isabela Freitas',   'isabela.freitas@ufb.edu.br',   18, 2, 'Cursando',        1, '2026-05-02'),
('Otávio Mendes',     'otavio.mendes@ufb.edu.br',     45, 6, 'Cursando',       13, '2026-05-10'),
('Natália Barros',    'natalia.barros@ufb.edu.br',    29, 8, 'Cursando',       14, '2026-05-17'),
('Vinícius Cardoso',  'vinicius.cardoso@ufb.edu.br',  20, 3, 'Perdido',         5, '2026-05-28'),
('Sofia Andrade',     'sofia.andrade@ufb.edu.br',     32, 5, 'Cursando',       10, '2026-06-06'),
('Caio Monteiro',     'caio.monteiro@ufb.edu.br',     27, 4, 'Cursando',       14, '2026-06-15'),
('Renata Azevedo',    'renata.azevedo@ufb.edu.br',    38, 7, 'Cursando',        2, '2026-07-01'),
('Felipe Gomes',      'felipe.gomes@ufb.edu.br',      24, 2, 'Cursando',        1, '2026-07-12'),
('Aline Pacheco',     'aline.pacheco@ufb.edu.br',     26, 1, 'Cursando',        4, '2026-08-03'),
('Samuel Vieira',     'samuel.vieira@ufb.edu.br',     34, 9, 'Cursando',       14, '2026-08-20'),
('Yasmin Cunha',      'yasmin.cunha@ufb.edu.br',      22, 6, 'Cursando',       12, '2026-09-05');
