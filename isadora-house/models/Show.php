<?php

require_once __DIR__ . '/../config/Database.php';

class Show
{

    private $db;

    // Toda consulta de show já traz o nome da categoria (relacionamento shows -> categorias)
    const SELECT = "SELECT s.*, c.nome AS categoria_nome
                    FROM shows s
                    JOIN categorias c ON c.id = s.categoria_id";

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {
        $stnt = $this->db->query(self::SELECT . " ORDER BY s.data_show DESC");

        return $stnt->fetchAll();
    }

    // Noites que ainda vão acontecer (agenda). Pode filtrar por categoria. $limite = 0 traz todas.
    public function proximos(int $limite = 0, int $categoriaId = 0)
    {
        $sql = self::SELECT . " WHERE s.data_show >= NOW()";
        $values = [];

        if ($categoriaId > 0) {
            $sql .= " AND s.categoria_id = :categoria";
            $values["categoria"] = $categoriaId;
        }

        $sql .= " ORDER BY s.data_show ASC";
        if ($limite > 0) {
            $sql .= " LIMIT " . $limite;
        }

        $stnt = $this->db->prepare($sql);
        $stnt->execute($values);

        return $stnt->fetchAll();
    }

    // Noites que já passaram (galeria).
    public function passados()
    {
        $stnt = $this->db->query(self::SELECT . " WHERE s.data_show < NOW() ORDER BY s.data_show DESC");

        return $stnt->fetchAll();
    }

    // Line-up: um card por DJ, montado a partir dos shows (o DJ fica guardado no próprio show).
    // Pega primeiro as próximas noites, então cada DJ aparece com a noite mais perto dele.
    public function lineup()
    {
        $sql = self::SELECT . " WHERE s.dj_video IS NOT NULL OR s.dj_foto IS NOT NULL
                ORDER BY (s.data_show >= NOW()) DESC, s.data_show ASC";
        $shows = $this->db->query($sql)->fetchAll();

        $djs = [];
        foreach ($shows as $show) {
            if (!isset($djs[$show['dj']])) {
                $djs[$show['dj']] = $this->djDoShow($show);
            }
        }

        return array_values($djs);
    }

    // Separa os dados do DJ de um show no formato usado pelo card de DJ (views/layout/card_dj.php)
    public function djDoShow(array $show)
    {
        if (!$show['dj_video'] && !$show['dj_foto']) {
            return null;
        }

        return [
            'nome' => $show['dj'],
            'estilo' => $show['categoria_nome'],
            'bio' => $show['dj_bio'],
            'musica' => $show['dj_musica'],
            'video' => $show['dj_video'],
            'foto' => $show['dj_foto'],
            'credito' => $show['dj_credito'],
            'show_id' => $show['id'],
            'show_titulo' => $show['titulo'],
            'show_data' => $show['data_show']
        ];
    }

    // Números para a página inicial do painel
    public function contar()
    {
        $sql = "SELECT COUNT(*) AS total, SUM(data_show >= NOW()) AS proximos FROM shows";

        return $this->db->query($sql)->fetch();
    }

    // $dados tem os campos do formulário do painel (dj_bio, dj_musica, dj_video, dj_credito)
    public function salvar(int $categoria_id, string $titulo, string $dj, array $dados, string $descricao, string $data_show, float $preco, ?string $imagem, ?string $foto)
    {
        $sql = "INSERT INTO shows (categoria_id, titulo, dj, dj_bio, dj_musica, dj_video, dj_foto, dj_credito, descricao, data_show, preco, imagem)
                VALUES (:categoria_id, :titulo, :dj, :dj_bio, :dj_musica, :dj_video, :dj_foto, :dj_credito, :descricao, :data_show, :preco, :imagem)";
        $stnt = $this->db->prepare($sql);
        $values = [
            "categoria_id" => $categoria_id,
            "titulo" => $titulo,
            "dj" => $dj,
            "dj_bio" => $dados['dj_bio'] ?: null,
            "dj_musica" => $dados['dj_musica'] ?: null,
            "dj_video" => $dados['dj_video'] ?: null,
            "dj_foto" => $foto,
            "dj_credito" => $dados['dj_credito'] ?: null,
            "descricao" => $descricao,
            "data_show" => $data_show,
            "preco" => $preco,
            "imagem" => $imagem
        ];

        return $stnt->execute($values);
    }

    public function atualizar(int $categoria_id, string $titulo, string $dj, array $dados, string $descricao, string $data_show, float $preco, ?string $imagem, ?string $foto, int $id)
    {
        $sql = "UPDATE shows SET categoria_id = :categoria_id, titulo = :titulo, dj = :dj, dj_bio = :dj_bio, dj_musica = :dj_musica,
                dj_video = :dj_video, dj_foto = :dj_foto, dj_credito = :dj_credito, descricao = :descricao, data_show = :data_show,
                preco = :preco, imagem = :imagem WHERE id = :id";
        $stnt = $this->db->prepare($sql);
        $values = [
            "categoria_id" => $categoria_id,
            "titulo" => $titulo,
            "dj" => $dj,
            "dj_bio" => $dados['dj_bio'] ?: null,
            "dj_musica" => $dados['dj_musica'] ?: null,
            "dj_video" => $dados['dj_video'] ?: null,
            "dj_foto" => $foto,
            "dj_credito" => $dados['dj_credito'] ?: null,
            "descricao" => $descricao,
            "data_show" => $data_show,
            "preco" => $preco,
            "imagem" => $imagem,
            "id" => $id
        ];

        return $stnt->execute($values);
    }

    public function buscarPorId(int $id)
    {
        $sql = self::SELECT . " WHERE s.id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function excluir(int $id)
    {
        $sql = "DELETE FROM shows WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
