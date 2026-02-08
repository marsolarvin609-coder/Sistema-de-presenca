<?php
session_start();
require_once '../config/db.php';

// Verifica se a ação é delete e se o ID foi passado via GET ou POST
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    
    $id = $_GET['id'] ?? '';

    if (empty($id)) {
        $_SESSION['erro'] = "ID inválido para exclusão.";
        header("Location: ../views/tabela_formadores.php");
        exit;
    }

    // SQL para deletar
    $sql = "DELETE FROM formador WHERE id_formador = ?";
    
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param("i", $id); // "i" de integer

    if ($stmt->execute()) {
        // Redireciona com uma mensagem de sucesso
        header("Location: ../views/tabela_formadores.php?delete_sucesso=1");
    } else {
        $_SESSION['erro'] = "Erro ao eliminar registro: " . $mysqli->error;
        header("Location: ../views/tabela_formadores.php");
    }
    exit;
}