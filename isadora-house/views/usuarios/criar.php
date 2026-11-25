<?php $titulo = 'Novo usuário · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Cadastrar novo usuário</h3>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form action="/isadora-house/admin/usuarios/adicionar" method="POST" class="card-form">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome:</label>
                    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? '') ?>" required class="form-control" placeholder="Ex: Marina Lopes">
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required class="form-control" placeholder="Ex: marina@isadorahouse.com">
                </div>

                <div class="col-md-6">
                    <label for="senha" class="form-label">Senha:</label>
                    <input type="password" id="senha" name="senha" required minlength="6" class="form-control" placeholder="Mínimo 6 caracteres" autocomplete="new-password">
                    <small class="text-secondary">A senha é guardada criptografada com password_hash().</small>
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check mt-3">
                        <input class="form-check-input" type="checkbox" id="admin" name="admin" value="1" <?= isset($_POST['admin']) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="admin">Administrador (pode entrar no painel)</label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-rosa">Salvar</button>
                <a href="/isadora-house/admin/usuarios" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
