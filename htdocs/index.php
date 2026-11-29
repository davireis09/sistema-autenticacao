<?php
require_once "conecta.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_usuario = trim($_POST["email_usuario"] ?? "");
    $senha_usuario = $_POST["senha_usuario"] ?? "";

    $sql = "SELECT email, senha FROM usuarios WHERE email = :email_usuario LIMIT 1";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":email_usuario", $email_usuario, PDO::PARAM_STR);
    $stmt->execute();

    $usuario = $stmt->fetch();

    if ($usuario && password_verify($senha_usuario, $usuario["senha"])) {
        session_regenerate_id(true);
        $_SESSION["email_usuario"] = $usuario["email"];

        header("Location: inicio.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Entrar</h1>

    <?php if ($erro): ?>
        <p><?php echo htmlspecialchars($erro); ?></p>
    <?php endif; ?>

    <form method="POST">
        <label>E-mail:</label>
        <input type="email" name="email_usuario" required>

        <br><br>

        <label>Senha:</label>
        <input type="password" name="senha_usuario" required>

        <br><br>

        <button type="submit">Entrar</button>
    </form>

    <p><a href="cadastro.php">Criar uma conta</a></p>
</body>
</html>
