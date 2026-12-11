    </main>
    <footer class="main-footer">
        <div class="container">
            <div class="rodape-topo">
                <a href="<?= url('/') ?>">
                    <img src="<?= BASE_URL ?>/views/img/logo.png" alt="Isadora House" class="logo" width="130" height="80">
                </a>
                <p>Música que conecta. Presença que fica.</p>
                <nav aria-label="Menu do rodapé">
                    <a href="<?= url('/#essencia') ?>">Sobre</a>
                    <a href="<?= url('/agenda') ?>">Agenda</a>
                    <a href="<?= url('/djs') ?>">Line-up</a>
                    <a href="<?= url('/galeria') ?>">Galeria</a>
                    <a href="<?= url('/reserva') ?>">Área VIP</a>
                </nav>
            </div>
            <div class="rodape-base">
                <span>© <?= date('Y') ?> Isadora House Elite · Criadores: Grupo 6 · LP3 · Fotos dos DJs: Wikimedia Commons (licenças livres) · Músicas: players oficiais do YouTube</span>
                <span>
                    <a class="link-restrito" href="<?= url('/login') ?>">Área restrita</a>
                    <span class="rosa">Feito para sentir.</span>
                </span>
            </div>
        </div>
    </footer>

    <!-- Player de música (aparece quando alguém clica em "Ouvir agora") -->
    <div class="player" id="player" hidden>
        <div class="player-topo">
            <div>
                <small>Tocando agora</small>
                <b id="player-musica"></b>
                <span id="player-artista"></span>
            </div>
            <button type="button" class="player-fechar" aria-label="Fechar o player">×</button>
        </div>
        <div class="player-video" id="player-video"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="<?= BASE_URL ?>/views/js/site.js"></script>
</body>
</html>
