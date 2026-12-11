<?php
$titulo = 'Área VIP · Isadora House Elite';

// Menor entrada entre as próximas noites, para mostrar os preços "a partir de"
$precos = array_filter(array_column($shows, 'preco'), fn($p) => $p > 0);
$menorEntrada = $precos ? min($precos) : 0;

function reais($valor)
{
    return 'R$ ' . number_format($valor, 0, ',', '.');
}

// Tabela que compara os benefícios de cada pacote (Pista, VIP, Camarote)
$comparativo = [
    'Entrada na pista principal' => [true, true, true],
    'Entrada sem fila' => [false, true, true],
    'Área VIP elevada com vista para o DJ' => [false, true, true],
    'Bar exclusivo e banheiros VIP' => [false, true, true],
    'Drink de boas-vindas' => [false, true, true],
    'Água e energético liberados' => [false, true, true],
    'Mesa reservada no mezanino' => [false, false, true],
    'Garrafas inclusas' => [false, false, true],
    'Garçom exclusivo' => [false, false, true],
    'Foto com o DJ no backstage' => [false, false, true],
];
?>
<?php include __DIR__ . '/../layout/header.php'; ?>

<!-- Topo -->
<section class="topo-pagina" style="--foto: url('<?= BASE_URL ?>/views/img/festa.jpg')">
    <div class="container">
        <p class="eyebrow">Área VIP</p>
        <h1>Seu lugar na pista. <span class="it">Garantido.</span></h1>
        <p class="texto">Escolha o pacote, some os extras e envie o pedido. A equipe confirma por e-mail e o pagamento é feito na entrada.</p>
        <ul class="selos">
            <li>✦ Entrada sem fila no VIP e no Camarote</li>
            <li>✦ Confirmação em até 24 horas</li>
            <li>✦ Pagamento só na entrada</li>
        </ul>
        <div class="d-flex flex-wrap gap-3 mt-4">
            <a class="btn btn-rosa btn-lg" href="#reservar">Reservar agora</a>
            <a class="btn btn-contorno btn-lg" href="#pacotes">Ver pacotes</a>
        </div>
    </div>
</section>

<!-- Pacotes -->
<section class="secao" id="pacotes">
    <div class="container">
        <p class="eyebrow revelar">01 / Pacotes</p>
        <h2 class="titulo revelar">Escolha a sua <span class="it">experiência.</span></h2>
        <p class="texto revelar mb-5">Três formas de viver a noite. Todas com o mesmo som, cada uma com o seu nível de conforto.</p>

        <div class="row g-4">
            <?php $i = 0; ?>
            <?php foreach ($pacotes as $nome => $pacote): ?>
                <div class="col-lg-4 revelar" style="--atraso: <?= $i++ * 0.1 ?>s">
                    <article class="pacote <?= $nome === 'VIP' ? 'pacote-destaque' : '' ?>">
                        <?php if ($nome === 'VIP'): ?>
                            <span class="pacote-selo">Mais escolhido</span>
                        <?php endif; ?>

                        <h3><?= $nome ?></h3>
                        <p class="pacote-resumo"><?= $pacote['resumo'] ?></p>

                        <div class="pacote-preco">
                            <?php if ($pacote['modo'] === 'mesa'): ?>
                                <b><?= reais($pacote['valor']) ?></b>
                                <span>por mesa · até 10 pessoas</span>
                            <?php else: ?>
                                <small>a partir de</small>
                                <b><?= reais($menorEntrada + $pacote['adicional']) ?></b>
                                <span>por pessoa<?= $pacote['adicional'] ? ' · entrada + ' . reais($pacote['adicional']) : ' · valor da entrada da noite' ?></span>
                            <?php endif; ?>
                        </div>

                        <ul class="pacote-lista">
                            <?php foreach ($pacote['inclui'] as $item): ?>
                                <li class="sim"><?= $item ?></li>
                            <?php endforeach; ?>
                            <?php foreach ($pacote['nao_inclui'] as $item): ?>
                                <li class="nao"><?= $item ?></li>
                            <?php endforeach; ?>
                        </ul>

                        <a class="btn <?= $nome === 'VIP' ? 'btn-rosa' : 'btn-contorno' ?> w-100" href="<?= url('/reserva?pacote=') ?><?= $nome ?><?= $dados['show_id'] ? '&show=' . $dados['show_id'] : '' ?>#reservar">Escolher <?= $nome ?></a>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Comparativo -->
<section class="secao secao-escura">
    <div class="container">
        <p class="eyebrow revelar">02 / Comparativo</p>
        <h2 class="titulo revelar">Tudo o que está <span class="it">incluído.</span></h2>

        <div class="table-responsive revelar mt-4">
            <table class="tabela-comparativo">
                <thead>
                    <tr>
                        <th>Benefício</th>
                        <?php foreach (array_keys($pacotes) as $nome): ?>
                            <th class="<?= $nome === 'VIP' ? 'coluna-destaque' : '' ?>"><?= $nome ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($comparativo as $beneficio => $tem): ?>
                        <tr>
                            <td><?= $beneficio ?></td>
                            <?php foreach ($tem as $coluna => $sim): ?>
                                <td class="<?= $coluna === 1 ? 'coluna-destaque' : '' ?>">
                                    <?php if ($sim): ?>
                                        <span class="check" aria-label="Incluído">✓</span>
                                    <?php else: ?>
                                        <span class="traco" aria-label="Não incluído">—</span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Extras -->
<section class="secao">
    <div class="container">
        <p class="eyebrow revelar">03 / Extras</p>
        <h2 class="titulo revelar">Deixe a noite ainda mais <span class="it">sua.</span></h2>
        <p class="texto revelar mb-5">Adicione na hora de reservar, em qualquer pacote.</p>

        <div class="row g-4">
            <?php $i = 0; ?>
            <?php foreach ($extras as $extra): ?>
                <div class="col-md-4 revelar" style="--atraso: <?= $i++ * 0.1 ?>s">
                    <div class="extra">
                        <span class="extra-preco">+ <?= reais($extra['preco']) ?></span>
                        <h3><?= $extra['nome'] ?></h3>
                        <p><?= $extra['descricao'] ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Como funciona -->
<section class="secao secao-escura">
    <div class="container">
        <p class="eyebrow revelar">04 / Como funciona</p>
        <h2 class="titulo revelar">Do pedido até a <span class="it">pista.</span></h2>

        <div class="infos">
            <div class="revelar">
                <span class="info-numero">01</span>
                <h3>Entre na sua conta</h3>
                <p>Crie a sua conta ou entre com e-mail e senha.</p>
            </div>
            <div class="revelar" style="--atraso: .1s">
                <span class="info-numero">02</span>
                <h3>Monte a reserva</h3>
                <p>Escolha a noite, o pacote, quantas pessoas e os extras.</p>
            </div>
            <div class="revelar" style="--atraso: .2s">
                <span class="info-numero">03</span>
                <h3>Receba a confirmação</h3>
                <p>A equipe confirma por e-mail em até 24 horas.</p>
            </div>
            <div class="revelar" style="--atraso: .3s">
                <span class="info-numero">04</span>
                <h3>Chegue e aproveite</h3>
                <p>Diga seu nome na entrada VIP e pague lá mesmo.</p>
            </div>
        </div>
    </div>
</section>

<!-- Formulário de reserva -->
<section class="secao" id="reservar">
    <div class="container">
        <p class="eyebrow revelar">05 / Reservar</p>
        <h2 class="titulo revelar">Monte a sua <span class="it">noite.</span></h2>

        <?php if (!$logado): ?>

            <!-- Quem não está logado vê o convite para entrar -->
            <div class="convite-login revelar">
                <div>
                    <h3>Entre na sua conta para reservar</h3>
                    <p>Com a conta, seu nome e e-mail já vão preenchidos e você acompanha todas as reservas na página Minha conta.</p>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-rosa btn-lg" href="<?= url('/login?para=reserva') ?><?= $dados['show_id'] ? '&show=' . $dados['show_id'] : '' ?>">Entrar para reservar</a>
                    <a class="btn btn-contorno btn-lg" href="<?= url('/cadastro?para=reserva') ?><?= $dados['show_id'] ? '&show=' . $dados['show_id'] : '' ?>">Criar conta</a>
                </div>
            </div>

        <?php elseif (empty($shows)): ?>
            <p class="vazio">Não há noites abertas para reserva agora. Volte em breve.</p>
        <?php else: ?>

            <form action="<?= url('/reserva') ?>" method="POST" id="form-reserva" class="form-isadora revelar">
                <div class="row g-5">
                    <div class="col-lg-7">
                        <p class="reservando">Reservando como <b><?= htmlspecialchars($_SESSION['usuario']['nome']) ?></b> · <?= htmlspecialchars($_SESSION['usuario']['email']) ?></p>

                        <?php if ($erro): ?>
                            <div class="alert alert-danger"><?= $erro ?></div>
                        <?php endif; ?>

                        <label for="show_id">Noite</label>
                        <select id="show_id" name="show_id" class="form-select" required>
                            <option value="" data-preco="0">Escolha a noite</option>
                            <?php foreach ($shows as $s): ?>
                                <option value="<?= $s['id'] ?>" data-preco="<?= $s['preco'] ?>" <?= $dados['show_id'] == $s['id'] ? 'selected' : '' ?>>
                                    <?= date('d/m', strtotime($s['data_show'])) ?> · <?= htmlspecialchars($s['titulo']) ?> · <?= htmlspecialchars($s['dj']) ?> · entrada <?= reais($s['preco']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <span class="rotulo">Pacote</span>
                        <div class="opcoes-pacote">
                            <?php foreach ($pacotes as $nome => $pacote): ?>
                                <input type="radio" class="btn-check" name="tipo" id="pacote-<?= $nome ?>" value="<?= $nome ?>"
                                    data-modo="<?= $pacote['modo'] ?>" data-adicional="<?= $pacote['adicional'] ?? 0 ?>" data-valor="<?= $pacote['valor'] ?? 0 ?>"
                                    <?= $dados['tipo'] === $nome ? 'checked' : '' ?>>
                                <label class="opcao-pacote" for="pacote-<?= $nome ?>">
                                    <b><?= $nome ?></b>
                                    <small><?= $pacote['modo'] === 'mesa' ? reais($pacote['valor']) . ' a mesa' : ($pacote['adicional'] ? 'entrada + ' . reais($pacote['adicional']) : 'só a entrada') ?></small>
                                </label>
                            <?php endforeach; ?>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="pessoas">Pessoas</label>
                                <input type="number" id="pessoas" name="pessoas" min="1" max="10" value="<?= htmlspecialchars($dados['pessoas'] ?: 2) ?>" required class="form-control">
                            </div>
                            <div class="col-md-8">
                                <label for="telefone">Telefone (WhatsApp)</label>
                                <input type="tel" id="telefone" name="telefone" value="<?= htmlspecialchars($dados['telefone']) ?>" required class="form-control" placeholder="(11) 99999-0000" autocomplete="tel">
                            </div>
                        </div>

                        <span class="rotulo">Extras (opcional)</span>
                        <div class="opcoes-extras">
                            <?php foreach ($extras as $chave => $extra): ?>
                                <label class="opcao-extra">
                                    <input type="checkbox" name="extras[]" value="<?= $chave ?>" data-preco="<?= $extra['preco'] ?>" data-nome="<?= $extra['nome'] ?>"
                                        <?= in_array($chave, $dados['extras']) ? 'checked' : '' ?>>
                                    <span><b><?= $extra['nome'] ?></b> <?= $extra['descricao'] ?></span>
                                    <em>+ <?= reais($extra['preco']) ?></em>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Resumo que se atualiza sozinho (views/js/site.js) -->
                    <div class="col-lg-5">
                        <aside class="resumo">
                            <p class="eyebrow">Resumo da reserva</p>
                            <dl>
                                <div><dt>Noite</dt><dd id="resumo-noite">—</dd></div>
                                <div><dt>Pacote</dt><dd id="resumo-pacote">—</dd></div>
                                <div><dt>Pessoas</dt><dd id="resumo-pessoas">—</dd></div>
                                <div><dt>Extras</dt><dd id="resumo-extras">Nenhum</dd></div>
                            </dl>
                            <div class="resumo-total">
                                <span>Total estimado</span>
                                <b id="resumo-total">—</b>
                            </div>
                            <p class="dica">O pagamento é feito na entrada. Você pode cancelar pela página Minha conta.</p>
                            <button type="submit" class="btn btn-rosa btn-lg w-100">Enviar pedido de reserva</button>
                        </aside>
                    </div>
                </div>
            </form>

        <?php endif; ?>
    </div>
</section>

<!-- Perguntas frequentes (acordeão do Bootstrap, sem JavaScript próprio) -->
<section class="secao secao-escura">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <p class="eyebrow revelar">06 / Dúvidas</p>
                <h2 class="titulo revelar">Perguntas <span class="it">frequentes.</span></h2>
            </div>
            <div class="col-lg-8 revelar">
                <div class="accordion perguntas" id="perguntas">
                    <?php
                    $faq = [
                        'Como e quando eu pago?' => 'O pagamento é feito na entrada, no dia da festa, com Pix, cartão de crédito ou débito. O valor do resumo é uma estimativa com os preços atuais.',
                        'Posso cancelar a reserva?' => 'Pode. Entre na página Minha conta e clique em Cancelar na reserva. Como o pagamento é só na entrada, não há cobrança.',
                        'Até que horas preciso chegar?' => 'A reserva fica garantida até 1h da manhã. Depois disso, a mesa ou o espaço VIP pode ser liberado para a lista de espera.',
                        'Qual é o dress code?' => 'Elegante e com brilho. Em noites temáticas, como a Black & Pink, o dress code aparece na descrição da noite.',
                        'Menores de idade podem entrar?' => 'Não. A entrada é só para maiores de 18 anos, com documento oficial com foto.',
                        'Quero comemorar meu aniversário. Como faço?' => 'Escolha o extra Kit aniversário na hora de reservar: tem bolo, vela faísca e o seu nome no telão à meia-noite.',
                    ];
                    $n = 0;
                    ?>
                    <?php foreach ($faq as $pergunta => $resposta): ?>
                        <?php $n++; ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#pergunta-<?= $n ?>" aria-expanded="false" aria-controls="pergunta-<?= $n ?>">
                                    <?= $pergunta ?>
                                </button>
                            </h3>
                            <div id="pergunta-<?= $n ?>" class="accordion-collapse collapse" data-bs-parent="#perguntas">
                                <div class="accordion-body"><?= $resposta ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layout/footer.php'; ?>
