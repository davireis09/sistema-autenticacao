<?php
require_once "conecta.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_usuario = trim($_POST["email_usuario"] ?? "");
    $senha_usuario = $_POST["senha_usuario"] ?? "";

    if (!filter_var($email_usuario, FILTER_VALIDATE_EMAIL)) {
        $erro = "Digite um e-mail válido.";
    } elseif (strlen($senha_usuario) < 6) {
        $erro = "A senha deve ter pelo menos 6 caracteres.";
    } else {
        $senha_hash = password_hash($senha_usuario, PASSWORD_DEFAULT);

        try {
            $sql = "INSERT INTO usuarios (email, senha)
                    VALUES (:email_usuario, :senha_usuario)";

            $stmt = $pdo->prepare($sql);
            $stmt->bindParam(":email_usuario", $email_usuario, PDO::PARAM_STR);
            $stmt->bindParam(":senha_usuario", $senha_hash, PDO::PARAM_STR);
            $stmt->execute();

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {
            $erro = "Não foi possível realizar o cadastro. Verifique se o e-mail já está cadastrado.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>
<body>
    <h1>Criar conta</h1>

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

        <button type="submit">Cadastrar</button>
    </form>

    <p><a href="index.php">Voltar ao login</a></p>
</body>
</html>
