// Isadora House: animações ao rolar, player de música e troca de página sem parar a música

// ---------- 1. Animações: elementos aparecem quando entram na tela ----------

var observador = new IntersectionObserver(function (itens) {
    itens.forEach(function (item) {
        if (item.isIntersecting) {
            item.target.classList.add('visivel');
            observador.unobserve(item.target);
        }
    });
}, { threshold: 0.15 });

// Prepara o conteúdo da página (chamado ao abrir o site e a cada troca de página)
function iniciarPagina() {
    document.querySelectorAll('main .revelar, main .revelar-img').forEach(function (elemento) {
        observador.observe(elemento);
    });

    // Vídeos de fundo (sem som) voltam a rodar depois da troca de página
    document.querySelectorAll('main video[autoplay]').forEach(function (video) {
        video.play().catch(function () {});
    });

    // Se uma música está tocando, marca o botão dela na página nova
    marcarBotoes();

    // Se a página tem o formulário de reserva, calcula o resumo
    atualizarResumo();
}

// ---------- Resumo da reserva (Área VIP) ----------
// Mesma conta do PHP (models/Reserva.php): pacote por pessoa ou por mesa, mais os extras.

function reais(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL', maximumFractionDigits: 0 });
}

function atualizarResumo() {
    var form = document.getElementById('form-reserva');
    if (!form) {
        return;
    }

    var noite = form.show_id.options[form.show_id.selectedIndex];
    var pacote = form.querySelector('input[name="tipo"]:checked');
    var pessoas = parseInt(form.pessoas.value, 10) || 0;
    var extras = form.querySelectorAll('input[name="extras[]"]:checked');

    var total = 0;
    if (noite.value && pacote) {
        if (pacote.dataset.modo === 'mesa') {
            total = Number(pacote.dataset.valor);
        } else {
            total = (Number(noite.dataset.preco) + Number(pacote.dataset.adicional)) * pessoas;
        }
    }

    var nomesExtras = [];
    extras.forEach(function (extra) {
        total += Number(extra.dataset.preco);
        nomesExtras.push(extra.dataset.nome);
    });

    document.getElementById('resumo-noite').textContent = noite.value ? noite.textContent.split(' · ').slice(0, 2).join(' · ') : 'Escolha a noite';
    document.getElementById('resumo-pacote').textContent = pacote ? pacote.value : '—';
    document.getElementById('resumo-pessoas').textContent = pessoas + (pessoas === 1 ? ' pessoa' : ' pessoas');
    document.getElementById('resumo-extras').textContent = nomesExtras.length ? nomesExtras.join(', ') : 'Nenhum';
    document.getElementById('resumo-total').textContent = noite.value ? reais(total) : '—';
}

document.addEventListener('input', function (evento) {
    if (evento.target.closest('#form-reserva')) {
        atualizarResumo();
    }
});

// ---------- 2. Cabeçalho e parallax ao rolar ----------

var cabecalho = document.querySelector('.main-header');

window.addEventListener('scroll', function () {
    cabecalho.classList.toggle('rolou', window.scrollY > 40);

    var hero = document.querySelector('.hero');
    if (hero && window.scrollY < window.innerHeight) {
        hero.style.setProperty('--rolagem', (window.scrollY * 0.3) + 'px');
    }
});

// ---------- 3. Player de música ----------

var player = document.getElementById('player');
var playerVideo = document.getElementById('player-video');
var tocandoAgora = null; // código do vídeo que está tocando

function marcarBotoes() {
    document.querySelectorAll('[data-video]').forEach(function (botao) {
        botao.classList.toggle('tocando', botao.dataset.video === tocandoAgora);
    });
}

function tocar(botao) {
    tocandoAgora = botao.dataset.video;

    document.getElementById('player-musica').textContent = botao.dataset.musica;
    document.getElementById('player-artista').textContent = botao.dataset.artista;

    var video = document.createElement('iframe');
    video.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(tocandoAgora) + '?autoplay=1';
    video.title = botao.dataset.musica + ' - ' + botao.dataset.artista;
    video.allow = 'autoplay; encrypted-media; picture-in-picture';
    video.allowFullscreen = true;

    playerVideo.replaceChildren(video);
    player.hidden = false;
    marcarBotoes();
}

function fecharPlayer() {
    tocandoAgora = null;
    player.hidden = true;
    playerVideo.replaceChildren();
    marcarBotoes();
}

// Um só "ouvinte" para todos os botões de música, até os das páginas carregadas depois
document.addEventListener('click', function (evento) {
    var botao = evento.target.closest('[data-video]');
    if (!botao) {
        return;
    }

    // Clicou na música que já está tocando: para. Clicou em outra: troca.
    if (botao.dataset.video === tocandoAgora) {
        fecharPlayer();
    } else {
        tocar(botao);
    }
});

document.querySelector('.player-fechar').addEventListener('click', fecharPlayer);

// ---------- 4. Trocar de página sem recarregar (a música continua tocando) ----------
// Em vez de abrir a página nova do zero, o site busca a página e troca só o <main>.
// O cabeçalho, o rodapé e o player ficam como estão.

function carregarPagina(endereco, guardarNoHistorico) {
    fetch(endereco)
        .then(function (resposta) {
            return resposta.text();
        })
        .then(function (html) {
            var pagina = new DOMParser().parseFromString(html, 'text/html');
            var novoConteudo = pagina.querySelector('main');

            // Se a resposta não for uma página do site, abre do jeito normal
            if (!novoConteudo) {
                window.location.href = endereco;
                return;
            }

            document.querySelector('main').replaceWith(novoConteudo);
            document.title = pagina.title;

            if (guardarNoHistorico) {
                history.pushState(null, '', endereco);
            }

            // Vai para a seção do link (ex.: #essencia) ou para o topo
            var url = new URL(endereco);
            var alvo = url.hash ? document.querySelector(url.hash) : null;
            if (alvo) {
                alvo.scrollIntoView();
            } else {
                window.scrollTo(0, 0);
            }

            // Fecha o menu do celular, se estiver aberto
            var menu = document.getElementById('menu');
            if (menu.classList.contains('show')) {
                bootstrap.Collapse.getOrCreateInstance(menu).hide();
            }

            iniciarPagina();
        })
        .catch(function () {
            window.location.href = endereco;
        });
}

document.addEventListener('click', function (evento) {
    var link = evento.target.closest('a');

    // Deixa o navegador cuidar de: Ctrl+clique, nova aba e links de fora do site
    if (!link || link.target === '_blank' || evento.ctrlKey || evento.metaKey || evento.shiftKey) {
        return;
    }

    var url = new URL(link.href, window.location.href);
    var caminho = url.pathname;

    // Endereço base do site (vem do PHP, no <body data-base="...">)
    var base = document.body.dataset.base || '';

    if (url.origin !== window.location.origin || caminho.indexOf(base) !== 0) {
        return;
    }

    // Painel, sair e arquivos (imagens, vídeos) continuam abrindo do jeito normal
    if (caminho.indexOf(base + '/admin') === 0 || caminho === base + '/sair' || /\.\w+$/.test(caminho)) {
        return;
    }

    // Link para uma seção da mesma página: só rola até ela
    if (caminho === window.location.pathname && url.search === window.location.search && url.hash) {
        return;
    }

    evento.preventDefault();
    carregarPagina(url.href, true);
});

// Botões Voltar e Avançar do navegador
window.addEventListener('popstate', function () {
    carregarPagina(window.location.href, false);
});

iniciarPagina();
