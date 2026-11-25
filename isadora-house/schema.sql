
CREATE DATABASE IF NOT EXISTS isadora_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE isadora_db;

-- ----------------------------
-- Apaga as tabelas antigas (pode importar de novo sem erro)
-- ----------------------------
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS shows;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS djs;
DROP TABLE IF EXISTS usuarios;

-- O banco tem 4 tabelas: usuarios, categorias, shows e reservas.

-- ----------------------------
-- usuarios: equipe do painel (admin = 1) e clientes do site (admin = 0)
-- senha guarda o resultado de password_hash() (nunca a senha pura)
-- ----------------------------
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,
    admin TINYINT(1) NOT NULL DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- categorias: estilos das noites (usadas no filtro da agenda)
-- ----------------------------
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    descricao TEXT DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- shows: cada noite da agenda (o "produto" do site). As que já passaram vão para a galeria.
-- categoria_id liga o show à sua categoria (relacionamento entre as tabelas)
-- imagem guarda o nome do arquivo em uploads/shows/
-- As colunas dj_... guardam o DJ da noite (a página Line-up é montada a partir delas):
--   dj_video é só o código do vídeo no YouTube (o que vem depois de "watch?v=")
--   dj_foto é o nome do arquivo em uploads/djs/ e dj_credito diz de onde a foto veio
-- ----------------------------
CREATE TABLE shows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    dj VARCHAR(100) NOT NULL,
    dj_bio VARCHAR(255) DEFAULT NULL,
    dj_musica VARCHAR(150) DEFAULT NULL,
    dj_video VARCHAR(20) DEFAULT NULL,
    dj_foto VARCHAR(255) DEFAULT NULL,
    dj_credito VARCHAR(150) DEFAULT NULL,
    descricao TEXT DEFAULT NULL,
    data_show DATETIME NOT NULL,
    preco DECIMAL(8,2) NOT NULL DEFAULT 0,
    imagem VARCHAR(255) DEFAULT NULL,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- reservas: pedidos de reserva da Área VIP (só quem tem conta pode reservar)
-- tipo é o pacote (Pista, VIP ou Camarote), extras são os adicionais e total é o valor estimado
-- ----------------------------
CREATE TABLE reservas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    show_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    pessoas INT NOT NULL DEFAULT 1,
    tipo VARCHAR(20) NOT NULL DEFAULT 'VIP',
    extras VARCHAR(255) DEFAULT NULL,
    total DECIMAL(10,2) NOT NULL DEFAULT 0,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (show_id) REFERENCES shows(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ----------------------------
-- Dados de exemplo
-- ----------------------------

-- Contas de teste:
--   Administrador (painel): admin@isadorahouse.com / admin123
--   Cliente (Minha conta):  cliente@isadorahouse.com / cliente123
INSERT INTO usuarios (nome, email, senha, admin) VALUES
('Administrador', 'admin@isadorahouse.com', '$2y$10$OCQSN/5UIhzrdbnH6tHdN.M9mp/SVhuuaZ9rD2VO48Zh48dQMfWYG', 1),
('Valentina Rocha', 'cliente@isadorahouse.com', '$2y$10$t2VB9AcIkDF0xZb6b00gvO1B.R1JUrbbSq/ujwGpG6ZZOEEdIgCxS', 0);

INSERT INTO categorias (id, nome, descricao) VALUES
(1, 'Deep House', 'Graves profundos, vocais suaves e pista sem pressa.'),
(2, 'Tech House', 'Batida reta, lasers e energia até o amanhecer.'),
(3, 'Afro House', 'Percussão, ritmo e raízes no meio da pista.'),
(4, 'Disco & Psicodelia', 'Brilho da disco, guitarras psicodélicas e clima de pôr do sol.'),
(5, 'Noites Temáticas', 'Dress code, figurino e festas especiais da casa.');

INSERT INTO shows (categoria_id, titulo, dj, descricao, data_show, preco, imagem) VALUES
-- noites que já passaram (galeria)
(5, 'Inauguração VIP', 'Isadora', 'A primeira noite da casa, só para convidados, com coração de neon e a anfitriã no microfone.', '2026-10-09 23:00:00', 0, 'inauguracao-foto.jpg'),
(1, 'Noite Rosa', 'Isadora', 'Plumas, luz rosa e cinco horas de deep house.', '2026-10-16 23:00:00', 60, 'noite-rosa-foto.jpg'),
(2, 'Warehouse', 'John Summit', 'Galpão escuro, lasers e tech house do começo ao fim.', '2026-10-24 23:00:00', 70, 'warehouse-foto.jpg'),
(5, 'Open Bar de Halloween', 'Isadora b2b Peggy Gou', 'Fantasias, open bar e duas DJs revezando a noite toda.', '2026-10-31 23:00:00', 150, 'halloween.jpg'),
(3, 'Raízes', 'Black Coffee', 'Afro house com percussão ao vivo no meio da pista.', '2026-11-07 23:00:00', 50, 'raizes-foto.jpg'),
-- próximas noites (agenda)
(4, 'Deep Sunset', 'Tame Impala', 'Clima de Vice City: começa no pôr do sol do terraço, com palmeiras e disco psicodélica, e desce para a pista à meia-noite.', '2026-12-11 20:00:00', 90, 'deep-sunset.jpg'),
(2, 'Tech Night', 'John Summit', 'Tech house com grade de laser, fumaça e pista estendida até as 6h.', '2026-12-12 23:00:00', 110, 'tech-night.jpg'),
(5, 'Black & Pink', 'Peggy Gou', 'Dress code preto e rosa, lista reduzida e a DJ mais estilosa da cena como convidada.', '2026-12-19 23:00:00', 120, 'black-pink.jpg'),
(4, 'Réveillon Elite', 'Purple Disco Machine', 'A virada do ano na Isadora House: open bar, queima de fogos e disco house até o sol nascer.', '2026-12-31 22:00:00', 350, 'reveillon.jpg'),
(3, 'Afro Sessions', 'Black Coffee', 'Afro house, percussão ao vivo e a pista mais quente de janeiro.', '2027-01-08 23:00:00', 130, 'afro-sessions.jpg'),
(1, 'Noite das Plumas', 'Isadora', 'O figurino volta à pista: plumas, brilho e deep house vocal com a anfitriã da casa.', '2027-01-15 23:00:00', 80, 'noite-das-plumas.jpg');

-- DJ de cada noite (foto, música e vídeo). O "Open Bar de Halloween" é b2b e fica sem.
UPDATE shows SET dj_bio = 'A anfitriã da casa. Plumas, brilho e deep house do começo ao fim da noite.', dj_musica = 'FISHER - Losing It', dj_video = 'y902FSus0fI', dj_foto = 'isadora.jpg', dj_credito = 'Foto: acervo do grupo' WHERE dj = 'Isadora';
UPDATE shows SET dj_bio = 'O projeto do australiano Kevin Parker, que mistura psicodelia e pista de dança. Está na trilha de GTA VI.', dj_musica = 'Flower in a Hurricane (Justice com Tame Impala e SZA) · GTA VI', dj_video = 'oyNhxOYiCos', dj_foto = 'tame-impala-gta6.jpg', dj_credito = 'Imagem: Grand Theft Auto VI · Rockstar Games' WHERE dj = 'Tame Impala';
UPDATE shows SET dj_bio = 'DJ e produtor norte-americano, um dos nomes mais fortes do tech house.', dj_musica = 'Where You Are (com Hayla)', dj_video = 'J5pEHqOn7i0', dj_foto = 'john-summit.jpg', dj_credito = 'Foto: InvadingInvader, CC BY 4.0, via Wikimedia Commons' WHERE dj = 'John Summit';
UPDATE shows SET dj_bio = 'DJ e produtora sul-coreana radicada em Berlim, ícone da moda e da house music.', dj_musica = '(It Goes Like) Nanana', dj_video = 'sCz5y84dwuA', dj_foto = 'peggy-gou.jpg', dj_credito = 'Foto: Davide Guidone, domínio público, via Wikimedia Commons' WHERE dj = 'Peggy Gou';
UPDATE shows SET dj_bio = 'Produtor alemão que leva o brilho da disco para a pista eletrônica.', dj_musica = 'Hypnotized', dj_video = 'UbYQErtM9Zk', dj_foto = 'purple-disco-machine.jpg', dj_credito = 'Foto: CC BY 4.0, via Wikimedia Commons' WHERE dj = 'Purple Disco Machine';
UPDATE shows SET dj_bio = 'DJ sul-africano vencedor do Grammy, referência mundial do afro house.', dj_musica = 'Drive (com David Guetta e Delilah Montagu)', dj_video = 'vu1QsEUVLQs', dj_foto = 'black-coffee.jpg', dj_credito = 'Foto: DeepBluuue, CC0, via Wikimedia Commons' WHERE dj = 'Black Coffee';

INSERT INTO reservas (show_id, nome, email, telefone, pessoas, tipo, extras, total) VALUES
(6, 'Camila Ferraz', 'camila@exemplo.com', '(11) 98877-2210', 4, 'VIP', 'Kit aniversário', 910),
(7, 'Bruno Alves', 'bruno@exemplo.com', '(11) 97766-1100', 8, 'Camarote', 'Espumante extra, Fotógrafo da noite', 1980),
(8, 'Letícia Moura', 'leticia@exemplo.com', '(11) 96655-3300', 2, 'Pista', NULL, 240),
-- reservas da cliente de exemplo (aparecem na página Minha conta dela)
(8, 'Valentina Rocha', 'cliente@isadorahouse.com', '(11) 95555-1234', 3, 'VIP', 'Kit aniversário', 810),
(9, 'Valentina Rocha', 'cliente@isadorahouse.com', '(11) 95555-1234', 8, 'Camarote', 'Espumante extra', 1780),
(2, 'Valentina Rocha', 'cliente@isadorahouse.com', '(11) 95555-1234', 2, 'Pista', NULL, 120);
