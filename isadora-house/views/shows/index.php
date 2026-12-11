<?php $titulo = 'Shows · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Shows cadastrados</h3>
            <a href="<?= url('/admin/shows/adicionar') ?>" class="btn btn-rosa btn-sm">+ Novo show</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>Imagem</th>
                        <th>Título</th>
                        <th>Categoria</th>
                        <th>DJ</th>
                        <th>Data</th>
                        <th>Preço</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($shows)): ?>
                        <?php foreach ($shows as $show): ?>
                            <tr>
                                <td>
                                    <?php if (!empty($show['imagem'])): ?>
                                        <img src="<?= BASE_URL ?>/uploads/shows/<?= htmlspecialchars($show['imagem']) ?>"
                                            alt="Arte de <?= htmlspecialchars($show['titulo']) ?>"
                                            class="miniatura">
                                    <?php else: ?>
                                        <span class="text-secondary">Sem imagem</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($show['titulo']) ?></td>
                                <td><span class="badge text-bg-light"><?= htmlspecialchars($show['categoria_nome']) ?></span></td>
                                <td><?= htmlspecialchars($show['dj']) ?></td>
                                <td>
                                    <?= date('d/m/Y H\h', strtotime($show['data_show'])) ?>
                                    <?php if (strtotime($show['data_show']) < time()): ?>
                                        <span class="badge text-bg-secondary">Galeria</span>
                                    <?php endif; ?>
                                </td>
                                <td>R$ <?= number_format($show['preco'], 2, ',', '.') ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= url('/admin/shows/editar?id=') ?><?= $show['id'] ?>" class="btn btn-warning btn-sm">Editar</a>

                                    <a href="<?= url('/admin/shows/excluir?id=') ?><?= $show['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir este show? As reservas dele também serão apagadas.');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">Nenhum show cadastrado.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
