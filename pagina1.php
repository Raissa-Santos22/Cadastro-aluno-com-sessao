<?php
session_start();

if (isset($_POST['nome'])) {
    // Criação de uma sessão com o nome vindo do formulário
    $_SESSION['nome'] = $_POST['nome'];

    header("Location: pagina2.php");
    exit;
}
