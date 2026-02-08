<?php
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = $_POST['id_formador'] ?? '';
    $nome  = $_POST['nome'] ?? '';
    $email = $_POST['email'] ?? '';
    $genero = $_POST['genero'] ?? '';
    $data_nascimento = $_POST['data_nascimento'] ?? '';
    $telefone = $_POST['telefone'] ?? '';
    $senha = $_POST['senha'] ?? '';

    if (empty($id) || empty($nome) || empty($email)) {
        $_SESSION['erro'] = "Campos obrigatórios vazios.";
        header("Location: ../views/editar_formador.php?id=$id");
        exit;
    }

    // Se o usuário digitou uma nova senha
    if (!empty($senha)) {
        $hash = password_hash($senha, PASSWORD_DEFAULT);
        $sql = "UPDATE formador SET nome=?, genero=?, data_nascimento=?, email=?, telefone=?, senha=? WHERE id_formador=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssssssi", $nome, $genero, $data_nascimento, $email, $telefone, $hash, $id);
    } else {
        // Se a senha ficou em branco, não mexemos nela no banco
        $sql = "UPDATE formador SET nome=?, genero=?, data_nascimento=?, email=?, telefone=? WHERE id_formador=?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("sssssi", $nome, $genero, $data_nascimento, $email, $telefone, $id);
    }

    if ($stmt->execute()) {
        header("Location: ../views/tabela_formadores.php?sucesso=editado");
    } else {
        $_SESSION['erro'] = "Erro ao atualizar: " . $stmt->error;
        header("Location: ../views/editar_formador.php?id=$id");
    }
    exit;
}