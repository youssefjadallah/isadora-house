<?php

session_start();

spl_autoload_register(function ($class_name) {
    if (file_exists(__DIR__ . '/controllers/' . $class_name . '.php')) {
        require_once __DIR__ . '/controllers/' . $class_name . '.php';
    } elseif (file_exists(__DIR__ . '/models/' . $class_name . '.php')) {
        require_once __DIR__ . '/models/' . $class_name . '.php';
    }
});

// ---------------------------------------------------------------
// Endereço base do site, descoberto sozinho.
// Assim o site funciona em QUALQUER nome de pasta do htdocs
// (isadora_house, isadora_house-main, trabalho, etc.) e em qualquer computador.
// ---------------------------------------------------------------
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));

// O .htaccess avisa se o mod_rewrite está ligado (URL_AMIGAVEL=1).
// Se o Apache do outro computador ignorar o .htaccess, os links passam
// a usar index.php/agenda, que funciona sem configurar nada.
define('URL_AMIGAVEL', !empty($_SERVER['URL_AMIGAVEL']) || !empty($_SERVER['REDIRECT_URL_AMIGAVEL']));

function url($caminho = '/') {
    return BASE_URL . (URL_AMIGAVEL ? '' : '/index.php') . $caminho;
}

// Descobre qual página foi pedida (ex.: /agenda)
$uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$script = $_SERVER['SCRIPT_NAME'];
if (strncasecmp($uri, $script, strlen($script)) === 0) {
    $uri = substr($uri, strlen($script));          // /pasta/index.php/agenda
} elseif (BASE_URL !== '' && strncasecmp($uri, BASE_URL, strlen(BASE_URL)) === 0) {
    $uri = substr($uri, strlen(BASE_URL));          // /pasta/agenda
}
$uri = '/' . trim($uri, '/');

// Sessão expira depois de 30 minutos sem uso: a pessoa precisa entrar de novo.
$tempoMaximo = 30 * 60;
if (!empty($_SESSION['usuario']) && isset($_SESSION['ultimo_acesso']) && time() - $_SESSION['ultimo_acesso'] > $tempoMaximo) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Sua sessão expirou depois de 30 minutos sem uso. Entre novamente.'];
    header('Location: ' . url('/login'));
    exit;
}
$_SESSION['ultimo_acesso'] = time();

// O painel (/admin...) só abre para quem entrou com uma conta de administrador.
if (strpos($uri, '/admin') === 0 && empty($_SESSION['usuario']['admin'])) {
    if (empty($_SESSION['usuario'])) {
        $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Entre com uma conta de administrador para acessar o painel.'];
        header('Location: ' . url('/login'));
    } else {
        $_SESSION['mensagem'] = ['tipo' => 'erro', 'texto' => 'Acesso negado: o painel é só para a equipe da casa.'];
        header('Location: ' . url('/minha-conta'));
    }
    exit;
}

$rotas = [

    // Site
    '/'               => ['controller' => 'HomeController',    'metodo' => 'index'],
    '/agenda'         => ['controller' => 'ShowController',    'metodo' => 'agenda'],
    '/show'           => ['controller' => 'ShowController',    'metodo' => 'detalhe'],
    '/galeria'        => ['controller' => 'ShowController',    'metodo' => 'galeria'],
    '/djs'            => ['controller' => 'ShowController',    'metodo' => 'lineup'],
    '/reserva'        => ['controller' => 'ReservaController', 'metodo' => 'reservar'],
    '/login'          => ['controller' => 'UsuarioController', 'metodo' => 'login'],
    '/cadastro'       => ['controller' => 'UsuarioController', 'metodo' => 'cadastrar'],
    '/minha-conta'    => ['controller' => 'UsuarioController', 'metodo' => 'conta'],
    '/minha-conta/cancelar' => ['controller' => 'ReservaController', 'metodo' => 'cancelar'],
    '/minha-conta/perfil'   => ['controller' => 'UsuarioController', 'metodo' => 'perfil'],
    '/minha-conta/senha'    => ['controller' => 'UsuarioController', 'metodo' => 'senha'],
    '/sair'           => ['controller' => 'UsuarioController', 'metodo' => 'sair'],

    // Painel
    '/admin'                  => ['controller' => 'PainelController',  'metodo' => 'index'],

    '/admin/shows'            => ['controller' => 'ShowController',    'metodo' => 'index'],
    '/admin/shows/adicionar'  => ['controller' => 'ShowController',    'metodo' => 'adicionar'],
    '/admin/shows/editar'     => ['controller' => 'ShowController',    'metodo' => 'editar'],
    '/admin/shows/excluir'    => ['controller' => 'ShowController',    'metodo' => 'excluir'],

    '/admin/categorias'           => ['controller' => 'CategoriaController', 'metodo' => 'index'],
    '/admin/categorias/adicionar' => ['controller' => 'CategoriaController', 'metodo' => 'adicionar'],
    '/admin/categorias/editar'    => ['controller' => 'CategoriaController', 'metodo' => 'editar'],
    '/admin/categorias/excluir'   => ['controller' => 'CategoriaController', 'metodo' => 'excluir'],

    '/admin/reservas'         => ['controller' => 'ReservaController', 'metodo' => 'index'],
    '/admin/reservas/excluir' => ['controller' => 'ReservaController', 'metodo' => 'excluir'],

    '/admin/usuarios'           => ['controller' => 'UsuarioController', 'metodo' => 'index'],
    '/admin/usuarios/adicionar' => ['controller' => 'UsuarioController', 'metodo' => 'adicionar'],
    '/admin/usuarios/editar'    => ['controller' => 'UsuarioController', 'metodo' => 'editar'],
    '/admin/usuarios/excluir'   => ['controller' => 'UsuarioController', 'metodo' => 'excluir'],

];

if (array_key_exists($uri, $rotas)) {
    $controllerName = $rotas[$uri]['controller'];
    $metodo = $rotas[$uri]['metodo'];

    $controller = new $controllerName();
    $controller->$metodo();
} else {
    http_response_code(404);
    require __DIR__ . '/views/404.php';
}
