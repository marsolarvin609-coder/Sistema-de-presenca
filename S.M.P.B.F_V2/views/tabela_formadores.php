<?php
session_start();
require_once '../config/db.php';

// Segurança: redireciona se não houver sessão ativa
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit;
}

$result = $mysqli->query("SELECT * FROM formador");
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Formadores - ESCOLA +</title>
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

    /* Cabeçalho */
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

    .header-actions {
        display: flex;
        gap: 10px;
        align-items: center;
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

    /* Container da Tabela */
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

    /* Botões de Ação */
    .btn-action {
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-right: 5px;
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

    @media (max-width: 768px) {
        .table-container { overflow-x: auto; }
    }
</style>
    
</head>
<body>

    <div class="table-header">
        <h2><i class="fas fa-chalkboard-teacher"></i> Lista De Formadores</h2>
        <div class="header-actions">
            <a href="../views/criar_formadores.php" class="btn-new">
                <i class="fas fa-plus"></i> Novo Formador
            </a>
            <a href="dashboard_admin.php" class="btn-action btn-delete" style="padding: 10px 20px; border-radius: 8px; margin: 0;">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do Profissional</th>
                    <th>Gênero</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th style="text-align: center;">Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($formador = $result->fetch_assoc()): ?>
                    <tr>
                        <td><strong>#<?= $formador['id_formador'] ?></strong></td> 
                        <td><?= htmlspecialchars($formador['nome']) ?></td>
                        <td><?= htmlspecialchars($formador['genero']) ?></td>
                        <td><?= htmlspecialchars($formador['email']) ?></td>
                        <td><?= htmlspecialchars($formador['telefone']) ?></td>
                        <td style="text-align: center;">
                            <a href="editar_formador.php?id=<?= $formador['id_formador'] ?>" class="btn-action btn-edit">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="../controllers/formador_delete.php?action=delete&id=<?= $formador['id_formador'] ?>" 
                               class="btn-action btn-delete" 
                               onclick="return confirm('Tem certeza que deseja apagar este formador?')">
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