<?php
// Uma reserva na lista da página Minha conta. Antes de incluir, $r precisa ter a reserva.
$data = strtotime($r['data_show']);
$passou = $data < time();
$imagem = $r['imagem'] ? '/isadora-house/uploads/shows/' . $r['imagem'] : '/isadora-house/views/img/sem-imagem.jpg';
?>
<article class="minha-reserva <?= $passou ? 'passou' : '' ?>">
    <img src="<?= htmlspecialchars($imagem) ?>" alt="Arte da noite <?= htmlspecialchars($r['titulo']) ?>">
    <div class="minha-reserva-info">
        <span class="status"><?= $passou ? 'Já aconteceu' : 'Pedido enviado' ?> · #IH<?= str_pad($r['id'], 4, '0', STR_PAD_LEFT) ?></span>
        <h3><a href="/isadora-house/show?id=<?= $r['show_id'] ?>"><?= htmlspecialchars($r['titulo']) ?></a></h3>
        <p><?= $dias[date('w', $data)] ?>, <?= date('d/m/Y \à\s H\h', $data) ?> · <?= htmlspecialchars($r['tipo']) ?> · <?= $r['pessoas'] ?> <?= $r['pessoas'] == 1 ? 'pessoa' : 'pessoas' ?></p>
        <?php if ($r['extras']): ?>
            <p class="extras-reserva">+ <?= htmlspecialchars($r['extras']) ?></p>
        <?php endif; ?>
    </div>
    <div class="valor-reserva">
        <small>Total estimado</small>
        <b>R$ <?= number_format($r['total'], 0, ',', '.') ?></b>
    </div>
    <?php if (!$passou): ?>
        <a class="btn btn-contorno btn-sm" href="/isadora-house/minha-conta/cancelar?id=<?= $r['id'] ?>"
            onclick="return confirm('Tem certeza que deseja cancelar esta reserva?');">Cancelar</a>
    <?php endif; ?>
</article>
