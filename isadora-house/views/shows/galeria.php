<?php $titulo = 'Galeria das noites · Isadora House Elite'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<section class="topo-pagina" style="--foto: url('/isadora-house/views/img/pessoas.jpg')">
    <div class="container">
        <p class="eyebrow">Galeria das noites</p>
        <h1>Onde o som encontra <span class="it">a liberdade.</span></h1>
        <p class="texto">As noites que já aconteceram na Isadora House.</p>
    </div>
</section>

<section class="secao">
    <div class="container">
        <?php if (!empty($shows)): ?>
            <div class="galeria">
                <?php foreach ($shows as $i => $s): ?>
                    <?php $imagem = $s['imagem'] ? '/isadora-house/uploads/shows/' . $s['imagem'] : '/isadora-house/views/img/sem-imagem.jpg'; ?>
                    <a class="galeria-item revelar" style="--atraso: <?= ($i % 4) * 0.08 ?>s" href="/isadora-house/show?id=<?= $s['id'] ?>">
                        <img src="<?= htmlspecialchars($imagem) ?>" alt="Foto da noite <?= htmlspecialchars($s['titulo']) ?>" loading="lazy">
                        <span>
                            <b><?= htmlspecialchars($s['titulo']) ?></b>
                            <?= date('d/m/Y', strtotime($s['data_show'])) ?> · <?= htmlspecialchars($s['dj']) ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="vazio">As fotos das primeiras noites chegam em breve.</p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
