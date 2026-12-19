<?php

// instanciou a classe
require 'Aluno.class.php';

// criou o objeto aluno
$aluno = new Aluno();

// trouxe a conexão
$con = $aluno->conectar();

if ($con) {
    // trazer os dados do aluno via formulário
    if (isset($_POST['email'])) {
        $rm    = $_POST['rm'];
        $nome  = $_POST['nome'];
        $email = $_POST['email'];
        $cpf   = $_POST['cpf'];

        // consulta se o usuário já existe
        $al = $aluno->consultar($email);

        if (!$al) {
            $aluno->cadastrar($rm, $nome, $email, $cpf);
            echo "<script>alert('Aluno cadastrado com sucesso!')</script>";
        } else {
            echo "<script>alert('Esse aluno já está cadastrado')</script>";
        }
    }
} else {
    echo "<script>alert('Sem conexão com o banco. Tente novamente mais tarde')</script>";
}
