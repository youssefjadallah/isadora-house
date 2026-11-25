<?php
$titulo = 'Agenda · Isadora House Elite';
$dias = ['Domingo', 'Segunda', 'Terça', 'Quarta', 'Quinta', 'Sexta', 'Sábado'];
$meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<section class="topo-pagina" style="--foto: url('/isadora-house/views/img/balada.jpg')">
    <div class="container">
        <p class="eyebrow">Agenda · <?= count($shows) ?> <?= count($shows) === 1 ? 'noite' : 'noites' ?></p>
        <h1>Escolha a sua <span class="it">noite.</span></h1>
        <p class="texto">Todas as próximas noites da casa, com o DJ, o horário e o valor da entrada. Aperte o play para ouvir quem vai tocar.</p>

        <?php if (!empty($shows)): ?>
            <?php $faltam = max(0, (int) ceil((strtotime($shows[0]['data_show']) - time()) / 86400)); ?>
            <div class="proxima">
                <span class="ponto" aria-hidden="true"></span>
                Próxima noite: <b><?= htmlspecialchars($shows[0]['titulo']) ?></b>
                <?= $faltam === 0 ? 'é hoje!' : ($faltam === 1 ? 'é amanhã' : 'em ' . $faltam . ' dias') ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="secao">
    <div class="container">

        <!-- Filtro por categoria (vem da tabela categorias) -->
        <nav class="filtros" aria-label="Filtrar por categoria">
            <a href="/isadora-house/agenda" class="filtro <?= !$categoriaAtual ? 'ativo' : '' ?>">Todas</a>
            <?php foreach ($categorias as $c): ?>
                <a href="/isadora-house/agenda?categoria=<?= $c['id'] ?>" class="filtro <?= $categoriaAtual && $categoriaAtual['id'] == $c['id'] ? 'ativo' : '' ?>">
                    <?= htmlspecialchars($c['nome']) ?> <span><?= (int) $c['proximos'] ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <?php if ($categoriaAtual && $categoriaAtual['descricao']): ?>
            <p class="texto mb-4"><?= htmlspecialchars($categoriaAtual['descricao']) ?></p>
        <?php endif; ?>

        <?php if (!empty($shows)): ?>
            <div class="eventos">
                <?php foreach ($shows as $s): ?>
                    <?php
                    $data = strtotime($s['data_show']);
                    $imagem = $s['imagem'] ? '/isadora-house/uploads/shows/' . $s['imagem'] : '/isadora-house/views/img/sem-imagem.jpg';
                    $dj = $s['djs'][0] ?? null;
                    ?>
                    <article class="evento revelar">
                        <a class="evento-img" href="/isadora-house/show?id=<?= $s['id'] ?>">
                            <img src="<?= htmlspecialchars($imagem) ?>" alt="Arte da noite <?= htmlspecialchars($s['titulo']) ?>" loading="lazy">
                        </a>

                        <div class="evento-data">
                            <b><?= date('d', $data) ?></b>
                            <span><?= $meses[date('n', $data) - 1] ?> <?= date('Y', $data) ?></span>
                            <small><?= $dias[date('w', $data)] ?></small>
                        </div>

                        <div class="evento-info">
                            <a class="evento-tag" href="/isadora-house/agenda?categoria=<?= $s['categoria_id'] ?>"><?= htmlspecialchars($s['categoria_nome']) ?></a>
                            <h2><a href="/isadora-house/show?id=<?= $s['id'] ?>"><?= htmlspecialchars($s['titulo']) ?></a></h2>
                            <p class="evento-dj">com <span class="it"><?= htmlspecialchars($s['dj']) ?></span></p>
                            <?php if ($s['descricao']): ?>
                                <p class="evento-descricao"><?= htmlspecialchars($s['descricao']) ?></p>
                            <?php endif; ?>
                            <ul class="evento-detalhes">
                                <li>Abertura às <?= date('H\h', $data) ?></li>
                                <li>Rua Augusta, 1200</li>
                                <li>18+</li>
                            </ul>
                        </div>

                        <div class="evento-acoes">
                            <div class="evento-preco">
                                <small><?= $s['preco'] > 0 ? 'Entrada a partir de' : 'Entrada' ?></small>
                                <b><?= $s['preco'] > 0 ? 'R$ ' . number_format($s['preco'], 0, ',', '.') : 'Lista VIP' ?></b>
                            </div>
                            <a class="btn btn-rosa" href="/isadora-house/reserva?show=<?= $s['id'] ?>">Reservar</a>
                            <?php if ($dj && $dj['video']): ?>
                                <button type="button" class="btn btn-contorno btn-ouvir" data-video="<?= htmlspecialchars($dj['video']) ?>" data-musica="<?= htmlspecialchars($dj['musica'] ?: 'Música em destaque') ?>" data-artista="<?= htmlspecialchars($dj['nome']) ?>">
                                    <span class="play" aria-hidden="true">▶</span> Ouvir o DJ
                                </button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="vazio">Nenhuma noite <?= $categoriaAtual ? 'de ' . htmlspecialchars($categoriaAtual['nome']) . ' ' : '' ?>marcada por enquanto. <a href="/isadora-house/agenda">Ver todas as noites</a>.</p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
