<?php
$host = "localhost";        // geralmente localhost
$user = "root";             // usuário do MySQL
$pass = "";                 // senha (vazia se padrão do XAMPP)
$dbname = "estore";         // nome do seu banco de dados

// Criar conexão
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar conexão
if ($conn->connect_error) {
    die("Conexão falhou: " . $conn->connect_error);
}
?>
