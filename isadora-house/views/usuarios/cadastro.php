<?php $titulo = 'Criar conta · Isadora House Elite'; ?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- Tela cheia com foto de fundo e o formulário numa caixa de vidro -->
<section class="auth" style="--foto: url('<?= BASE_URL ?>/views/img/pessoas.jpg')">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 revelar">
                <p class="eyebrow">Vem participar de mais uma de nossas festas</p>
                <h1 class="titulo">A próxima festa da Isadora vai ser <span class="it">inesquecível.</span></h1>
                <p class="texto">Com a sua conta você reserva mais rápido e acompanha todas as suas noites em um só lugar.</p>
                <ul class="auth-lista">
                    <li>✦ Reserve a Área VIP em poucos cliques</li>
                    <li>✦ Veja seu ingresso e a contagem para a noite</li>
                    <li>✦ Suba de nível e ganhe benefícios na casa</li>
                </ul>
            </div>

            <div class="col-lg-5 offset-lg-1 revelar" style="--atraso: .15s">
                <div class="painel-form">
                    <h2 class="subtitulo">Criar conta</h2>
                    <p class="dica mt-0">Leva menos de um minuto.</p>

                    <?php if ($erro): ?>
                        <div class="alert alert-danger mt-3"><?= $erro ?></div>
                    <?php endif; ?>

                    <form action="<?= url('/cadastro') ?>" method="POST" class="form-isadora">
                        <label for="nome">Nome</label>
                        <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" required class="form-control" placeholder="Como você se chama?" autocomplete="name">

                        <label for="email">E-mail</label>
                        <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required class="form-control" placeholder="Seu e-mail de contato" autocomplete="email">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="senha">Senha</label>
                                <input type="password" id="senha" name="senha" required minlength="6" class="form-control" placeholder="Mínimo 6 caracteres" autocomplete="new-password">
                            </div>
                            <div class="col-md-6">
                                <label for="confirmar">Confirmar senha</label>
                                <input type="password" id="confirmar" name="confirmar" required minlength="6" class="form-control" placeholder="Repita a senha" autocomplete="new-password">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-rosa btn-lg w-100 mt-4">Criar minha conta</button>
                    </form>

                    <p class="troca-form">Já tem conta? <a href="<?= url('/login') ?>">Entrar</a></p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
