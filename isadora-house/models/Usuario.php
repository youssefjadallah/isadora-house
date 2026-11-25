<?php

require_once __DIR__ . '/../config/Database.php';

class Usuario
{

    private $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function listar()
    {
        $stnt = $this->db->query("SELECT id, nome, email, admin, criado_em FROM usuarios ORDER BY id DESC");

        return $stnt->fetchAll();
    }

    // CRIPTOGRAFIA DA SENHA
    // A senha nunca é guardada como foi digitada. password_hash() transforma "admin123"
    // em um código embaralhado (hash), por exemplo "$2y$10$OCQSN/5UIhzrdbnH6tHdN...".
    // Esse código não dá para "desembaralhar": nem quem abre o banco descobre a senha.
    // PASSWORD_DEFAULT usa o algoritmo bcrypt, o recomendado pelo próprio PHP.
    public function salvar(string $nome, string $email, string $senha)
    {
        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stnt = $this->db->prepare($sql);
        $values = [
            "nome" => $nome,
            "email" => $email,
            "senha" => password_hash($senha, PASSWORD_DEFAULT)
        ];

        $stnt->execute($values);
        return (int) $this->db->lastInsertId();
    }

    public function buscarPorId(int $id)
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    // Usado pelo painel: muda nome, e-mail e se a pessoa é administradora
    public function atualizarDados(int $id, string $nome, string $email, int $admin)
    {
        $sql = "UPDATE usuarios SET nome = :nome, email = :email, admin = :admin WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["nome" => $nome, "email" => $email, "admin" => $admin, "id" => $id];

        return $stnt->execute($values);
    }

    // Número de usuários e de administradores (página inicial do painel)
    public function contar()
    {
        return $this->db->query("SELECT COUNT(*) AS total, SUM(admin = 1) AS admins FROM usuarios")->fetch();
    }

    public function atualizarNome(int $id, string $nome)
    {
        $sql = "UPDATE usuarios SET nome = :nome WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["nome" => $nome, "id" => $id];

        return $stnt->execute($values);
    }

    // A senha nova também é guardada criptografada
    public function atualizarSenha(int $id, string $senha)
    {
        $sql = "UPDATE usuarios SET senha = :senha WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["senha" => password_hash($senha, PASSWORD_DEFAULT), "id" => $id];

        return $stnt->execute($values);
    }

    public function buscarPorEmail(string $email)
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stnt = $this->db->prepare($sql);

        $values = ["email" => $email];

        $stnt->execute($values);
        return $stnt->fetch();
    }

    public function excluir(int $id)
    {
        $sql = "DELETE FROM usuarios WHERE id = :id";
        $stnt = $this->db->prepare($sql);

        $values = ["id" => $id];

        return $stnt->execute($values);
    }
}
