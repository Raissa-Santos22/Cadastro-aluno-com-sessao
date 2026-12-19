<?php
session_start();

if (isset($_SESSION['nome'])) {
    $nome = htmlspecialchars($_SESSION['nome'], ENT_QUOTES, 'UTF-8');
    echo "<h1>Oi $nome, bem-vindo!</h1>";
} else {
    echo "<h1>Que pena, você não está logado!!</h1>";
}
