<?php
session_start();
require "config.php";

$erro = "";

// lógica do "Lembrar-me": Se o cookie existir, loga automaticamente
if (!isset($_SESSION["usuario"]) && isset($_cookie["usuario"])) {
    $_SESSION["usuario"] = $_cookie["usuario"];
    header("Location: home.php");
    exit;
}

if ($_POST) {
    $email = $_POST["email"];
    $senha = $_POST["senha"];
    $dataHora = date("Y-m-d H:i:s");

    // busca no banco
    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // verificação de credenciais
    if ($user && $senha === $user["senha"]) { 
        // SUCESSO NO LOGIN
        $_SESSION["usuario"] = $email;
        
        // registrar LOG de Acesso
        $msgLog = "[$dataHora] LOGIN SUCESSO: Usuário $email acessou o sistema.\n";
        file_put_contents("log.txt", $msgLog, FILE_APPEND);

        // configurar Cookie se "Lembrar-me" estiver marcado
        if (isset($_POST["lembrar"])) {
            setcookie("usuario", $email, time() + (86400 * 30), "/"); // Expira em 30 dias
        }

        header("Location: home.php");
        exit;
    } else {
        // ERRO NO LOGIN
        $erro = "E-mail ou senha incorretos.";
        
        // Registrar LOG de Erro
        $msgLog = "[$dataHora] ERRO LOGIN: Tentativa falha para o e-mail $email.\n";
        file_put_contents("log.txt", $msgLog, FILE_APPEND);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistema</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Acesso</h2>
        
        <?php if($erro): ?>
            <div class="error-msg"><?php echo $erro; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="form-group">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>

            <div class="checkbox-group">
                <input type="checkbox" name="lembrar" id="lembrar">
                <label for="lembrar">Lembrar-me</label>
            </div>

            <button type="submit">Entrar</button>
        </form>
    </div>
</body>
</html>