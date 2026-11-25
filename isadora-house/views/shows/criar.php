<?php $titulo = 'Novo show · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar novo show</h3>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form action="/isadora-house/admin/shows/adicionar" method="POST" class="card-form" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="categoria_id" class="form-label">Categoria:</label>
                    <select id="categoria_id" name="categoria_id" required class="form-select">
                        <option value="">Escolha a categoria</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= $categoria['id'] ?>" <?= ($_POST['categoria_id'] ?? '') == $categoria['id'] ? 'selected' : '' ?>><?= htmlspecialchars($categoria['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="titulo" class="form-label">Título da noite:</label>
                    <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($_POST['titulo'] ?? '') ?>" required class="form-control" placeholder="Ex: Deep Sunset">
                </div>

                <div class="col-md-12">
                    <label for="dj" class="form-label">DJ:</label>
                    <input type="text" id="dj" name="dj" value="<?= htmlspecialchars($_POST['dj'] ?? '') ?>" required class="form-control" placeholder="Ex: Isadora">
                </div>

                <div class="col-md-6">
                    <label for="data_show" class="form-label">Data e hora:</label>
                    <input type="datetime-local" id="data_show" name="data_show" value="<?= htmlspecialchars($_POST['data_show'] ?? '') ?>" required class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="preco" class="form-label">Preço da entrada (R$):</label>
                    <input type="number" id="preco" name="preco" step="0.01" min="0" value="<?= htmlspecialchars($_POST['preco'] ?? '') ?>" required class="form-control" placeholder="Ex: 60">
                </div>

                <div class="col-12">
                    <label for="descricao" class="form-label">Descrição:</label>
                    <textarea id="descricao" name="descricao" rows="3" class="form-control" placeholder="Como vai ser a noite?"><?= htmlspecialchars($_POST['descricao'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label for="imagem" class="form-label">Imagem da noite:</label>
                    <input type="file" id="imagem" name="imagem" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="col-12">
                    <h4 class="titulo-bloco">DJ da noite <small>(aparece no Line-up com foto e botão de ouvir)</small></h4>
                </div>

                <div class="col-12">
                    <label for="dj_bio" class="form-label">Sobre o DJ (uma frase):</label>
                    <input type="text" id="dj_bio" name="dj_bio" maxlength="255" value="<?= htmlspecialchars($_POST['dj_bio'] ?? '') ?>" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="dj_musica" class="form-label">Música em destaque:</label>
                    <input type="text" id="dj_musica" name="dj_musica" value="<?= htmlspecialchars($_POST['dj_musica'] ?? '') ?>" class="form-control" placeholder="Ex: (It Goes Like) Nanana">
                </div>

                <div class="col-md-6">
                    <label for="dj_video" class="form-label">Link da música no YouTube:</label>
                    <input type="text" id="dj_video" name="dj_video" value="<?= htmlspecialchars($_POST['dj_video'] ?? '') ?>" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <div class="col-md-6">
                    <label for="dj_foto" class="form-label">Foto do DJ:</label>
                    <input type="file" id="dj_foto" name="dj_foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="col-md-6">
                    <label for="dj_credito" class="form-label">Crédito da foto:</label>
                    <input type="text" id="dj_credito" name="dj_credito" value="<?= htmlspecialchars($_POST['dj_credito'] ?? '') ?>" class="form-control" placeholder="Ex: Foto: autor, CC BY 4.0">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-rosa">Salvar</button>
                <a href="/isadora-house/admin/shows" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
