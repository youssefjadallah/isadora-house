<?php $titulo = 'Nova categoria · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar nova categoria</h3>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form action="<?= url('/admin/categorias/adicionar') ?>" method="POST" class="card-form">
            <div class="mb-3">
                <label for="nome" class="form-label">Nome da categoria:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required class="form-control" placeholder="Ex: Deep House">
            </div>

            <div class="mb-3">
                <label for="descricao" class="form-label">Descrição:</label>
                <textarea id="descricao" name="descricao" rows="3" class="form-control" placeholder="Como são as noites dessa categoria?"><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-rosa">Salvar</button>
                <a href="<?= url('/admin/categorias') ?>" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
