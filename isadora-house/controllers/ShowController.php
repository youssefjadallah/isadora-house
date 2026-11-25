<?php

class ShowController
{

    private $model;

    public function __construct()
    {
        $this->model = new Show();
    }

    // ---------- Site ----------

    public function agenda()
    {
        // Filtro por categoria: /agenda?categoria=2
        $categoriaId = filter_input(INPUT_GET, 'categoria', FILTER_VALIDATE_INT) ?: 0;
        $categorias = (new Categoria())->listarComTotais();
        $categoriaAtual = null;
        foreach ($categorias as $c) {
            if ($c['id'] == $categoriaId) {
                $categoriaAtual = $c;
            }
        }

        $shows = $this->model->proximos(0, $categoriaAtual ? $categoriaId : 0);

        // Junta em cada noite o DJ dela (para mostrar o botão de ouvir)
        foreach ($shows as $i => $show) {
            $shows[$i]['djs'] = array_filter([$this->model->djDoShow($show)]);
        }

        require_once __DIR__ . '/../views/shows/agenda.php';
    }

    public function detalhe()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $show = $id ? $this->model->buscarPorId($id) : false;

        if (!$show) {
            http_response_code(404);
            require __DIR__ . '/../views/404.php';
            return;
        }

        // DJ da noite (com foto e música) e outras noites para continuar navegando
        $djs = array_filter([$this->model->djDoShow($show)]);
        $outros = array_filter($this->model->proximos(4), fn($s) => $s['id'] != $show['id']);

        require_once __DIR__ . '/../views/shows/detalhe.php';
    }

    public function galeria()
    {
        $shows = $this->model->passados();
        require_once __DIR__ . '/../views/shows/galeria.php';
    }

    // Página Line-up: um card para cada DJ que toca na casa
    public function lineup()
    {
        $djs = $this->model->lineup();
        require_once __DIR__ . '/../views/shows/lineup.php';
    }

    // ---------- Painel ----------

    public function index()
    {
        $shows = $this->model->listar();
        require_once __DIR__ . '/../views/shows/index.php';
    }

    public function adicionar()
    {
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
            $titulo = trim($_POST['titulo'] ?? '');
            $dj = trim($_POST['dj'] ?? '');
            $dadosDj = $this->dadosDoDj();
            $descricao = trim($_POST['descricao'] ?? '');
            $data_show = $_POST['data_show'] ?? '';
            $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
            $imagem = $this->processarImagem($_FILES['imagem'] ?? null, 'shows');
            $foto = $this->processarImagem($_FILES['dj_foto'] ?? null, 'djs');

            if ($categoria_id && $titulo && $dj && $data_show && $preco !== false && $preco !== null) {

                $this->model->salvar($categoria_id, $titulo, $dj, $dadosDj, $descricao, date('Y-m-d H:i:s', strtotime($data_show)), $preco, $imagem, $foto);

                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Show "' . $titulo . '" cadastrado com sucesso.'];
                header('Location: /isadora-house/admin/shows');
                exit;
            }

            $erro = 'Preencha categoria, título, DJ, data e preço.';
        }

        $categorias = (new Categoria())->listar();
        require_once __DIR__ . '/../views/shows/criar.php';
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            header('Location: /isadora-house/admin/shows');
            exit;
        }

        $showAtual = $this->model->buscarPorId($id);

        if (!$showAtual) {
            header('Location: /isadora-house/admin/shows');
            exit;
        }

        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_VALIDATE_INT);
            $titulo = trim($_POST['titulo'] ?? '');
            $dj = trim($_POST['dj'] ?? '');
            $dadosDj = $this->dadosDoDj();
            $descricao = trim($_POST['descricao'] ?? '');
            $data_show = $_POST['data_show'] ?? '';
            $preco = filter_input(INPUT_POST, 'preco', FILTER_VALIDATE_FLOAT);
            $imagem = $this->processarImagem($_FILES['imagem'] ?? null, 'shows', $showAtual['imagem']);
            // A foto do DJ pode ser usada por outras noites do mesmo DJ, então a antiga não é apagada
            $foto = $this->processarImagem($_FILES['dj_foto'] ?? null, 'djs', $showAtual['dj_foto'], false);

            if ($categoria_id && $titulo && $dj && $data_show && $preco !== false && $preco !== null) {

                $this->model->atualizar($categoria_id, $titulo, $dj, $dadosDj, $descricao, date('Y-m-d H:i:s', strtotime($data_show)), $preco, $imagem, $foto, $id);

                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Show "' . $titulo . '" atualizado com sucesso.'];
                header('Location: /isadora-house/admin/shows');
                exit;
            }

            $erro = 'Preencha categoria, título, DJ, data e preço.';
        }

        $show = $showAtual;
        $categorias = (new Categoria())->listar();

        require_once __DIR__ . '/../views/shows/editar.php';
    }

    public function excluir()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $show = $this->model->buscarPorId($id);

            // Apaga também a imagem do show
            if ($show && $show['imagem'] && file_exists(__DIR__ . '/../uploads/shows/' . $show['imagem'])) {
                unlink(__DIR__ . '/../uploads/shows/' . $show['imagem']);
            }

            $this->model->excluir($id);
            $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Show excluído com sucesso.'];
        }

        header('Location: /isadora-house/admin/shows');
        exit;
    }

    // Campos do DJ que vêm do formulário do show
    private function dadosDoDj(): array
    {
        return [
            'dj_bio' => trim($_POST['dj_bio'] ?? ''),
            'dj_musica' => trim($_POST['dj_musica'] ?? ''),
            'dj_video' => $this->pegarVideo($_POST['dj_video'] ?? ''),
            'dj_credito' => trim($_POST['dj_credito'] ?? '')
        ];
    }

    // Aceita o link inteiro do YouTube ou só o código, e devolve só o código (11 caracteres).
    private function pegarVideo(string $texto): string
    {
        $texto = trim($texto);

        if (preg_match('/(?:v=|youtu\.be\/|embed\/)([\w-]{11})/', $texto, $partes)) {
            return $partes[1];
        }

        return preg_match('/^[\w-]{11}$/', $texto) ? $texto : '';
    }

    // Salva a imagem enviada em uploads/$pasta e devolve o nome do arquivo.
    private function processarImagem($arquivo, string $pasta, ?string $imagemAtual = null, bool $apagarAntiga = true): ?string
    {
        // Verifica se o arquivo foi enviado
        if (!isset($arquivo) || empty($arquivo['name'])) {
            return $imagemAtual;
        }

        // Confere se não houve erro no upload
        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            return $imagemAtual;
        }

        // Permite apenas imagens válidas (a extensão vem daqui, não do nome do arquivo)
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $tipo = mime_content_type($arquivo['tmp_name']);
        if (!isset($permitidos[$tipo])) {
            return $imagemAtual;
        }

        // Cria a pasta de upload, se necessário
        $diretorio = __DIR__ . '/../uploads/' . $pasta;
        if (!is_dir($diretorio)) {
            mkdir($diretorio, 0777, true);
        }

        // Gera nome único para a imagem
        $nomeArquivo = time() . '_' . uniqid() . '.' . $permitidos[$tipo];
        $destino = $diretorio . '/' . $nomeArquivo;

        // Move a imagem para a pasta e remove a antiga, se existir
        if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
            if ($apagarAntiga && $imagemAtual && file_exists($diretorio . '/' . $imagemAtual)) {
                unlink($diretorio . '/' . $imagemAtual);
            }
            return $nomeArquivo;
        }

        // Se falhar, mantém a imagem atual
        return $imagemAtual;
    }
}
