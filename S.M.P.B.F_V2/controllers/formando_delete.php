<?php
session_start();
require_once '../config/db.php';

// Verifica se a ação é delete e se o ID foi passado
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    
    $id = $_GET['id'] ?? '';

    if (empty($id)) {
        $_SESSION['erro'] = "ID inválido para exclusão.";
        header("Location: ../views/formando/tabela_formandos.php");
        exit;
    }

    // 1. SQL para deletar o formando
    // Importante: O nome da coluna deve ser exatamente id_formando conforme seu SQL
    $sql = "DELETE FROM formando WHERE id_formando = ?";
    
    $stmt = $mysqli->prepare($sql);
    
    if (!$stmt) {
        $_SESSION['erro'] = "Erro na preparação: " . $mysqli->error;
        header("Location: ../views/formando/tabela_formandos.php");
        exit;
    }

    $stmt->bind_param("i", $id); 

    if ($stmt->execute()) {
        // 2. Redireciona com sucesso
        header("Location: ../views/formando/tabela_formandos.php?delete_sucesso=1");
    } else {
        // Trata erro caso o formando esteja ligado a uma presença (Foreign Key Constraint)
        if ($mysqli->errno == 1451) {
            $_SESSION['erro'] = "Não é possível excluir: este formando possui registros de presença vinculados.";
        } else {
            $_SESSION['erro'] = "Erro ao eliminar registro: " . $stmt->error;
        }
        header("Location: ../views/formando/tabela_formandos.php");
    }
    
    $stmt->close();
    $mysqli->close();
    exit;
}