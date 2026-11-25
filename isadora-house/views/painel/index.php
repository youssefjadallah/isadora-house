<?php $titulo = 'Painel · Isadora House Elite'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <div>
                <h3>Olá, <?= htmlspecialchars(explode(' ', $_SESSION['usuario']['nome'])[0]) ?>!</h3>
                <p class="text-secondary mb-0">Resumo da Isadora House. Tudo o que é cadastrado aqui aparece no site.</p>
            </div>
            <a href="/isadora-house/admin/shows/adicionar" class="btn btn-rosa btn-sm">+ Novo show</a>
        </div>

        <!-- Números do sistema -->
        <div class="painel-numeros">
            <a href="/isadora-house/admin/shows">
                <b><?= (int) $shows['total'] ?></b>
                <span>Shows</span>
                <small><?= (int) $shows['proximos'] ?> na agenda</small>
            </a>
            <a href="/isadora-house/admin/categorias">
                <b><?= $categorias ?></b>
                <span>Categorias</span>
                <small>usadas no filtro</small>
            </a>
            <a href="/isadora-house/djs">
                <b><?= $djs ?></b>
                <span>DJs</span>
                <small>cadastrados nos shows</small>
            </a>
            <a href="/isadora-house/admin/reservas">
                <b><?= count($reservas) ?></b>
                <span>Reservas</span>
                <small>R$ <?= number_format($faturamento, 0, ',', '.') ?> estimados</small>
            </a>
            <a href="/isadora-house/admin/usuarios">
                <b><?= (int) $usuarios['total'] ?></b>
                <span>Usuários</span>
                <small><?= (int) $usuarios['admins'] ?> da equipe</small>
            </a>
        </div>

        <!-- Últimas reservas -->
        <div class="header-action mt-5">
            <h3>Últimas reservas</h3>
            <a href="/isadora-house/admin/reservas" class="btn btn-contorno btn-sm">Ver todas</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Noite</th>
                        <th>Cliente</th>
                        <th>Pacote</th>
                        <th>Pessoas</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($ultimas)): ?>
                        <?php foreach ($ultimas as $reserva): ?>
                            <tr>
                                <td><?= htmlspecialchars($reserva['titulo']) ?> <small class="text-secondary">· <?= date('d/m', strtotime($reserva['data_show'])) ?></small></td>
                                <td><?= htmlspecialchars($reserva['nome']) ?></td>
                                <td><span class="badge text-bg-light"><?= htmlspecialchars($reserva['tipo']) ?></span></td>
                                <td><?= $reserva['pessoas'] ?></td>
                                <td>R$ <?= number_format($reserva['total'], 2, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Nenhuma reserva ainda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
