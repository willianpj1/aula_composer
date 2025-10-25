<?php

namespace app\router;

class Router
{
    public static function router()
    {
        $self = new self;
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
            require_once $base_dir . '/404.php';
            die;
        }
        require_once $path;
        die;
    }
}
