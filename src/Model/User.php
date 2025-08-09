<?php

class User{
    private $id;
    private $nome, $email;

    public function __construct($id, $nome, $email) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
    }

    public static function selectAll(){
        global $pdo;
        $query = "select * from usuario";
        return $pdo->query($query)->fetchAll();
    }

    public function create(){
        global $pdo;

        $query = "insert into usuario (nome, email) values (:nome, :email)";
        $query = $pdo->prepare($query);
        $query = $query->execute(["nome" => $this->nome, "email" => $this->email]);
        return $query;
    }


    public function save(){
        global $pdo;

        $query = "update usuario set nome = :nome, email = :email where id = :id";
        $query = $pdo->prepare($query);
        return $query->execute(["nome" => $this->nome, "email" => $this->email, "id" => $this->id]);
    }

    public static function delete($id){
        global $pdo;
        $query = "delete from usuario where id = :id";
        return $pdo->prepare($query)->execute(["id" => $id]);
    }
}