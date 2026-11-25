<?php

require_once __DIR__ . '/../config/Database.php';

class Reserva
{

    // Pacotes da Área VIP.
    // "pessoa": cada pessoa paga a entrada da noite + o adicional do pacote.
    // "mesa": um valor fixo pela mesa inteira (entradas já incluídas).
    const PACOTES = [
        'Pista' => [
            'modo' => 'pessoa',
            'adicional' => 0,
            'resumo' => 'A noite completa na pista principal, colado no DJ.',
            'inclui' => ['Entrada na pista principal', 'Nome na lista da noite', 'Acesso aos 2 bares da casa'],
            'nao_inclui' => ['Área VIP', 'Bebidas inclusas', 'Mesa reservada']
        ],
        'VIP' => [
            'modo' => 'pessoa',
            'adicional' => 100,
            'resumo' => 'Área elevada com vista para a cabine e atendimento exclusivo.',
            'inclui' => ['Entrada sem fila', 'Área VIP elevada com vista para o DJ', 'Bar exclusivo e banheiros VIP', 'Drink de boas-vindas', 'Água e energético liberados', 'Chapelaria grátis'],
            'nao_inclui' => ['Mesa reservada']
        ],
        'Camarote' => [
            'modo' => 'mesa',
            'valor' => 1500,
            'resumo' => 'Mesa no mezanino para o seu grupo de até 10 pessoas.',
            'inclui' => ['Entrada VIP para até 10 pessoas', 'Mesa reservada no mezanino', '1 vodka premium + 1 espumante', 'Energéticos, água e gelo à vontade', 'Garçom exclusivo', 'Foto com o DJ no backstage'],
            'nao_inclui' => []
        ]
    ];

    // Extras que podem ser somados a qualquer pacote.
    const EXTRAS = [
        'aniversario' => ['nome' => 'Kit aniversário', 'descricao' => 'Bolo, vela faísca e seu nome no telão à meia-noite.', 'preco' => 150],
        'espumante' => ['nome' => 'Espumante extra', 'descricao' => 'Uma garrafa servida na sua mesa ou na área VIP.', 'preco' => 280],
        'fotografo' => ['nome' => 'Fotógrafo da noite', 'descricao' => 'Ensaio do seu grupo, com as fotos enviadas no dia seguinte.', 'preco' => 200]
    ];

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    // Traz junto o título e a data do show de cada reserva.
    public function listar()
    {
        $sql = "SELECT r.*, s.titulo, s.data_show
                FROM reservas r
                JOIN shows s ON s.id = r.show_id
                ORDER BY r.id DESC";
        $stnt = $this->db->query($sql);

        return $stnt->fetchAll();
    }

    // Reservas de uma pessoa (página "Minha conta"), da noite mais próxima para a mais distante.
    public function listarPorEmail(string $email)
    {
        $sql = "SELECT r.*, s.titulo, s.data_show, s.imagem
                FROM reservas r
                JOIN shows s ON s.id = r.show_id
                WHERE r.email = :email
                ORDER BY s.data_show ASC";
        $stnt = $this->db->prepare($sql);

        $values = ["email" => $email];

        $stnt->execute($values);
        return $stnt->fetchAll();
    }

    public function buscarPorId(int $id)
    {
        $sql = "SELECT * FROM reservas WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    // Valor estimado da reserva: pacote + extras.
    public function calcularTotal(string $tipo, float $precoNoite, int $pessoas, array $extras): float
    {
        $pacote = self::PACOTES[$tipo];

        if ($pacote['modo'] === 'mesa') {
            $total = $pacote['valor'];
        } else {
            $total = ($precoNoite + $pacote['adicional']) * $pessoas;
        }

        foreach ($extras as $extra) {
            $total += self::EXTRAS[$extra]['preco'];
        }

        return $total;
    }

    public function salvar(int $show_id, string $nome, string $email, string $telefone, int $pessoas, string $tipo, string $extras, float $total)
    {
        $sql = "INSERT INTO reservas (show_id, nome, email, telefone, pessoas, tipo, extras, total) VALUES (:show_id, :nome, :email, :telefone, :pessoas, :tipo, :extras, :total)";
        $stnt = $this->db->prepare($sql);
        $values = [
            "show_id" => $show_id,
            "nome" => $nome,
            "email" => $email,
            "telefone" => $telefone,
            "pessoas" => $pessoas,
            "tipo" => $tipo,
            "extras" => $extras,
            "total" => $total
        ];

        return $stnt->execute($values);
    }

    public function excluir(int $id)
    {
        $sql = "DELETE FROM reservas WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
