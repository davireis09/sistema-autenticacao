<?php
require_once "conecta.php";

if (!isset($_SESSION["email_usuario"])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email_usuario = $_SESSION["email_usuario"];

    $sql = "DELETE FROM usuarios WHERE email = :email_usuario";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":email_usuario", $email_usuario, PDO::PARAM_STR);
    $stmt->execute();

    session_unset();
    session_destroy();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Excluir conta</title>
</head>
<body>
    <h1>Excluir conta</h1>

    <p>Tem certeza de que deseja excluir sua conta permanentemente?</p>

    <form method="POST">
        <button type="submit">Sim, excluir minha conta</button>
    </form>

    <p><a href="inicio.php">Cancelar</a></p>
</body>
</html>
