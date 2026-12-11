<!DOCTYPE html>
<html lang="pt-BR" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? 'Isadora House Elite · A noite tem uma nova frequência') ?></title>
    <meta name="description" content="Isadora House Elite: boate de house music com agenda de noites, DJs residentes, galeria e reservas VIP.">
    <meta name="author" content="Grupo 6 - Laboratório de Programação 3">
    <meta property="og:title" content="Isadora House Elite">
    <meta property="og:description" content="A noite tem uma nova frequência. Agenda, DJs residentes e reservas VIP.">
    <meta property="og:image" content="<?= BASE_URL ?>/views/img/hero.jpg">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#09090B">
    <link rel="icon" href="<?= BASE_URL ?>/views/img/favicon.svg" type="image/svg+xml">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500&family=Playfair+Display:ital@1&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/views/css/style.css">
    <!-- Avisa o CSS que o JavaScript está ligado (sem JS, nada fica escondido) -->
    <script>document.documentElement.classList.add('js');</script>
</head>

<body data-base="<?= url('') ?>">
    <header class="main-header sticky-top">
        <nav class="navbar navbar-expand-lg" aria-label="Menu principal">
            <div class="container">
                <a class="navbar-brand" href="<?= url('/') ?>">
                    <img src="<?= BASE_URL ?>/views/img/logo.png" alt="Isadora House" class="logo" width="104" height="64">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menu">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="menu">
                    <ul class="navbar-nav mx-auto">
                        <li class="nav-item"><a class="nav-link" href="<?= url('/#essencia') ?>">Essência</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= url('/agenda') ?>">Agenda</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= url('/djs') ?>">Line-up</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= url('/galeria') ?>">Galeria</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= url('/reserva') ?>">Área VIP</a></li>
                    </ul>
                    <?php if (!empty($_SESSION['usuario'])): ?>
                        <!-- Logado: botão bem visível para a página da pessoa -->
                        <div class="usuario">
                            <a class="conta-btn" href="<?= url('/minha-conta') ?>">
                                <span class="conta-avatar"><?= htmlspecialchars(mb_substr($_SESSION['usuario']['nome'], 0, 1)) ?></span>
                                <span class="conta-texto">
                                    <small>Minha conta</small>
                                    <?= htmlspecialchars(explode(' ', $_SESSION['usuario']['nome'])[0]) ?>
                                </span>
                            </a>
                            <?php if ($_SESSION['usuario']['admin']): ?>
                                <a class="usuario-link" href="<?= url('/admin') ?>">Painel</a>
                            <?php endif; ?>
                            <a class="usuario-link" href="<?= url('/sair') ?>">Sair</a>
                        </div>
                    <?php else: ?>
                        <div class="usuario">
                            <a class="usuario-link" href="<?= url('/cadastro') ?>">Criar conta</a>
                            <a class="btn btn-contorno btn-sm" href="<?= url('/login') ?>">Faça o Login</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    </header>
    <main>
        <?php if (!empty($_SESSION['mensagem'])): ?>
            <!-- Mensagem de feedback (sucesso ou erro). Aparece uma vez e some sozinha. -->
            <div class="aviso aviso-<?= $_SESSION['mensagem']['tipo'] ?>" role="status">
                <span class="aviso-icone" aria-hidden="true"><?= $_SESSION['mensagem']['tipo'] === 'sucesso' ? '✓' : '!' ?></span>
                <?= htmlspecialchars($_SESSION['mensagem']['texto']) ?>
            </div>
            <?php unset($_SESSION['mensagem']); ?>
        <?php endif; ?>
