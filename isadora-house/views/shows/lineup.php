<?php $titulo = 'Line-up · Isadora House Elite'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<section class="topo-pagina" style="--foto: url('<?= BASE_URL ?>/views/img/hero.jpg')">
    <div class="container">
        <p class="eyebrow">Line-up da temporada</p>
        <h1>Quem faz a pista <span class="it">acontecer.</span></h1>
        <p class="texto">A anfitriã da casa e os convidados que tocam nas próximas noites. Aperte o play para ouvir a música de cada um.</p>
    </div>
</section>

<section class="secao">
    <div class="container">
        <?php if (!empty($djs)): ?>
            <div class="row g-4">
                <?php foreach ($djs as $i => $dj): ?>
                    <div class="col-md-6 col-lg-4 revelar" style="--atraso: <?= ($i % 3) * 0.1 ?>s">
                        <?php include __DIR__ . '/../layout/card_dj.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="vazio">O line-up será anunciado em breve.</p>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
