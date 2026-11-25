<?php
$titulo = $show['titulo'] . ' · Isadora House Elite';
$imagem = $show['imagem'] ? '/isadora-house/uploads/shows/' . $show['imagem'] : '/isadora-house/views/img/sem-imagem.jpg';
$jaPassou = strtotime($show['data_show']) < time();
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- Metadados do evento no padrão schema.org: o Google entende que esta página é uma festa -->
<script type="application/ld+json">
<?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'MusicEvent',
    'name' => $show['titulo'],
    'description' => $show['descricao'],
    'startDate' => date('c', strtotime($show['data_show'])),
    'image' => 'http://localhost' . $imagem,
    'performer' => ['@type' => 'Person', 'name' => $show['dj']],
    'location' => [
        '@type' => 'Place',
        'name' => 'Isadora House Elite',
        'address' => 'Rua Augusta, 1200, São Paulo'
    ],
    'offers' => ['@type' => 'Offer', 'price' => $show['preco'], 'priceCurrency' => 'BRL']
], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_PRETTY_PRINT) ?>
</script>

<section class="secao">
    <div class="container">
        <a class="voltar" href="/isadora-house/<?= $jaPassou ? 'galeria' : 'agenda' ?>">← Voltar para <?= $jaPassou ? 'a galeria' : 'a agenda' ?></a>

        <div class="row g-5 align-items-center mt-1">
            <div class="col-lg-5">
                <div class="revelar-img">
                    <img class="foto-detalhe" src="<?= htmlspecialchars($imagem) ?>" alt="Arte da noite <?= htmlspecialchars($show['titulo']) ?>">
                </div>
            </div>
            <div class="col-lg-7 ps-lg-5">
                <p class="eyebrow revelar">
                    <a class="link-categoria" href="/isadora-house/agenda?categoria=<?= $show['categoria_id'] ?>"><?= htmlspecialchars($show['categoria_nome']) ?></a>
                    · <?= date('d/m/Y \à\s H\h', strtotime($show['data_show'])) ?>
                </p>
                <h1 class="titulo revelar"><?= htmlspecialchars($show['titulo']) ?></h1>
                <p class="it frase revelar"><?= htmlspecialchars($show['dj']) ?></p>
                <?php if ($show['descricao']): ?>
                    <p class="texto revelar"><?= nl2br(htmlspecialchars($show['descricao'])) ?></p>
                <?php endif; ?>

                <div class="fatos revelar">
                    <div>
                        <span>Entrada</span>
                        <b><?= $show['preco'] > 0 ? 'R$ ' . number_format($show['preco'], 2, ',', '.') : 'Lista de convidados' ?></b>
                    </div>
                    <div>
                        <span>Local</span>
                        <b>Rua Augusta, 1200 · São Paulo</b>
                    </div>
                </div>

                <div class="revelar mt-4">
                    <?php if ($jaPassou): ?>
                        <p class="texto">Essa noite já aconteceu. Veja as próximas na agenda.</p>
                        <a class="btn btn-contorno btn-lg" href="/isadora-house/agenda">Ver a agenda</a>
                    <?php else: ?>
                        <a class="btn btn-rosa btn-lg" href="/isadora-house/reserva?show=<?= $show['id'] ?>">Reservar para esta noite</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($djs)): ?>
<section class="secao secao-escura">
    <div class="container">
        <p class="eyebrow revelar">Quem toca nesta noite</p>
        <h2 class="titulo revelar">Sinta a noite <span class="it">antes de chegar.</span></h2>
        <div class="row g-4 mt-2">
            <?php foreach ($djs as $i => $dj): ?>
                <div class="col-md-6 col-lg-4 revelar" style="--atraso: <?= $i * 0.1 ?>s">
                    <?php include __DIR__ . '/../layout/card_dj.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($outros)): ?>
<section class="secao">
    <div class="container">
        <div class="cabeca-secao">
            <h2 class="titulo revelar">Outras <span class="it">noites.</span></h2>
            <a class="btn btn-contorno revelar" href="/isadora-house/agenda">Agenda completa →</a>
        </div>
        <div class="row g-4">
            <?php foreach (array_values($outros) as $i => $s): ?>
                <div class="col-sm-6 col-lg-3 revelar" style="--atraso: <?= $i * 0.1 ?>s">
                    <?php include __DIR__ . '/../layout/card_show.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/../layout/footer.php'; ?>
