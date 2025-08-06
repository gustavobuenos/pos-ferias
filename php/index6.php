<?php
$host = 'localhost';  
$dbname = 'pos-ferias';
$user = 'root';       
$pass = '';           

$pdo = new PDO("mysql:host=localhost;dbname=pos-ferias", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $idade = $_POST['idade'];

    $sql = "INSERT INTO alunos (nome, idade) VALUES (:nome, :idade)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nome' => $nome, 'idade' => $idade]);

    echo "Aluno cadastrado com sucesso!";
}
?>