<?php

require_once __DIR__ . '/../config/Database.php';

class Categoria
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {
        $stnt = $this->db->query("SELECT * FROM categorias ORDER BY nome ASC");

        return $stnt->fetchAll();
    }

    // Lista com quantos shows cada categoria tem (painel) e quantas noites futuras (filtro da agenda).
    public function listarComTotais()
    {
        $sql = "SELECT c.*,
                       COUNT(s.id) AS total_shows,
                       SUM(s.data_show >= NOW()) AS proximos
                FROM categorias c
                LEFT JOIN shows s ON s.categoria_id = c.id
                GROUP BY c.id
                ORDER BY c.nome ASC";
        $stnt = $this->db->query($sql);

        return $stnt->fetchAll();
    }

    public function salvar(string $nome, string $descricao)
    {
        $sql = "INSERT INTO categorias (nome, descricao) VALUES (:nome, :descricao)";
        $stnt = $this->db->prepare($sql);
        $values = [
            "nome" => $nome,
            "descricao" => $descricao
        ];

        return $stnt->execute($values);
    }

    public function atualizar(string $nome, string $descricao, int $id)
    {
        $sql = "UPDATE categorias SET nome = :nome, descricao = :descricao WHERE id = :id";
        $stnt = $this->db->prepare($sql);
        $values = [
            "nome" => $nome,
            "descricao" => $descricao,
            "id" => $id
        ];

        return $stnt->execute($values);
    }

    public function buscarPorId(int $id)
    {
        $sql = "SELECT * FROM categorias WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    // Quantos shows usam a categoria (não deixa excluir categoria que ainda tem shows)
    public function contarShows(int $id)
    {
        $sql = "SELECT COUNT(*) FROM shows WHERE categoria_id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return (int) $stnt->fetchColumn();
    }

    public function excluir(int $id)
    {
        $sql = "DELETE FROM categorias WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
