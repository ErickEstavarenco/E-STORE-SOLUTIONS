<?php
require_once 'models/Usuario.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';

    $usuario = new Usuario();
    $dados = $usuario->login($email, $senha);

    if ($dados) {
        $_SESSION['usuario_id'] = $dados['id'];
        header("Location: perfil.php");
        exit;
    } else {
        echo "Email ou senha inválidos.";
    }
}
