<?php 
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Captura de dados exatamente como estão na sua tabela
    $nome            = $_POST['nome'] ?? '';
    $genero          = $_POST['genero'] ?? '';
    $data_nascimento = $_POST['data_nascimento'] ?? '';
    $email           = $_POST['email'] ?? '';
    $telefone        = $_POST['telefone'] ?? '';
    $senha           = $_POST['senha'] ?? '';

    // 2. Verificação de campos obrigatórios (conforme o seu SQL: nome e email)
    if (empty($nome) || empty($email) || empty($senha)) {
        $_SESSION['erro'] = 'Nome, Email e Senha são obrigatórios.';
        header('Location: ../views/criar_formadores.php');
        exit;
    }

    // 3. Criptografia da Senha
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    // 4. SQL Corrigido conforme a sua imagem:
    // Tabela: formador | Colunas: nome, genero, data_nascimento, email, telefone, senha
    $sql = "INSERT INTO formador (nome, genero, data_nascimento, email, telefone, senha) 
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $mysqli->prepare($sql);
    
    // Se falhar aqui, o erro será exibido antes do crash
    if (!$stmt) {
        die("Erro no banco de dados: " . $mysqli->error);
    }

    // 5. Mapeamento de 6 interrogações -> 6 strings ("ssssss")
    $stmt->bind_param("ssssss",
            $nome,
            $genero,
            $data_nascimento,
            $email,
            $telefone,
            $hash);

    // 6. Execução e Redirecionamento
    if ($stmt->execute()) {
        header("Location: ../views/formador/tabela_formadores.php?sucesso=1");
    } else {
        // Trata erro de e-mail duplicado (UNIQUE no seu SQL)
        if ($mysqli->errno == 1062) {
            $_SESSION['erro'] = "Este e-mail já está cadastrado.";
        } else {
            $_SESSION['erro'] = "Erro ao salvar: " . $stmt->error;
        }
        header('Location: ../views/criar_formadores.php');
    }
    
    $stmt->close();
    exit;
}