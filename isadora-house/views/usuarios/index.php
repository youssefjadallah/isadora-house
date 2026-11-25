<?php $titulo = 'Usuários · Painel'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<div class="container page-layout">
    <?php include __DIR__ . '/../layout/nav.php'; ?>

    <div class="content-panel">
        <div class="header-action">
            <h3>Usuários cadastrados <small class="text-secondary fs-6">(<?= count($usuarios) ?>)</small></h3>
            <a href="/isadora-house/admin/usuarios/adicionar" class="btn btn-rosa btn-sm">+ Novo usuário</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Perfil</th>
                        <th>Criado em</th>
                        <th class="text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td><?= $usuario['id'] ?></td>
                            <td><?= htmlspecialchars($usuario['nome']) ?></td>
                            <td><?= htmlspecialchars($usuario['email']) ?></td>
                            <td>
                                <?php if ($usuario['admin']): ?>
                                    <span class="badge text-bg-danger">Admin</span>
                                <?php else: ?>
                                    <span class="badge text-bg-secondary">Cliente</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('d/m/Y', strtotime($usuario['criado_em'])) ?></td>
                            <td class="text-center text-nowrap">
                                <a href="/isadora-house/admin/usuarios/editar?id=<?= $usuario['id'] ?>" class="btn btn-warning btn-sm">Editar</a>
                                <?php if ($usuario['id'] != $_SESSION['usuario']['id']): ?>
                                    <a href="/isadora-house/admin/usuarios/excluir?id=<?= $usuario['id'] ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Tem certeza que deseja excluir este usuário?');">
                                        Excluir
                                    </a>
                                <?php else: ?>
                                    <span class="text-secondary">Você</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>
