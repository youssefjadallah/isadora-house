<?php

class ReservaController
{

    private $model;

    public function __construct()
    {
        $this->model = new Reserva();
    }

    // ---------- Site ----------

    // Área VIP: pacotes, extras e o pedido de reserva (o pedido só para quem está logado).
    public function reservar()
    {
        $shows = (new Show())->proximos();
        $pacotes = Reserva::PACOTES;
        $extras = Reserva::EXTRAS;
        $logado = !empty($_SESSION['usuario']);
        $erro = '';

        // Começa com a noite e o pacote escolhidos na agenda ou nos cards de pacote
        $pacoteEscolhido = $_GET['pacote'] ?? 'VIP';
        $dados = [
            'show_id' => filter_input(INPUT_GET, 'show', FILTER_VALIDATE_INT),
            'telefone' => '',
            'pessoas' => 2,
            'tipo' => isset($pacotes[$pacoteEscolhido]) ? $pacoteEscolhido : 'VIP',
            'extras' => []
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            // Só quem tem conta pode enviar o pedido
            if (!$logado) {
                header('Location: /isadora-house/login?para=reserva');
                exit;
            }

            $dados = [
                'show_id' => filter_input(INPUT_POST, 'show_id', FILTER_VALIDATE_INT),
                'telefone' => trim($_POST['telefone'] ?? ''),
                'pessoas' => filter_input(INPUT_POST, 'pessoas', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 10]]),
                'tipo' => $_POST['tipo'] ?? '',
                // Guarda só os extras que existem na lista
                'extras' => array_values(array_intersect(array_keys($extras), (array) ($_POST['extras'] ?? [])))
            ];

            // A noite precisa estar na lista das próximas
            $show = null;
            foreach ($shows as $s) {
                if ($s['id'] == $dados['show_id']) {
                    $show = $s;
                }
            }

            if ($show && $dados['telefone'] && $dados['pessoas'] && isset($pacotes[$dados['tipo']])) {

                $total = $this->model->calcularTotal($dados['tipo'], $show['preco'], $dados['pessoas'], $dados['extras']);
                $nomesExtras = implode(', ', array_map(fn($e) => $extras[$e]['nome'], $dados['extras']));

                // Nome e e-mail vêm da conta de quem está logado
                $this->model->salvar($show['id'], $_SESSION['usuario']['nome'], $_SESSION['usuario']['email'], $dados['telefone'], $dados['pessoas'], $dados['tipo'], $nomesExtras, $total);

                header('Location: /isadora-house/minha-conta?ok=reserva#reservas');
                exit;
            }

            $erro = 'Confira os campos: escolha a noite, o pacote, o telefone e o número de pessoas (1 a 10).';
        }

        require_once __DIR__ . '/../views/reservas/reservar.php';
    }

    // A pessoa cancela uma reserva dela pela página "Minha conta".
    public function cancelar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id && !empty($_SESSION['usuario'])) {
            $reserva = $this->model->buscarPorId($id);

            // Só cancela se a reserva for de quem está logado
            if ($reserva && $reserva['email'] === $_SESSION['usuario']['email']) {
                $this->model->excluir($id);
                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Reserva cancelada.'];
            }
        }

        header('Location: /isadora-house/minha-conta');
        exit;
    }

    // ---------- Painel ----------

    public function index()
    {
        $reservas = $this->model->listar();
        require_once __DIR__ . '/../views/reservas/index.php';
    }

    public function excluir()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $this->model->excluir($id);
            $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Reserva excluída com sucesso.'];
        }

        header('Location: /isadora-house/admin/reservas');
        exit;
    }
}
