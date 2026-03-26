<?php
session_start();

$dataHora = date("Y-m-d H:i:s");

// salvar log
file_put_contents("log.txt", $dataHora . " LOGOUT: " . $_SESSION["usuario"] . "\n", FILE_APPEND);

// destruir sessão
session_destroy();

// apagar cookie
setcookie("usuario", "", time() - 3600);

echo "Saiu do sistema<br>";
echo "<a href='login.php'>Voltar</a>";
?>