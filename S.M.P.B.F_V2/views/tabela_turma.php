<?php
session_start();
require_once '../config/db.php';

// Segurança: redireciona se não houver sessão ativa
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit;
}

$result = $mysqli->query("SELECT * FROM turma");
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista De Turmas - ESCOLA +</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #3498db;
            --bg-color: #f4f7f6;
            --white: #ffffff;
            --danger-color: #e74c3c;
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

        /* Container para os botões do topo */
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

        .table-container {
            background: var(--white);
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-top: 20px;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
        }

        .custom-table thead {
            background-color: var(--primary-color);
            color: white;
            text-align: left;
        }

        .custom-table th, .custom-table td {
            padding: 15px 20px;
            border-bottom: 1px solid #eee;
        }

        .custom-table tbody tr:hover {
            background-color: #f1f7ff;
        }

        /* Estilo dos Botões de Ação na Tabela */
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
    </style>
</head>
<body>

<div class="table-header">
    <h2><i class="fas fa-list"></i> Lista De Turmas</h2>
    <div class="header-actions">
        <a href="criar_turmas.php" class="btn-new">
            <i class="fas fa-plus"></i> Nova Turma
        </a>
        <a href="dashboard_admin.php" class="btn-action btn-delete" style="padding: 10px 20px; border-radius: 8px;">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>
</div>

<div class="table-container">
    <table class="custom-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome da Turma</th>
                <th style="text-align: center;">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($turma = $result->fetch_assoc()): ?>
                <tr>
                    <td><strong>#<?= $turma['id_turma'] ?></strong></td>
                    <td><?= htmlspecialchars($turma['nome'])?></td>
                    <td style="text-align: center;">
                        <a href="editar_turma.php?id=<?= $turma['id_turma']?>" class="btn-action btn-edit">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="../controllers/turma_delete.php?action=delete&id=<?= $turma['id_turma']?>"
                           class="btn-action btn-delete"
                           onclick="return confirm('Tem certeza que deseja apagar esta turma?')">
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