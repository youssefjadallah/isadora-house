# Isadora House Elite

Trabalho final de **Laboratório de Programação 3** (prof. Dênis H. D. Lima) · **Grupo 6** · tema: **Elite**.

Site da boate de luxo **Isadora House**, da série *Elite*: agenda de festas com filtro por categoria, reservas VIP, galeria das noites anteriores, DJs com música em destaque e uma área exclusiva para clientes. Tudo o que aparece no site é cadastrado por uma **área administrativa protegida por login**, que usa o mesmo banco de dados.

## Integrantes

- Gabriel Azevedo Marques
- Ryan Gabriel Couto da Silva
- Thiago Fernandes Silva Côrtes
- Youssef Ismail Ribeiro Jadallah

## Como instalar (XAMPP)

1. Copie a pasta para `C:\xampp\htdocs\` (ex.: `C:\xampp\htdocs\isadora-house`). O nome da pasta pode ser qualquer um: o site descobre o endereço sozinho.
2. No painel do XAMPP, ligue o **Apache** e o **MySQL**.
3. Abra http://localhost/phpmyadmin → **Importar** → escolha `schema.sql` → **Executar**. Isso cria o banco `isadora_db` com as tabelas e os dados de exemplo (pode importar de novo para zerar tudo).
4. Abra http://localhost/isadora-house/ (troque `isadora-house` pelo nome da sua pasta).

> Se os links aparecerem como `index.php/agenda`, está tudo certo: o Apache desse computador está ignorando o `.htaccess` (mod_rewrite desligado), e o site usa esse formato, que funciona sem configurar nada. Para ter os links curtos, ative o `mod_rewrite` e `AllowOverride All` no `httpd.conf` do XAMPP.

## Credenciais de teste

| Perfil | E-mail | Senha | Para onde vai |
|---|---|---|---|
| Administrador | admin@isadorahouse.com | admin123 | Painel (`/admin`) |
| Cliente | cliente@isadorahouse.com | cliente123 | Minha conta (já tem 3 reservas) |

O acesso ao painel fica no link discreto **Área restrita**, no rodapé do site.

## 1. Planejamento

**Nome do projeto:** Isadora House Elite.

**Identidade visual** (seguindo o Figma do grupo):
- Cores: preto `#09090B`, rosa `#F3A2CC`, creme `#F5F1EB` e vinho `#21171F`, no clima neon das festas da série.
- Fontes: **Inter** (textos) e **Playfair Display itálico** (palavras em destaque).
- Logo: asas brancas com "Isadora House".
- Estilo: fotos escuras com luz rosa e roxa, granulado de filme, letreiros em neon e animações suaves.

**Funcionalidades:**
- Site público: página inicial, agenda com filtro por categoria, página de cada noite, galeria das noites anteriores, line-up de DJs com player de música e Área VIP com pacotes.
- Área do cliente: criar conta, entrar, reservar (pacote, extras e valor estimado), ver o ingresso da próxima noite, nível de membro, cancelar reservas e trocar nome e senha.
- Painel: CRUD de shows (com upload da imagem da noite e da foto do DJ), categorias e usuários, além da lista de reservas.

**Limites do sistema:**
- O visitante só **consulta** o site: navegar não exige login, e o conteúdo (shows, categorias e DJs) só muda pelo painel.
- O banco tem no máximo **4 tabelas**. Por isso o DJ de cada noite fica guardado no próprio show, e a página Line-up é montada a partir dos shows.
- Reservar e ver a "Minha conta" exige uma conta de cliente. Essa é a "área exclusiva para clientes VIP" pedida no tema.
- O pagamento não é feito pelo site: o valor é uma estimativa e o pagamento é na entrada.
- O painel só abre para usuários com perfil de administrador.

## 2 e 3. Layout e páginas

| Página | Endereço |
|---|---|
| Inicial (igual ao Figma) | `/` |
| Agenda com filtro por categoria | `/agenda` e `/agenda?categoria=2` |
| Detalhe de uma noite | `/show?id=7` |
| Galeria das noites anteriores | `/galeria` |
| Line-up (DJs e músicas, montado a partir dos shows) | `/djs` |
| Área VIP (pacotes e reserva) | `/reserva` |
| Entrar / Criar conta | `/login` e `/cadastro` |
| Minha conta | `/minha-conta` |
| Painel | `/admin` |

## 4. Integração site + sistema: onde está cada requisito

| Requisito | Onde está |
|---|---|
| Tela de login (e-mail e senha) | `views/usuarios/login.php`, `UsuarioController::login()` |
| Cadastro de usuários pelo painel + admin inicial | `UsuarioController::adicionar()` e `editar()`, admin no `schema.sql` |
| Senhas com `password_hash()` e `password_verify()` | `models/Usuario.php` (salvar e atualizarSenha), `UsuarioController::login()` |
| Nenhuma página do painel sem login | `index.php`: bloqueia toda rota que começa com `/admin` |
| Sessão que expira (30 minutos sem uso) | `index.php`, com a mensagem "Sua sessão expirou" |
| Logout destruindo a sessão | `UsuarioController::sair()` (`session_destroy()`) |
| Mensagens de feedback | `$_SESSION['mensagem']`, mostrada em `views/layout/header.php` (login inválido, sessão expirada, acesso negado, salvo/excluído com sucesso) |
| CRUD de produtos (shows) com upload de imagem | `ShowController`, `views/shows/`, pasta `uploads/shows/` |
| CRUD de categorias | `CategoriaController`, `views/categorias/` |
| Relacionamento entre as tabelas | `shows.categoria_id` → `categorias.id` (chave estrangeira); não deixa excluir categoria que ainda tem shows |
| Página inicial com destaques | `views/home.php` (próximas noites e line-up vindos do banco) |
| Listagem com imagem, nome, descrição e campos | `views/shows/agenda.php` |
| Filtro por categoria | `ShowController::agenda()` e `Show::proximos()` |
| Página de detalhes | `views/shows/detalhe.php` |
| Menu e rodapé | `views/layout/header.php` e `footer.php` |
| Link discreto para o painel | "Área restrita" no rodapé |

## Banco de dados (4 tabelas)

| Tabela | Para que serve | Ligação |
|---|---|---|
| `usuarios` | equipe (admin = 1) e clientes (admin = 0); senha criptografada | |
| `categorias` | estilos das noites (filtro da agenda) | |
| `shows` | as noites da agenda (o "produto"), com o DJ da noite (foto, música e vídeo) | `categoria_id` → `categorias.id` |
| `reservas` | pedidos da Área VIP (pacote, extras e total) | `show_id` → `shows.id` |

## Organização do código (MVC, igual ao projeto da aula)

```
isadora-house/
├── .htaccess            manda todos os endereços para o index.php
├── index.php            rotas, sessão e proteção do painel
├── schema.sql           banco de dados com dados de exemplo
├── config/Database.php  conexão PDO
├── controllers/         Home, Show, Categoria, Reserva, Usuario, Painel
├── models/              Show, Categoria, Reserva, Usuario (uma classe por tabela)
├── views/
│   ├── layout/          header, footer, nav do painel, cards reaproveitados
│   ├── css/style.css    todo o visual
│   ├── js/site.js       animações, player de música, troca de página e resumo da reserva
│   ├── img/ e video/    imagens e vídeo do Figma
│   └── shows/, categorias/, reservas/, usuarios/, painel/
└── uploads/             imagens dos shows e fotos dos DJs enviadas pelo painel
```

## Extras (os 20% de "atividades extras")

- **HTML5 semântico** (`header`, `nav`, `main`, `section`, `article`, `aside`, `time`, `dl`) e **metadados**: description, Open Graph, theme-color e favicon.
- **Dados estruturados schema.org (JSON-LD)** em cada noite (`MusicEvent`), o formato que o Google usa para mostrar eventos.
- **Bibliotecas:** Bootstrap 5.3 (grade, menu do celular, acordeão das perguntas) e Google Fonts.
- **API do YouTube (embed):** o player toca a música oficial de cada DJ e **continua tocando ao trocar de página**, porque o site troca só o conteúdo com `fetch()` e `history.pushState()`.
- **JavaScript:** animações ao rolar a página (`IntersectionObserver`), parallax, resumo da reserva calculado na hora.
- **Segurança:** consultas preparadas com PDO (contra SQL injection), `htmlspecialchars()` em tudo que é mostrado (contra XSS), tipo das imagens conferido com `mime_content_type()`, `session_regenerate_id()` no login.
- **Imagens:** fotos melhoradas com super-resolução por IA (OpenCV EDSR) e artes em neon criadas com Python (Pillow).
- **Acessibilidade e celular:** layout responsivo, textos alternativos nas imagens e respeito a quem prefere menos movimento (`prefers-reduced-motion`).

## Créditos

- Fotos e vídeo da Isadora e da festa: material do Figma do grupo (série *Elite*, Netflix), usado só para fins educacionais.
- Artes em neon das noites: criadas pelo grupo.
- Fotos dos DJs convidados: Wikimedia Commons, com licenças livres (o crédito aparece em cada card).
- Imagem do GTA VI: Rockstar Games, usada só para fins educacionais.
- Músicas: tocadas pelos players oficiais do YouTube.
