<?php
// Card de um show. Antes de incluir, a variável $s precisa ter o show.
$dias = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$meses = ['Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun', 'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez'];
$data = strtotime($s['data_show']);
$imagem = $s['imagem'] ? '/isadora-house/uploads/shows/' . $s['imagem'] : '/isadora-house/views/img/sem-imagem.jpg';
?>
<a class="card-show" href="/isadora-house/show?id=<?= $s['id'] ?>">
    <div class="card-show-img">
        <img src="<?= htmlspecialchars($imagem) ?>" alt="Arte da noite <?= htmlspecialchars($s['titulo']) ?>" loading="lazy">
        <time class="selo-data" datetime="<?= date('Y-m-d\TH:i', $data) ?>">
            <b><?= date('d', $data) ?></b><?= $meses[date('n', $data) - 1] ?>
        </time>
    </div>
    <div class="card-show-info">
        <span class="quando"><?= $dias[date('w', $data)] ?> · <?= date('H\h', $data) ?><?= !empty($s['categoria_nome']) ? ' · ' . htmlspecialchars($s['categoria_nome']) : '' ?></span>
        <h3><?= htmlspecialchars($s['titulo']) ?></h3>
        <p><?= htmlspecialchars($s['dj']) ?></p>
        <div class="card-show-rodape">
            <span class="preco"><?= $s['preco'] > 0 ? 'R$ ' . number_format($s['preco'], 2, ',', '.') : 'Lista VIP' ?></span>
            <span class="seta" aria-hidden="true">→</span>
        </div>
    </div>
</a>
