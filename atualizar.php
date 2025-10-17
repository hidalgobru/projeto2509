<?php

    require 'conexao.php';
    //todas variaveis com $ são superglobais
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $codigo = (int)$_POST["codigo"];
        $nome = $_POST["nome"];
        $idade = (int)$_POST["idade"];
        $email = $_POST["email"];

        $sql = "UPDATE TABLE PESSOA SET NAME = ?, IDADE = ?, EMAIL = ? WHERE CODIGO";
        $stm = $conexao->prepare($sql);
        $stm->bind_param("sisi",$nome, $idade, $email, $codigo);

        if($stm->execute())
            echo "usuário $codigo atualizado com sucesso";
        else
            echo "erro ao atualizar o usuário $stm->error";
        
        $stm->close();

        $conexao->close();
    }
?>