<?php

namespace app\router;

use app\controller\cliente\InsertCliente;

class Router
{
    #metodo get para carregar paginas
    private function get()
    {
        #diretorio da camada de visualização
        $base_dir = __DIR__ . '/../view';
        #captura o caminho completo até o arquivo
        $path = $base_dir . $_SERVER['REQUEST_URI'] . '.php';
        if ($_SERVER['REQUEST_URI'] === '/home') {
            require_once $base_dir . '/home.php';
            die;
        }
        if ($_SERVER['REQUEST_URI'] === '/') {
            require_once $base_dir . '/home.php';
            die;
        }
        #caso o arquivo não exita adicionar o erro 404
        if (!file_exists($path)) {
            require_once $base_dir . '/error/404.php';
            die;
        }
        require_once $path;
        die;
    }
    private function post (){
        $request_uri = $_SERVER["REQUEST_URI"];
        $request = explode('/', $request_uri);
        $option = $request[1];
        $resurce = $request[2];        
        switch ($resurce) {
            case 'cliente':
                InsertCliente::Insert();
                break;
            
            default:
                # code...
                break;
        }
    }

    public static function router()
    {
        $self = new self;
        $method = $_SERVER['REQUEST_METHOD'];
        if($method === 'GET') {
            $self->get();
        }
        if($method === 'POST') {
            $self->post();
        }
    }
}
