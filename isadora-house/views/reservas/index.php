<?php $titulo = 'Reservas · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Reservas recebidas</h3>
            <span class="text-secondary"><?= count($reservas) ?> no total</span>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Noite</th>
                        <th>Nome</th>
                        <th>Contato</th>
                        <th>Pacote</th>
                        <th>Pessoas</th>
                        <th>Total</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($reservas)): ?>
                        <?php foreach ($reservas as $reserva): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($reserva['titulo']) ?><br>
                                    <small class="text-secondary"><?= date('d/m/Y', strtotime($reserva['data_show'])) ?></small>
                                </td>
                                <td><?= htmlspecialchars($reserva['nome']) ?></td>
                                <td>
                                    <?= htmlspecialchars($reserva['email']) ?><br>
                                    <small class="text-secondary"><?= htmlspecialchars($reserva['telefone']) ?></small>
                                </td>
                                <td>
                                    <span class="badge text-bg-light"><?= htmlspecialchars($reserva['tipo']) ?></span>
                                    <?php if ($reserva['extras']): ?>
                                        <small class="d-block text-secondary mt-1">+ <?= htmlspecialchars($reserva['extras']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td><?= $reserva['pessoas'] ?></td>
                                <td class="text-nowrap">R$ <?= number_format($reserva['total'], 2, ',', '.') ?></td>
                                <td class="text-center">
                                    <a href="<?= url('/admin/reservas/excluir?id=') ?><?= $reserva['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir esta reserva?');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Nenhuma reserva recebida.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
