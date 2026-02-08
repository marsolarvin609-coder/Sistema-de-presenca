<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Captura de dados (Note que usamos id_formando)
    $id              = $_POST['id_formando'] ?? '';
    $nome            = $_POST['nome'] ?? '';
    $genero          = $_POST['genero'] ?? '';
    $data_nascimento = $_POST['data_nascimento'] ?? '';
    $email           = $_POST['email'] ?? '';
    $telefone        = $_POST['telefone'] ?? '';
    $estado          = $_POST['estado'] ?? 'Ativo';
    $id_turma        = $_POST['id_turma'] ?? '';
    $senha           = $_POST['senha'] ?? '';

    // 2. Verificação de campos obrigatórios
    if (empty($id) || empty($nome) || empty($email) || empty($id_turma)) {
        $_SESSION['erro'] = "Campos obrigatórios (ID, Nome, Email e Turma) não podem ficar vazios.";
        header("Location: ../views/formando/editar_formando.php?id=$id");
        exit;
    }

    // 3. Lógica de Atualização (Com ou Sem nova senha)
    if (!empty($senha)) {
        // Se digitou nova senha, fazemos o hash e atualizamos tudo
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "UPDATE formando SET nome=?, genero=?, data_nascimento=?, email=?, telefone=?, estado=?, id_turma=?, senha=? WHERE id_formando=?";
        
        $stmt = $mysqli->prepare($sql);
        // sssissisi -> 7 strings, 1 int (turma), 1 string (senha), 1 int (id)
        $stmt->bind_param("ssssssisi", $nome, $genero, $data_nascimento, $email, $telefone, $estado, $id_turma, $hash, $id);
    } else {
        // Se a senha ficou em branco, mantemos a senha atual
        $sql = "UPDATE formando SET nome=?, genero=?, data_nascimento=?, email=?, telefone=?, estado=?, id_turma=? WHERE id_formando=?";
        
        $stmt = $mysqli->prepare($sql);
        // sssissii -> 6 strings, 1 int (turma), 1 int (id)
        $stmt->bind_param("ssssssii", $nome, $genero, $data_nascimento, $email, $telefone, $estado, $id_turma, $id);
    }

    // 4. Execução e Redirecionamento
    if ($stmt->execute()) {
        header("Location: ../views/formando/tabela_formandos.php?sucesso=editado");
    } else {
        // Trata erro de e-mail duplicado em outros registros
        if ($mysqli->errno == 1062) {
            $_SESSION['erro'] = "Este e-mail já está em uso por outro formando.";
        } else {
            $_SESSION['erro'] = "Erro ao atualizar: " . $stmt->error;
        }
        header("Location: ../views/formando/editar_formando.php?id=$id");
    }
    
    $stmt->close();
    $mysqli->close();
    exit;
}