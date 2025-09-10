<?php
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $senha = $_POST['senha'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';
    $rua = $_POST['rua'] ?? '';
    $numero = $_POST['numero'] ?? '';
    $complemento = $_POST['complemento'] ?? '';
    $bairro = $_POST['bairro'] ?? '';
    $cidade = $_POST['cidade'] ?? '';
    $estado = $_POST['estado'] ?? '';
    $cep = $_POST['cep'] ?? '';

    // Verificar senhas iguais
    if ($senha !== $confirmar) {
        die("As senhas não coincidem!");
    }

    // Criptografar senha
    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);

    // Inserir no banco
    $sql = "INSERT INTO usuarios (nome,email,senha,rua,numero,complemento,bairro,cidade,estado,cep) 
            VALUES ('$nome','$email','$senha_hash','$rua','$numero','$complemento','$bairro','$cidade','$estado','$cep')";

    if ($conn->query($sql) === TRUE) {
        echo "Cadastro realizado com sucesso!";
        header("Location: ../site/tela-de-login/login.html"); // redireciona para login
        exit();
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
