<?php


class UserController{

    public function selectAll(){
        echo json_encode(User::selectAll());
    }

    public function save(){
        $dados = $_POST;

        if (trim($dados["nome"]) == "" || trim($dados["email"]) == "") {
            echo json_encode(["message" => "Preencha os dados corretamente", "success" => false]);
            return;
        }

        if ($dados["id"] == "") {
            $u = new User(null, $dados["nome"], $dados["email"]);
            $message = $u->create() ? "Usuário criado com sucesso" : "Erro ao criar usuário";
        }else{
            $u = new User($dados["id"], $dados["nome"], $dados["email"]);
            $message = $u->save() ? "Usuário alterado com sucesso" : "Erro ao alterar usuário";
        }


        echo json_encode(["message" => $message]);
    }

    public function delete(){
        $id = $_POST["id"];
        $message = User::delete($id) ? "Usuario excluido com sucesso" : "Erro ao excluir usuario";
        echo json_encode(["message" => $message]);
    }
    

}

