<?php 
session_start();
require_once '../config/db.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Método não permitido.");
    }

    // 1. Captura de dados do formulário
    $nome            = trim($_POST['nome'] ?? '');
    $sexo            = trim($_POST['sexo'] ?? '');
    $data_nascimento = $_POST['data_nascimento'] ?? null;
   
    $telefone        = trim($_POST['telefone'] ?? '');
    $estado          = $_POST['estado'] ?? 'Ativo';
    $id_turma        = $_POST['id_turma'] ?? null;
    $senha           = $_POST['senha'] ?? '';
    $email           = trim($_POST['email'] ?? '');

    // Biometria capturada anteriormente
    $id_biometria = $_SESSION['id_biometria_capturada'] ?? null;

    // ================= VALIDAÇÕES =================
    if (empty($nome) || empty($email) || empty($senha) || empty($id_turma)) {
        throw new Exception('Preencha todos os campos obrigatórios (Nome, Email, Senha e Turma).');
    }

    if ($id_biometria === null) {
        throw new Exception("Nenhuma biometria capturada.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('E-mail inválido.');
    }

    // força inteiro
    $id_turma = (int)$id_turma;
    $id_biometria = (int)$id_biometria;

    // ================= VERIFICA BIOMETRIA =================
    $checkBio = $mysqli->prepare("SELECT id_biometria FROM biometria_facial WHERE id_biometria = ?");
    $checkBio->bind_param("i", $id_biometria);
    $checkBio->execute();
    $checkBio->store_result();

    if ($checkBio->num_rows === 0) {
        throw new Exception("Biometria facial inválida.");
    }
    $checkBio->close();

    // ================= VERIFICA EMAIL EXISTENTE =================
    $checkEmail = $mysqli->prepare("SELECT id_formando FROM formando WHERE email = ?");
    $checkEmail->bind_param("s", $email);
    $checkEmail->execute();
    $checkEmail->store_result();
    
    if ($checkEmail->num_rows > 0) {
        throw new Exception("Este e-mail já está cadastrado.");
    }
    $checkEmail->close();

    // ================= HASH SENHA =================
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    // ================= INSERT =================
    $sql = "INSERT INTO formando 
            (nome, sexo, data_nascimento,  telefone, estado, id_turma, id_biometria, senha,email) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $mysqli->prepare($sql);

    if (!$stmt) {
        throw new Exception("Erro na preparação: " . $mysqli->error);
    }

    $stmt->bind_param(
        "sssssiiss",
        $nome,
        $sexo,
        $data_nascimento,
        $telefone,
        $estado,
        $id_turma,
        $id_biometria,
        $hash,
        $email
    );

    if (!$stmt->execute()) {
        throw new Exception("Erro ao salvar formando: " . $stmt->error);
    }

    // limpa biometria da sessão
    unset($_SESSION['id_biometria_capturada']);

    $stmt->close();
    
    header("Location: ../views/tabela_formando.php?sucesso=1");
    exit;

} catch (Exception $e) {
    $_SESSION['erro'] = $e->getMessage();
    error_log($e->getMessage());
    
    // Redireciona de volta para o formulário em caso de erro
    header('Location: ../views/criar_formando.php'); // Alterei para voltar ao formulário
    exit;
}