<?php
$titulo = 'Minha conta · Isadora House Elite';
$primeiroNome = explode(' ', $usuario['nome'])[0];
$dias = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$totalEstimado = array_sum(array_column($futuras, 'total'));

// Progresso até o próximo nível (de 0 a 100%)
$progresso = 100;
if ($proximoNivel) {
    $progresso = min(100, round(count($reservas) / $niveis[$proximoNivel]['minimo'] * 100));
}
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- Topo com a pessoa e os números da conta -->
<section class="topo-pagina topo-conta" style="--foto: url('/isadora-house/views/img/festa.jpg')">
    <div class="container">
        <div class="perfil">
            <span class="avatar avatar-grande"><?= htmlspecialchars(mb_substr($usuario['nome'], 0, 1)) ?></span>
            <div>
                <p class="eyebrow">Minha conta · membro desde <?= date('m/Y', strtotime($usuario['criado_em'])) ?></p>
                <h1>Olá, <span class="it"><?= htmlspecialchars($primeiroNome) ?>.</span></h1>
                <span class="nivel-selo nivel-<?= strtolower($nivel) ?>">Membro <?= $nivel ?></span>
            </div>
        </div>

        <?php if ($aviso): ?>
            <p class="aviso-ok mt-4">✓ <?= $aviso ?></p>
        <?php endif; ?>

        <div class="numeros numeros-conta-topo">
            <div><b><?= count($futuras) ?></b><span>próximas noites</span></div>
            <div><b><?= count($passadas) ?></b><span>noites vividas</span></div>
            <div><b><?= count($reservas) ?></b><span>reservas no total</span></div>
            <div><b>R$ <?= number_format($totalEstimado, 0, ',', '.') ?></b><span>em reservas futuras</span></div>
        </div>
    </div>
</section>

<section class="secao">
    <div class="container">
        <div class="row g-5">

            <!-- Menu lateral da conta -->
            <div class="col-lg-3">
                <nav class="menu-conta" aria-label="Menu da minha conta">
                    <a href="#proxima">Próxima noite</a>
                    <a href="#reservas">Minhas reservas</a>
                    <a href="#nivel">Meu nível</a>
                    <a href="#dados">Meus dados</a>
                    <a href="/isadora-house/reserva">+ Nova reserva</a>
                    <?php if ($usuario['admin']): ?>
                        <a href="/isadora-house/admin">Abrir o painel</a>
                    <?php endif; ?>
                    <a href="/isadora-house/sair" class="sair">Sair da conta</a>
                </nav>
            </div>

            <div class="col-lg-9">

                <!-- Próxima noite em forma de ingresso -->
                <div id="proxima" class="bloco-conta revelar">
                    <h2 class="subtitulo">Sua próxima noite</h2>

                    <?php if ($proxima): ?>
                        <?php
                        $data = strtotime($proxima['data_show']);
                        $faltam = max(0, (int) ceil(($data - time()) / 86400));
                        $imagem = $proxima['imagem'] ? '/isadora-house/uploads/shows/' . $proxima['imagem'] : '/isadora-house/views/img/sem-imagem.jpg';
                        ?>
                        <article class="ingresso">
                            <img class="ingresso-img" src="<?= htmlspecialchars($imagem) ?>" alt="Arte da noite <?= htmlspecialchars($proxima['titulo']) ?>">
                            <div class="ingresso-info">
                                <span class="contagem-dias"><?= $faltam === 0 ? 'É hoje!' : ($faltam === 1 ? 'Falta 1 dia' : 'Faltam ' . $faltam . ' dias') ?></span>
                                <h3><?= htmlspecialchars($proxima['titulo']) ?></h3>
                                <p><?= $dias[date('w', $data)] ?>, <?= date('d/m/Y', $data) ?> · abertura às <?= date('H\h', $data) ?></p>
                                <dl>
                                    <div><dt>Pacote</dt><dd><?= htmlspecialchars($proxima['tipo']) ?></dd></div>
                                    <div><dt>Pessoas</dt><dd><?= $proxima['pessoas'] ?></dd></div>
                                    <div><dt>Total</dt><dd>R$ <?= number_format($proxima['total'], 0, ',', '.') ?></dd></div>
                                </dl>
                                <?php if ($proxima['extras']): ?>
                                    <p class="extras-reserva">+ <?= htmlspecialchars($proxima['extras']) ?></p>
                                <?php endif; ?>
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    <a class="btn btn-rosa btn-sm" href="/isadora-house/show?id=<?= $proxima['show_id'] ?>">Ver a noite</a>
                                    <?php foreach ($djsProxima as $dj): ?>
                                        <?php if ($dj['video']): ?>
                                            <button type="button" class="btn btn-contorno btn-sm btn-ouvir" data-video="<?= htmlspecialchars($dj['video']) ?>" data-musica="<?= htmlspecialchars($dj['musica'] ?: 'Música em destaque') ?>" data-artista="<?= htmlspecialchars($dj['nome']) ?>">
                                                <span class="play" aria-hidden="true">▶</span> Ouvir <?= htmlspecialchars($dj['nome']) ?>
                                            </button>
                                        <?php endif; ?>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <!-- Canhoto do ingresso com o código da reserva -->
                            <div class="ingresso-canhoto">
                                <small>Reserva</small>
                                <b>#IH<?= str_pad($proxima['id'], 4, '0', STR_PAD_LEFT) ?></b>
                                <span class="codigo-barras" aria-hidden="true"></span>
                                <small>Diga seu nome na entrada VIP</small>
                            </div>
                        </article>
                    <?php else: ?>
                        <div class="vazio">
                            <p class="mb-3">Você ainda não tem nenhuma noite marcada.</p>
                            <a class="btn btn-rosa" href="/isadora-house/agenda">Escolher minha noite</a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Lista de reservas -->
                <div id="reservas" class="bloco-conta revelar">
                    <h2 class="subtitulo">Minhas reservas</h2>

                    <h3 class="rotulo-lista">Próximas (<?= count($futuras) ?>)</h3>
                    <?php if (!empty($futuras)): ?>
                        <div class="minhas-reservas">
                            <?php foreach ($futuras as $r): ?>
                                <?php include __DIR__ . '/reserva_item.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="texto">Nenhuma reserva para as próximas noites.</p>
                    <?php endif; ?>

                    <?php if (!empty($passadas)): ?>
                        <h3 class="rotulo-lista mt-4">Histórico (<?= count($passadas) ?>)</h3>
                        <div class="minhas-reservas">
                            <?php foreach ($passadas as $r): ?>
                                <?php include __DIR__ . '/reserva_item.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Nível de membro -->
                <div id="nivel" class="bloco-conta revelar">
                    <h2 class="subtitulo">Meu nível</h2>
                    <div class="nivel-caixa">
                        <div class="nivel-barra-topo">
                            <span>Você é <b>Membro <?= $nivel ?></b></span>
                            <span><?= $proximoNivel ? 'Faltam ' . ($niveis[$proximoNivel]['minimo'] - count($reservas)) . ' reserva(s) para ' . $proximoNivel : 'Nível máximo!' ?></span>
                        </div>
                        <div class="nivel-barra"><span style="width: <?= $progresso ?>%"></span></div>

                        <div class="row g-3 mt-2">
                            <?php foreach ($niveis as $nome => $info): ?>
                                <div class="col-md-4">
                                    <div class="nivel-card <?= $nome === $nivel ? 'atual' : '' ?> <?= count($reservas) >= $info['minimo'] ? 'liberado' : '' ?>">
                                        <span class="nivel-selo nivel-<?= strtolower($nome) ?>"><?= $nome ?></span>
                                        <small><?= $info['minimo'] ?>+ reservas</small>
                                        <p><?= $info['beneficio'] ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Dados da conta -->
                <div id="dados" class="bloco-conta revelar">
                    <h2 class="subtitulo">Meus dados</h2>

                    <?php if ($erro): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
                    <?php endif; ?>

                    <div class="row g-4">
                        <div class="col-md-6">
                            <form action="/isadora-house/minha-conta/perfil" method="POST" class="form-isadora caixa-form">
                                <h3>Perfil</h3>
                                <label for="nome">Nome</label>
                                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($usuario['nome']) ?>" required class="form-control">

                                <label for="email-conta">E-mail</label>
                                <input type="email" id="email-conta" value="<?= htmlspecialchars($usuario['email']) ?>" class="form-control" disabled>

                                <button type="submit" class="btn btn-rosa w-100 mt-4">Salvar nome</button>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form action="/isadora-house/minha-conta/senha" method="POST" class="form-isadora caixa-form">
                                <h3>Trocar senha</h3>
                                <label for="atual">Senha atual</label>
                                <input type="password" id="atual" name="atual" required class="form-control" autocomplete="current-password">

                                <label for="nova">Senha nova</label>
                                <input type="password" id="nova" name="nova" required minlength="6" class="form-control" autocomplete="new-password">

                                <label for="confirmar">Confirmar senha nova</label>
                                <input type="password" id="confirmar" name="confirmar" required minlength="6" class="form-control" autocomplete="new-password">

                                <button type="submit" class="btn btn-contorno w-100 mt-4">Trocar senha</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<?php if (!empty($proximos)): ?>
<section class="secao secao-escura">
    <div class="container">
        <div class="cabeca-secao">
            <h2 class="titulo revelar">Próximas <span class="it">noites da casa.</span></h2>
            <a class="btn btn-contorno revelar" href="/isadora-house/agenda">Agenda completa →</a>
        </div>
        <div class="row g-4">
            <?php foreach ($proximos as $i => $s): ?>
                <div class="col-sm-6 col-lg-4 revelar" style="--atraso: <?= $i * 0.1 ?>s">
                    <?php include __DIR__ . '/../layout/card_show.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
