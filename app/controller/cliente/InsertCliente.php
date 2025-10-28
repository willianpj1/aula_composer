<?php

namespace app\controller\cliente;

class InsertCliente {
    public static function Insert(): bool {
        $self = new self;
        $nome = $_POST['nome'];
        $sobrenome = $_POST['sobrenome'];
        $cpf = $_POST['cpf'];
        $query = "INSERT INTO cliente (nome, sobrenome, cpf) values ('{$nome}', '{$sobrenome}', '{$cpf}');";
        var_dump($query);
        return true;
    }
}