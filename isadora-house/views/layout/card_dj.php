<?php
// Card de um DJ com foto e botão de tocar a música. Antes de incluir, $dj precisa ter o DJ.
$temFoto = $dj['foto'] && file_exists(__DIR__ . '/../../uploads/djs/' . $dj['foto']);
?>
<article class="card-dj">
    <div class="card-dj-foto">
        <?php if ($temFoto): ?>
            <img src="<?= BASE_URL ?>/uploads/djs/<?= htmlspecialchars($dj['foto']) ?>" alt="Foto de <?= htmlspecialchars($dj['nome']) ?>" loading="lazy">
        <?php else: ?>
            <span class="avatar"><?= htmlspecialchars(mb_substr($dj['nome'], 0, 1)) ?></span>
        <?php endif; ?>
        <span class="card-dj-estilo"><?= htmlspecialchars($dj['estilo']) ?></span>
    </div>
    <div class="card-dj-info">
        <h3><?= htmlspecialchars($dj['nome']) ?></h3>
        <?php if (!empty($dj['bio'])): ?>
            <p><?= htmlspecialchars($dj['bio']) ?></p>
        <?php endif; ?>

        <?php if (!empty($dj['video'])): ?>
            <button type="button" class="faixa-musica" data-video="<?= htmlspecialchars($dj['video']) ?>" data-musica="<?= htmlspecialchars($dj['musica'] ?: 'Música em destaque') ?>" data-artista="<?= htmlspecialchars($dj['nome']) ?>">
                <span class="play" aria-hidden="true">▶</span>
                <span class="faixa-texto">
                    <small>Ouvir agora</small>
                    <b><?= htmlspecialchars($dj['musica'] ?: 'Música em destaque') ?></b>
                </span>
                <span class="barras" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            </button>
        <?php endif; ?>

        <?php if (!empty($dj['show_id']) && strtotime($dj['show_data']) >= time()): ?>
            <a class="dj-noite" href="<?= url('/show?id=') ?><?= $dj['show_id'] ?>">Toca em <b><?= htmlspecialchars($dj['show_titulo']) ?></b> · <?= date('d/m', strtotime($dj['show_data'])) ?> →</a>
        <?php endif; ?>

        <?php if (!empty($dj['credito'])): ?>
            <small class="credito"><?= htmlspecialchars($dj['credito']) ?></small>
        <?php endif; ?>
    </div>
</article>
