<?php
require_once "conecta.php";

if (!isset($_SESSION["email_usuario"])) {
    header("Location: index.php");
    exit;
}

$erro = "";
$sucesso = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nova_senha = $_POST["nova_senha"] ?? "";

    if (strlen($nova_senha) < 6) {
        $erro = "A nova senha deve ter pelo menos 6 caracteres.";
    } else {
        $email_usuario = $_SESSION["email_usuario"];
        $nova_senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        $sql = "UPDATE usuarios SET senha = :nova_senha
                WHERE email = :email_usuario";

        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(":nova_senha", $nova_senha_hash, PDO::PARAM_STR);
        $stmt->bindParam(":email_usuario", $email_usuario, PDO::PARAM_STR);
        $stmt->execute();

        $sucesso = "Senha alterada com sucesso!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar senha</title>
</head>
<body>
    <h1>Alterar senha</h1>

    <?php if ($erro): ?>
        <p><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>

    <?php if ($sucesso): ?>
        <p><?php echo htmlspecialchars($sucesso); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>Nova senha:</label>
        <input type="password" name="nova_senha" required minlength="6">

        <br><br>

        <button type="submit">Alterar senha</button>
    </form>

    <p><a href="inicio.php">Voltar</a></p>
</body>
</html>
