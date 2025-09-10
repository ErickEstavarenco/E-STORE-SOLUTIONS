<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo "Usuário não logado!";
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $mysqli->prepare("SELECT nome, email, rua, numero, complemento, bairro, cidade, estado, cep FROM usuarios WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

header('Content-Type: application/json');
echo json_encode($user);

$stmt->close();
$mysqli->close();
?>
