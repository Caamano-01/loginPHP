<?php
session_start();

// verificar se está logado
if (!isset($_SESSION["usuario"])) {
    header("Location: login.php");
    exit;
}

// mensagem de boas-vindas
echo "Bem-vindo, " . $_SESSION["usuario"] . "<br>";

echo "<a href='logout.php'>Sair</a>";
?>