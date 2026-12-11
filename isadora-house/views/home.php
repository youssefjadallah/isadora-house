<?php include __DIR__ . '/layout/header.php'; ?>

<!-- Destaque -->
<section class="hero">
    <div class="hero-midia">
        <img class="hero-foto" src="<?= BASE_URL ?>/views/img/hero.jpg" alt="Isadora com cocar de penas tocando na cabine">
    </div>
    <span class="hero-brilho" aria-hidden="true"></span>
    <div class="container hero-texto">
        <p class="eyebrow">Música. Presença. Conexão.</p>
        <h1>A noite tem uma nova <span class="it">frequência.</span></h1>
        <p class="hero-sub">House music, energia e personalidade.<br>Uma experiência para sentir, viver e lembrar.</p>
        <div class="d-flex flex-wrap gap-3">
            <a class="btn btn-rosa btn-lg" href="<?= url('/reserva') ?>">Leve essa energia ao seu evento</a>
            <a class="btn btn-contorno btn-lg" href="<?= url('/agenda') ?>">Ver a agenda</a>
        </div>
    </div>
    <div class="container hero-rodape">
        <span>Isadora House Elite</span>
        <a href="#essencia">Sinta o som. Viva o momento. ↓</a>
    </div>
</section>

<!-- Faixa rosa -->
<div class="faixa" aria-hidden="true">
    <div class="faixa-trilho">
        <?php for ($i = 0; $i < 2; $i++): ?>
            <span>House music</span><span>✦</span>
            <span>Energia que conecta</span><span>✦</span>
            <span>Experiências únicas</span><span>✦</span>
            <span>Bem-vindos à elite da noite</span><span>✦</span>
        <?php endfor; ?>
    </div>
</div>

<!-- Essência -->
<section class="secao" id="essencia">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="moldura revelar revelar-img">
                    <!-- Vídeo curto em loop, sem som (muted), como uma foto que se mexe -->
                    <video class="foto-essencia" src="<?= BASE_URL ?>/views/video/isadora-palco.mp4" poster="<?= BASE_URL ?>/views/video/isadora-palco.jpg" autoplay muted loop playsinline aria-label="Isadora cantando no palco com um coração de neon ao fundo"></video>
                </div>
            </div>
            <div class="col-lg-7 ps-lg-5">
                <p class="eyebrow revelar">01 / Essência</p>
                <h2 class="titulo revelar">Mais que música.<br>Uma presença.</h2>
                <p class="it frase revelar">Uma energia que se sente.</p>
                <p class="texto revelar">Isadora House Elite nasce do encontro entre o ritmo da house music e a liberdade de viver o agora. Uma proposta que une som, expressão e conexão em cada momento.</p>
                <div class="fatos revelar">
                    <div>
                        <span>Sonoridade</span>
                        <b>House &amp; electronic music</b>
                    </div>
                    <div>
                        <span>Essência</span>
                        <b>Autêntica. Intensa. Livre.</b>
                    </div>
                </div>
            </div>
        </div>

        <!-- Números da casa -->
        <div class="numeros">
            <div class="revelar"><b>40+</b><span>noites por temporada</span></div>
            <div class="revelar" style="--atraso: .1s"><b><?= count($djs) ?></b><span>DJs no line-up</span></div>
            <div class="revelar" style="--atraso: .2s"><b>1.200</b><span>pessoas por noite</span></div>
            <div class="revelar" style="--atraso: .3s"><b>6h</b><span>de pista sem parar</span></div>
        </div>
    </div>
</section>

<!-- Próximos shows -->
<section class="secao secao-escura" id="shows">
    <div class="container">
        <div class="cabeca-secao">
            <div>
                <p class="eyebrow revelar">02 / Shows</p>
                <h2 class="titulo revelar">Cada encontro, <span class="it">uma nova vibe.</span></h2>
                <p class="texto revelar">Da pista ao seu evento, o som encontra o clima certo.</p>
            </div>
            <a class="btn btn-contorno revelar" href="<?= url('/agenda') ?>">Agenda completa →</a>
        </div>

        <?php if (!empty($shows)): ?>
            <div class="row g-4">
                <?php foreach ($shows as $i => $s): ?>
                    <div class="col-sm-6 col-lg-3 revelar" style="--atraso: <?= $i * 0.1 ?>s">
                        <?php include __DIR__ . '/layout/card_show.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="vazio">A agenda das próximas noites sai em breve.</p>
        <?php endif; ?>
    </div>
</section>

<!-- Line-up -->
<?php if (!empty($djs)): ?>
<section class="secao" id="lineup">
    <div class="container">
        <div class="cabeca-secao">
            <div>
                <p class="eyebrow revelar">03 / Line-up</p>
                <h2 class="titulo revelar">Quem faz a pista <span class="it">acontecer.</span></h2>
                <p class="texto revelar">A anfitriã da casa e os convidados da temporada. Aperte o play e sinta a noite antes de chegar.</p>
            </div>
            <a class="btn btn-contorno revelar" href="<?= url('/djs') ?>">Ver todos →</a>
        </div>
        <div class="row g-4">
            <?php foreach ($lineup as $i => $dj): ?>
                <div class="col-md-6 col-lg-4 revelar" style="--atraso: <?= $i * 0.1 ?>s">
                    <?php include __DIR__ . '/layout/card_dj.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Faça o seu -->
<section class="secao secao-escura" id="faca-o-seu">
    <div class="container">
        <p class="eyebrow revelar">04 / Faça o seu</p>
        <h2 class="titulo revelar">Faça da sua festa uma <span class="it">experiência única.</span></h2>

        <div class="atmosfera revelar-img">
            <img src="<?= BASE_URL ?>/views/img/festa.jpg" alt="Pista cheia sob luz roxa com coração de neon" loading="lazy">
            <div class="atmosfera-texto">
                <p class="it">Menos pressa.<br>Mais presença.</p>
                <span>A música é o ponto de encontro.</span>
                <a class="btn btn-rosa" href="<?= url('/reserva') ?>">Reservar na área VIP</a>
            </div>
        </div>
    </div>
</section>

<!-- Informações da casa -->
<section class="secao">
    <div class="container">
        <p class="eyebrow revelar">05 / Antes de vir</p>
        <h2 class="titulo revelar">Tudo pronto para <span class="it">a sua noite.</span></h2>

        <div class="infos">
            <div class="revelar">
                <span class="info-numero">01</span>
                <h3>Endereço</h3>
                <p>Rua Augusta, 1200<br>Consolação · São Paulo</p>
            </div>
            <div class="revelar" style="--atraso: .1s">
                <span class="info-numero">02</span>
                <h3>Horário</h3>
                <p>Quinta a sábado<br>Das 23h às 6h</p>
            </div>
            <div class="revelar" style="--atraso: .2s">
                <span class="info-numero">03</span>
                <h3>Dress code</h3>
                <p>Elegante e com brilho.<br>Preto e rosa sempre combinam.</p>
            </div>
            <div class="revelar" style="--atraso: .3s">
                <span class="info-numero">04</span>
                <h3>Entrada</h3>
                <p>Proibido para menores de 18.<br>Leve um documento com foto.</p>
            </div>
        </div>
    </div>
</section>

<!-- Chamada final -->
<section class="chamada">
    <div class="container text-center">
        <p class="eyebrow revelar">A próxima noite já tem data</p>
        <h2 class="revelar">A próxima festa da Isadora vai ser <span class="it">inesquecível.</span></h2>
        <div class="d-flex flex-wrap justify-content-center gap-3 revelar">
            <a class="btn btn-rosa btn-lg" href="<?= url('/reserva') ?>">Reservar agora</a>
            <a class="btn btn-contorno btn-lg" href="<?= url('/login') ?>">Criar minha conta</a>
        </div>
    </div>
</section>

<?php include __DIR__ . '/layout/footer.php'; ?>
