<?php
require_once 'models/Produto.php';

$produto = new Produto();

// Se for uma requisição POST → cadastrar produto
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'] ?? '';
    $descricao = $_POST['descricao'] ?? '';
    $preco = $_POST['preco'] ?? 0;

    if ($produto->cadastrar($nome, $descricao, $preco)) {
        echo "Produto cadastrado com sucesso!";
    } else {
        echo "Erro ao cadastrar produto.";
    }
    exit;
}

// Se for uma requisição GET → listar produtos
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($produto->listar());
    exit;
}
