<?php
session_start();
require_once '../config/db.php';

// Verificação de segurança recomendada
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit;
}

$result = $mysqli->query("SELECT * FROM formando");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Formandos - ESCOLA +</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
    :root {
        --primary-color: #2c3e50;
        --accent-color: #3498db;
        --bg-color: #f4f7f6;
        --white: #ffffff;
        --danger-color: #e74c3c;
        --edit-color: #f1c40f;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background-color: var(--bg-color);
        padding: 40px 5%;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .table-header h2 {
        color: var(--primary-color);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Grupo de botões à direita */
    .header-actions {
        display: flex;
        gap: 10px;
    }

    .btn-new {
        background: var(--accent-color);
        color: white;
        text-decoration: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-weight: 600;
        transition: 0.3s;
        font-size: 0.9rem;
    }

    .btn-new:hover {
        background: #2980b9;
        transform: translateY(-2px);
    }

    .table-container {
        background: var(--white);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    thead {
        background-color: var(--primary-color);
        color: white;
        text-align: left;
    }

    th, td {
        padding: 15px 20px;
        border-bottom: 1px solid #eee;
    }

    tbody tr:hover {
        background-color: #f1f7ff;
    }

    /* Botões de Ação na Tabela */
    .btn-action {
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
        display: inline-block;
        transition: 0.3s;
    }

    .btn-edit {
        background-color: #fff9e6;
        color: #d4ac0d;
        border: 1px solid #f1c40f;
    }

    .btn-edit:hover {
        background-color: #f1c40f;
        color: white;
    }

    .btn-delete {
        background-color: #feebe9;
        color: var(--danger-color);
        border: 1px solid var(--danger-color);
    }

    .btn-delete:hover {
        background-color: var(--danger-color);
        color: white;
    }

    .status-badge {
        padding: 4px 8px;
        border-radius: 20px;
        font-size: 0.75rem;
        background: #eee;
        color: #666;
    }

    @media (max-width: 768px) {
        .table-container { overflow-x: auto; }
    }
</style>
</head>
<body>

    <div class="table-header">
        <h2><i class="fas fa-user-graduate"></i> Lista De Formandos</h2>
        <div class="header-actions">
            <a href="../views/criar_formandos.php" class="btn-new">
                <i class="fas fa-plus"></i> Novo Formando
            </a>
            <a href="dashboard_admin.php" class="btn-action btn-delete" style="padding: 10px 20px; border-radius: 8px;">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Estado</th>
                    <th>Turma</th>
                    <th style="text-align: center;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($formando = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?= $formando['id_formador'] ?></strong></td> 
                        <td><?= htmlspecialchars($formando['nome']) ?></td>
                        <td><?= htmlspecialchars($formando['email']) ?></td>
                        <td><?= htmlspecialchars($formando['telefone']) ?></td>
                        <td><span class="status-badge"><?= htmlspecialchars($formando['estado']) ?></span></td>
                        <td><i class="fas fa-users" style="font-size: 0.8rem; color: #999;"></i> <?= htmlspecialchars($formando['id_turma']) ?></td>
                        <td style="text-align: center;">
                            <a href="editar_formando.php?id=<?= $formando['id_formador'] ?>" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="../controllers/formando_delete.php?id=<?= $formando['id_formador'] ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Apagar este formando?')">
                                <i class="fas fa-trash"></i> Apagar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

</body>
</html>