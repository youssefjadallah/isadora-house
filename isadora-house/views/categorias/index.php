<?php $titulo = 'Categorias · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Categorias</h3>
            <a href="<?= url('/admin/categorias/adicionar') ?>" class="btn btn-rosa btn-sm">+ Nova categoria</a>
        </div>

        <p class="text-secondary">As categorias aparecem no filtro da agenda do site. Cada show pertence a uma categoria.</p>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Categoria</th>
                        <th>Descrição</th>
                        <th class="text-center">Shows</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($categorias)): ?>
                        <?php foreach ($categorias as $categoria): ?>
                            <tr>
                                <td><?= $categoria['id'] ?></td>
                                <td><?= htmlspecialchars($categoria['nome']) ?></td>
                                <td><?= htmlspecialchars($categoria['descricao'] ?? '') ?></td>
                                <td class="text-center"><span class="badge text-bg-secondary"><?= $categoria['total_shows'] ?></span></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= url('/admin/categorias/editar?id=') ?><?= $categoria['id'] ?>" class="btn btn-warning btn-sm">Editar</a>

                                    <a href="<?= url('/admin/categorias/excluir?id=') ?><?= $categoria['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir esta categoria?');">
                                        Excluir
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">Nenhuma categoria cadastrada.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
