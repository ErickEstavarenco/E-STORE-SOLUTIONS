<?php
require_once 'models/Usuario.php';
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}

$usuario = new Usuario();
$dados = $usuario->buscarPorId($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
</head>
<body>
    <h1>Bem-vindo, <?php echo htmlspecialchars($dados['nome']); ?></h1>
    <p>Email: <?php echo htmlspecialchars($dados['email']); ?></p>
    <a href="logout.php">Sair</a>
</body>
</html>
