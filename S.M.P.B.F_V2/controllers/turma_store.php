<?php 
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome            = $_POST['nome'] ?? '';

  if (empty($nome)){
        $_SESSION['erro'] = 'Nome obrigatórios.';
        header('Location: ../views/criar_turmas');
        exit;
    }


$sql = "INSERT INTO turma (nome) VALUES (?)";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $nome,);
$stmt->execute();

header("Location: ../views/criar_turmas");    
    $stmt->close();
    exit;
    
    }


