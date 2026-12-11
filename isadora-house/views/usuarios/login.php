<?php $titulo = 'Entrar · Isadora House Elite'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- Tela cheia com foto de fundo e o formulário numa caixa de vidro -->
<section class="auth" style="--foto: url('<?= BASE_URL ?>/views/img/balada.jpg')">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 revelar">
                <p class="eyebrow">Faça seu login</p>
                <h1 class="titulo">Porque todos sabem que a próxima festa é sempre mais <span class="it">inesquecível</span> que a anterior.</h1>
                <p class="texto">Entre para reservar, acompanhar suas noites e subir de nível.</p>
                <ul class="auth-lista">
                    <li>✦ Reserve a Área VIP em poucos cliques</li>
                    <li>✦ Veja seu ingresso e a contagem para a noite</li>
                    <li>✦ Suba de nível e ganhe benefícios na casa</li>
                </ul>
            </div>

            <div class="col-lg-5 offset-lg-1 revelar" style="--atraso: .15s">
                <div class="painel-form">
                    <h2 class="subtitulo">Entrar</h2>
                    <p class="dica mt-0">Use o e-mail e a senha da sua conta.</p>

                    <?php if ($erro): ?>
                        <div class="alert alert-danger mt-3"><?= $erro ?></div>
                    <?php endif; ?>

                    <form action="<?= url('/login') ?>" method="POST" class="form-isadora">
                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required class="form-control" placeholder="Seu e-mail" autocomplete="email">

                        <label for="senha">Senha</label>
                        <input type="password" id="senha" name="senha" required class="form-control" placeholder="Sua senha" autocomplete="current-password">

                        <button type="submit" class="btn btn-rosa btn-lg w-100 mt-4">Entrar</button>
                    </form>

                    <p class="troca-form">Ainda não tem conta? <a href="<?= url('/cadastro') ?>">Criar conta</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
