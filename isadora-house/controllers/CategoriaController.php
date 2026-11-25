<?php

class CategoriaController
{

    private $model;

    public function __construct()
    {
        $this->model = new Categoria();
    }

    // ---------- Painel ----------

    public function index()
    {
        $categorias = $this->model->listarComTotais();
        require_once __DIR__ . '/../views/categorias/index.php';
    }

    public function adicionar()
    {
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim($_POST['nome'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');

            if ($nome) {

                $this->model->salvar($nome, $descricao);

                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Categoria "' . $nome . '" cadastrada com sucesso.'];
                header('Location: /isadora-house/admin/categorias');
                exit;
            }

            $erro = 'Informe o nome da categoria.';
        }

        require_once __DIR__ . '/../views/categorias/criar.php';
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $categoria = $id ? $this->model->buscarPorId($id) : false;

        if (!$categoria) {
            header('Location: /isadora-house/admin/categorias');
            exit;
        }

        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nome = trim($_POST['nome'] ?? '');
            $descricao = trim($_POST['descricao'] ?? '');

            if ($nome) {

                $this->model->atualizar($nome, $descricao, $id);

                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Categoria atualizada com sucesso.'];
                header('Location: /isadora-house/admin/categorias');
                exit;
            }

            $erro = 'Informe o nome da categoria.';
        }

        require_once __DIR__ . '/../views/categorias/editar.php';
    }

    public function excluir()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id) {
            $total = $this->model->contarShows($id);

            // Categoria com shows não pode ser apagada (os shows ficariam sem categoria)
            if ($total > 0) {
                $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Não foi possível excluir: ainda existem ' . $total . ' show(s) nessa categoria.'];
            } else {
                $this->model->excluir($id);
                $_SESSION['mensagem'] = ['tipo' => 'sucesso', 'texto' => 'Categoria excluída com sucesso.'];
            }
        }

        header('Location: /isadora-house/admin/categorias');
        exit;
    }
}
