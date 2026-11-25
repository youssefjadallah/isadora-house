<?php $titulo = 'Editar usuário · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Editar usuário</h3>
        </div>

        <?php if ($erro): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form action="/isadora-house/admin/usuarios/editar?id=<?= $usuario['id'] ?>" method="POST" class="card-form">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="nome" class="form-label">Nome:</label>
                    <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($_POST['nome'] ?? $usuario['nome']) ?>" required class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">E-mail:</label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? $usuario['email']) ?>" required class="form-control">
                </div>

                <div class="col-md-6">
                    <label for="senha" class="form-label">Nova senha:</label>
                    <input type="password" id="senha" name="senha" minlength="6" class="form-control" placeholder="Deixe em branco para manter a atual" autocomplete="new-password">
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check mt-3">
                        <?php $proprio = $usuario['id'] == $_SESSION['usuario']['id']; ?>
                        <input class="form-check-input" type="checkbox" id="admin" name="admin" value="1" <?= $usuario['admin'] ? 'checked' : '' ?> <?= $proprio ? 'disabled' : '' ?>>
                        <label class="form-check-label" for="admin">
                            Administrador (pode entrar no painel)
                            <?php if ($proprio): ?><small class="text-secondary d-block">Você não pode tirar o seu próprio acesso.</small><?php endif; ?>
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-warning">Atualizar</button>
                <a href="/isadora-house/admin/usuarios" class="btn btn-secondary">Voltar</a>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
