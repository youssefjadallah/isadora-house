<?php
class HomeController {

    public function index() {
        $shows = (new Show())->proximos(4);
        $djs = (new Show())->lineup();

        // Na página inicial aparecem 3 DJs, dando preferência aos que têm foto
        $comFoto = array_filter($djs, fn($dj) => $dj['foto'] && file_exists(__DIR__ . '/../uploads/djs/' . $dj['foto']));
        $lineup = array_slice($comFoto ?: $djs, 0, 3);

        require __DIR__ . '/../views/home.php';
    }

}
