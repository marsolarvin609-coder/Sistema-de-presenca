<?php
session_start();
require_once '../config/db.php';

// Proteção simples: redireciona se não houver sessão
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Turma - ESCOLA +</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --cor-primaria: #2c3e50;
            --cor-destaque: #3498db;
            --cor-sucesso: #27ae60;
            --cor-perigo: #e74c3c;
            --cor-fundo: #f4f7f6;
            --cor-branco: #ffffff;
            --sombra: 0 10px 25px rgba(0, 0, 0, 0.1);
            --transicao: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-color: var(--cor-fundo);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .form-container {
            background: var(--cor-branco);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 500px; /* Formulário mais estreito por ter poucos campos */
            box-shadow: var(--sombra);
            position: relative;
            border-top: 5px solid var(--cor-destaque);
        }

        /* Botão Sair */
        .exit-top {
            position: absolute;
            top: 20px;
            right: 25px;
            text-decoration: none;
            color: var(--cor-perigo);
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
            transition: var(--transicao);
        }

        .exit-top:hover {
            opacity: 0.7;
            transform: translateX(3px);
        }

        h2 {
            color: var(--cor-primaria);
            font-size: 1.8rem;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        h2 i {
            color: var(--cor-destaque);
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 20px;
        }

        label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #555;
        }

        input {
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 1rem;
            transition: var(--transicao);
            outline: none;
            background: #fdfdfd;
        }

        input:focus {
            border-color: var(--cor-destaque);
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
        }

        small {
            color: #7f8c8d;
            font-size: 0.8rem;
        }

        .form-actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 25px;
        }

        .btn-save {
            background: var(--cor-sucesso);
            color: white;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--transicao);
            font-size: 1rem;
        }

        .btn-save:hover {
            background: #219150;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(39, 174, 96, 0.3);
        }

        .btn-cancel {
            background: #f1f3f5;
            color: #666;
            padding: 14px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: var(--transicao);
            font-size: 1rem;
        }

        .btn-cancel:hover {
            background: #e9ecef;
            color: var(--cor-perigo);
        }
    </style>
</head>
<body>

<div class="form-container">
    
    <a href="tabela_turma.php" class="exit-top">
        <i class="fas fa-sign-out-alt"></i> Sair
    </a>

    <h2>
        <i class="fas fa-users"></i> Cadastro de Turma
    </h2>

    <form action="../controllers/turma_store.php" method="POST">
        <div class="form-group">
            <label>Número ou Nome da Turma</label>
            <input type="text" name="nome" placeholder="Ex: T1-2024" required maxlength="10">
            <small><i class="fas fa-info-circle"></i> Máximo 10 caracteres (Ex: 10ªA, INFO-M1)</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-save">Criar Turma</button>
            <a href="tabela_turma.php" class="btn-cancel">Cancelar</a>
        </div>
    </form>
</div>

</body>
</html>