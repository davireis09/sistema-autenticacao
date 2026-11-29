<?php
require_once "conecta.php";

if (!isset($_SESSION["email_usuario"])) {
    header("Location: index.php");
    exit;
}

$email_usuario = $_SESSION["email_usuario"];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página inicial</title>
</head>
<body>
    <h1>Bem-vindo!</h1>

    <p>Você está conectado como:
        <?php echo htmlspecialchars($email_usuario); ?>
    </p>

    <p><a href="senha.php">Alterar senha</a></p>
    <p><a href="excluir_conta.php">Excluir conta</a></p>
    <p><a href="logout.php">Sair da conta</a></p>
</body>
</html>
