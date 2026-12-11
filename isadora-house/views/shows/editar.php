<?php $titulo = 'Editar show · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar show</h3>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form action="<?= url('/admin/shows/editar?id=') ?><?= $show['id'] ?>" method="POST" class="card-form" enctype="multipart/form-data">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="categoria_id" class="form-label">Categoria:</label>
                    <select id="categoria_id" name="categoria_id" required class="form-select">
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= $categoria['id'] ?>" <?= $show['categoria_id'] == $categoria['id'] ? 'selected' : '' ?>><?= htmlspecialchars($categoria['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="titulo" class="form-label">Título da noite:</label>
                    <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($show['titulo']) ?>" required class="form-control">
                </div>

                <div class="col-md-12">
                    <label for="dj" class="form-label">DJ:</label>
                    <input type="text" id="dj" name="dj" value="<?= htmlspecialchars($show['dj']) ?>" required class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="data_show" class="form-label">Data e hora:</label>
                    <input type="datetime-local" id="data_show" name="data_show" value="<?= date('Y-m-d\TH:i', strtotime($show['data_show'])) ?>" required class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="preco" class="form-label">Preço da entrada (R$):</label>
                    <input type="number" id="preco" name="preco" step="0.01" min="0" value="<?= htmlspecialchars($show['preco']) ?>" required class="form-control">
                </div>

                <div class="col-12">
                    <label for="descricao" class="form-label">Descrição:</label>
                    <textarea id="descricao" name="descricao" rows="3" class="form-control"><?= htmlspecialchars($show['descricao'] ?? '') ?></textarea>
                </div>

                <div class="col-12">
                    <label for="imagem" class="form-label">Imagem da noite:</label>
                    <?php if (!empty($show['imagem'])): ?>
                        <div class="mb-2">
                            <img src="<?= BASE_URL ?>/uploads/shows/<?= htmlspecialchars($show['imagem']) ?>" alt="Imagem atual" class="miniatura miniatura-grande">
                            <small class="text-secondary d-block mt-1">Imagem atual (envie uma nova apenas se quiser trocar)</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="imagem" name="imagem" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="col-12">
                    <h4 class="titulo-bloco">DJ da noite <small>(aparece no Line-up com foto e botão de ouvir)</small></h4>
                </div>

                <div class="col-12">
                    <label for="dj_bio" class="form-label">Sobre o DJ (uma frase):</label>
                    <input type="text" id="dj_bio" name="dj_bio" maxlength="255" value="<?= htmlspecialchars($show['dj_bio'] ?? '') ?>" class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="dj_musica" class="form-label">Música em destaque:</label>
                    <input type="text" id="dj_musica" name="dj_musica" value="<?= htmlspecialchars($show['dj_musica'] ?? '') ?>" class="form-control" placeholder="Ex: (It Goes Like) Nanana">
                </div>

                <div class="col-md-6">
                    <label for="dj_video" class="form-label">Link da música no YouTube:</label>
                    <input type="text" id="dj_video" name="dj_video" value="<?= $show['dj_video'] ? 'https://www.youtube.com/watch?v=' . htmlspecialchars($show['dj_video']) : '' ?>" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                </div>

                <div class="col-md-6">
                    <label for="dj_foto" class="form-label">Foto do DJ:</label>
                    <?php if (!empty($show['dj_foto'])): ?>
                        <div class="mb-2">
                            <img src="<?= BASE_URL ?>/uploads/djs/<?= htmlspecialchars($show['dj_foto']) ?>" alt="Foto atual do DJ" class="miniatura miniatura-grande">
                            <small class="text-secondary d-block mt-1">Foto atual (envie uma nova apenas se quiser trocar)</small>
                        </div>
                    <?php endif; ?>
                    <input type="file" id="dj_foto" name="dj_foto" class="form-control" accept="image/jpeg,image/png,image/webp">
                </div>

                <div class="col-md-6">
                    <label for="dj_credito" class="form-label">Crédito da foto:</label>
                    <input type="text" id="dj_credito" name="dj_credito" value="<?= htmlspecialchars($show['dj_credito'] ?? '') ?>" class="form-control">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="<?= url('/admin/shows') ?>" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
