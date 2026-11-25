<?php

class UsuarioController
{

    private $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    // ---------- Site ----------

    // Entrar: só e-mail e senha.
    public function login()
    {
        $this->lembrarDestino();
        $this->mandarQuemJaEntrou();

        $erro = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';

            $usuario = $this->model->buscarPorEmail($email);

            // CONFERIR A SENHA
            // password_verify() pega a senha digitada, faz o mesmo embaralhamento
            // e compara com o código (hash) guardado no banco. Se bater, a senha está certa.
            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $this->entrar($usuario);
            }

            $erro = 'E-mail ou senha incorretos.';
        }

        require_once __DIR__ . '/../views/usuarios/login.php';
    }

    // Criar conta: nome, e-mail, senha e confirmar senha. Depois já entra na conta.
    public function cadastrar()
    {
        $this->lembrarDestino();
        $this->mandarQuemJaEntrou();

        $erro = '';
        $nome = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';
            $confirmar = $_POST['confirmar'] ?? '';

            if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = 'Informe seu nome e um e-mail válido.';
            } elseif (strlen($senha) < 6) {
                $erro = 'A senha precisa ter pelo menos 6 caracteres.';
            } elseif ($senha !== $confirmar) {
                $erro = 'As senhas não são iguais.';
            } elseif ($this->model->buscarPorEmail($email)) {
                $erro = 'Já existe uma conta com esse e-mail. Use a tela de entrar.';
            } else {
                $id = $this->model->salvar($nome, $email, $senha);
                $this->entrar(['id' => $id, 'nome' => $nome, 'email' => $email, 'admin' => 0], true);
            }
        }

        require_once __DIR__ . '/../views/usuarios/cadastro.php';
    }

    // Página da pessoa: dados dela, as reservas dela e as próximas noites.
    public function conta()
    {
        if (empty($_SESSION['usuario'])) {
            header('Location: /isadora-house/login');
            exit;
        }

        $usuario = $this->model->buscarPorId($_SESSION['usuario']['id']);
        $reservas = (new Reserva())->listarPorEmail($usuario['email']);
        $proximos = (new Show())->proximos(3);

        // Separa as reservas em próximas e já aconteceram
        $futuras = array_values(array_filter($reservas, fn($r) => strtotime($r['data_show']) >= time()));
        $passadas = array_values(array_filter($reservas, fn($r) => strtotime($r['data_show']) < time()));

        // A próxima noite da pessoa e os DJs dela (para o botão de ouvir)
        $proxima = $futuras[0] ?? null;
        $showModel = new Show();
        $djsProxima = $proxima ? array_filter([$showModel->djDoShow($showModel->buscarPorId($proxima['show_id']))]) : [];

        // Nível de membro: Rosa (início), Neon (2 reservas) e Elite (5 reservas)
        $niveis = [
            'Rosa' => ['minimo' => 0, 'beneficio' => 'Acesso à agenda completa e reservas pelo site.'],
            'Neon' => ['minimo' => 2, 'beneficio' => 'Drink de boas-vindas em qualquer pacote.'],
            'Elite' => ['minimo' => 5, 'beneficio' => 'Entrada sem fila em todas as noites e convite para eventos fechados.']
        ];
        $nivel = 'Rosa';
        $proximoNivel = null;
        foreach ($niveis as $nome => $info) {
            if (count($reservas) >= $info['minimo']) {
                $nivel = $nome;
            } elseif (!$proximoNivel) {
                $proximoNivel = $nome;
            }
        }

        $mensagens = [
            'novo' => 'Conta criada! Agora é só escolher a sua noite.',
            'reserva' => 'Reserva enviada! Ela já aparece na sua lista.',
            'perfil' => 'Seus dados foram atualizados.',
            'senha' => 'Senha trocada com sucesso.'
        ];
        $aviso = $mensagens[$_GET['ok'] ?? ''] ?? '';
        $erro = $_GET['erro'] ?? '';

        require_once __DIR__ . '/../views/usuarios/conta.php';
    }

    // Trocar o nome (página Minha conta)
    public function perfil()
    {
        $this->exigirLogin();

        $nome = trim($_POST['nome'] ?? '');

        if ($nome) {
            $this->model->atualizarNome($_SESSION['usuario']['id'], $nome);
            $_SESSION['usuario']['nome'] = $nome;
            header('Location: /isadora-house/minha-conta?ok=perfil#dados');
        } else {
            header('Location: /isadora-house/minha-conta?erro=' . urlencode('Informe o seu nome.') . '#dados');
        }
        exit;
    }

    // Trocar a senha: confere a senha atual antes de aceitar a nova
    public function senha()
    {
        $this->exigirLogin();

        $usuario = $this->model->buscarPorId($_SESSION['usuario']['id']);
        $atual = $_POST['atual'] ?? '';
        $nova = $_POST['nova'] ?? '';
        $confirmar = $_POST['confirmar'] ?? '';

        if (!password_verify($atual, $usuario['senha'])) {
            $erro = 'A senha atual está incorreta.';
        } elseif (strlen($nova) < 6) {
            $erro = 'A senha nova precisa ter pelo menos 6 caracteres.';
        } elseif ($nova !== $confirmar) {
            $erro = 'As senhas novas não são iguais.';
        } else {
            $this->model->atualizarSenha($usuario['id'], $nova);
            header('Location: /isadora-house/minha-conta?ok=senha#dados');
            exit;
        }

        header('Location: /isadora-house/minha-conta?erro=' . urlencode($erro) . '#dados');
        exit;
    }

    private function exigirLogin()
    {
        if (empty($_SESSION['usuario']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /isadora-house/minha-conta');
            exit;
        }
    }

    // Logout: apaga os dados da sessão e destrói a sessão
    public function sair()
    {
        $_SESSION = [];
        session_destroy();

        // Começa uma sessão nova só para mostrar o aviso
        session_start();
        $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Você saiu da sua conta. Até a próxima noite!'];

        header('Location: /isadora-house/');
        exit;
    }

    // Guarda o usuário na sessão e manda para a página dele (ou para o painel, se for admin).
    private function entrar(array $usuario, bool $contaNova = false)
    {
        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id' => (int) $usuario['id'],
            'nome' => $usuario['nome'],
            'email' => $usuario['email'],
            'admin' => (int) $usuario['admin']
        ];

        // Veio do botão "Entrar para reservar": volta direto para a reserva
        if (!empty($_SESSION['voltar'])) {
            $destino = $_SESSION['voltar'];
            unset($_SESSION['voltar']);
            header('Location: ' . $destino);
        } elseif ($usuario['admin']) {
            header('Location: /isadora-house/admin');
        } else {
            header('Location: /isadora-house/minha-conta' . ($contaNova ? '?ok=novo' : ''));
        }
        exit;
    }

    // Se a pessoa chegou pelo botão "Entrar para reservar" (?para=reserva),
    // guarda para onde ela deve voltar depois de entrar ou criar a conta.
    private function lembrarDestino()
    {
        if (($_GET['para'] ?? '') === 'reserva') {
            $show = filter_input(INPUT_GET, 'show', FILTER_VALIDATE_INT);
            $_SESSION['voltar'] = '/isadora-house/reserva' . ($show ? '?show=' . $show : '') . '#reservar';
        }
    }

    // Quem já está logado não precisa ver as telas de entrar e criar conta.
    private function mandarQuemJaEntrou()
    {
        if (!empty($_SESSION['usuario'])) {
            // Se veio do botão "Entrar para reservar", já vai direto para a reserva
            if (!empty($_SESSION['voltar'])) {
                $destino = $_SESSION['voltar'];
                unset($_SESSION['voltar']);
                header('Location: ' . $destino);
            } else {
                header('Location: /isadora-house/' . ($_SESSION['usuario']['admin'] ? 'admin' : 'minha-conta'));
            }
            exit;
        }
    }

    // ---------- Painel ----------

    public function index()
    {
        $usuarios = $this->model->listar();
        require_once __DIR__ . '/../views/usuarios/index.php';
    }

    // O administrador cadastra um novo usuário (da equipe ou cliente)
    public function adicionar()
    {
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';
            $admin = isset($_POST['admin']) ? 1 : 0;

            if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = 'Informe o nome e um e-mail válido.';
            } elseif (strlen($senha) < 6) {
                $erro = 'A senha precisa ter pelo menos 6 caracteres.';
            } elseif ($this->model->buscarPorEmail($email)) {
                $erro = 'Já existe um usuário com esse e-mail.';
            } else {
                $id = $this->model->salvar($nome, $email, $senha);
                $this->model->atualizarDados($id, $nome, $email, $admin);

                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Usuário "' . $nome . '" cadastrado com sucesso.'];
                header('Location: /isadora-house/admin/usuarios');
                exit;
            }
        }

        require_once __DIR__ . '/../views/usuarios/criar.php';
    }

    // Editar nome, e-mail e perfil. A senha só muda se for preenchida.
    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $usuario = $id ? $this->model->buscarPorId($id) : false;

        if (!$usuario) {
            header('Location: /isadora-house/admin/usuarios');
            exit;
        }

        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';
            // O administrador não pode tirar o próprio acesso ao painel
            $admin = ($id === $_SESSION['usuario']['id'] || isset($_POST['admin'])) ? 1 : 0;
            $outro = $this->model->buscarPorEmail($email);

            if (!$nome || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erro = 'Informe o nome e um e-mail válido.';
            } elseif ($outro && $outro['id'] != $id) {
                $erro = 'Já existe outro usuário com esse e-mail.';
            } elseif ($senha !== '' && strlen($senha) < 6) {
                $erro = 'A senha nova precisa ter pelo menos 6 caracteres.';
            } else {
                $this->model->atualizarDados($id, $nome, $email, $admin);
                if ($senha !== '') {
                    $this->model->atualizarSenha($id, $senha);
                }

                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Usuário "' . $nome . '" atualizado com sucesso.'];
                header('Location: /isadora-house/admin/usuarios');
                exit;
            }
        }

        require_once __DIR__ . '/../views/usuarios/editar.php';
    }

    public function excluir()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        // Não deixa o administrador apagar a própria conta
        if ($id && $id !== $_SESSION['usuario']['id']) {
            $this->model->excluir($id);
            $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Usuário excluído com sucesso.'];
        } else {
            $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Você não pode excluir a sua própria conta.'];
        }

        header('Location: /isadora-house/admin/usuarios');
        exit;
    }
}
