<?php
class PainelController {

    // Página inicial do painel: números do sistema e as últimas reservas.
    public function index() {
        $shows = (new Show())->contar();
        $categorias = count((new Categoria())->listar());
        $djs = count((new Show())->lineup());
        $usuarios = (new Usuario())->contar();
        $reservas = (new Reserva())->listar();
        $faturamento = array_sum(array_column($reservas, 'total'));
        $ultimas = array_slice($reservas, 0, 5);

        require __DIR__ . '/../views/painel/index.php';
    }

}
