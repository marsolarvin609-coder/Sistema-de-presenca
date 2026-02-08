<?php
session_start();
require_once '../config/db.php';

// 1. Proteção de Acesso (Exemplo: apenas Administrador acessa esta página)
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php");
    exit;
}

// 2. Busca as turmas dinamicamente para o Select
$queryTurmas = "SELECT id_turma, nome FROM turma";
$resultTurmas = $mysqli->query($queryTurmas);

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Formando - ESCOLA +</title>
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
            max-width: 850px;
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

        /* Estrutura do Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .full-width {
            grid-column: span 2;
        }

        label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #555;
        }

        input, select {
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 10px;
            font-size: 1rem;
            transition: var(--transicao);
            outline: none;
            background: #fdfdfd;
        }

        input:focus, select:focus {
            border-color: var(--cor-destaque);
            background: #fff;
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
        }

        /* Botão de Foto Customizado */
        .btn-ir-foto {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background-color: #f8f9fa;
            color: var(--cor-primaria);
            padding: 12px;
            text-decoration: none;
            border-radius: 10px;
            border: 2px dashed #cbd5e0;
            transition: var(--transicao);
            font-weight: 600;
            margin-top: 5px;
        }

        .btn-ir-foto:hover {
            background-color: #edf2f7;
            border-color: var(--cor-destaque);
            color: var(--cor-destaque);
        }

        /* Ações */
        .form-actions {
            grid-column: span 2;
            display: flex;
            gap: 15px;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn-save {
            background: var(--cor-sucesso);
            color: white;
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: var(--transicao);
            flex: 2;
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
            padding: 15px 30px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            text-align: center;
            transition: var(--transicao);
            flex: 1;
            font-size: 1rem;
        }

        .btn-cancel:hover {
            background: #e9ecef;
            color: var(--cor-perigo);
        }

        /* Responsividade */
        @media (max-width: 768px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width, .form-actions { grid-column: span 1; }
            .form-actions { flex-direction: column; }
        }
    </style>
</head>
<body>

<div class="content-section">
    <div class="form-container">
        
        <a href="tabela_formando.php" class="exit-top">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>

        <h2>
            <i class="fas fa-user-graduate"></i> Cadastro de Formando
        </h2>

        <form action="../controllers/formando_store.php" method="POST">
            <div class="form-grid">
                
                <div class="form-group">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" placeholder="Ex: Marvin Marsol" required>
                </div>

                <div class="form-group">
                    <label>Género</label>
                    <select name="sexo" required>
                        <option value="">Selecione</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Feminino">Feminino</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Data De Nascimento</label>
                    <input type="date" name="data_nascimento" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="marvin@email.com" required>
                </div>

                <div class="form-group">
                    <label>Telefone</label>
                    <input type="text" name="telefone" placeholder="xxxxxxxxx">
                </div>

                <div class="form-group">
                    <label>Estado Académico</label>
                    <select name="estado" required>
                        <option value="Ativo">Ativo</option>
                        <option value="Suspenso">Suspenso</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Turma</label>
                    <select name="id_turma" required>
                        <option value="">Selecione a Turma</option>
                        <?php while ($turma = $resultTurmas->fetch_assoc()): ?>
                            <option value="<?= $turma['id_turma'] ?>">
                                <?= htmlspecialchars($turma['nome']) ?>
                            </option>
                            <?php endwhile; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Identificação Visual</label>
                    <a href="../recon_sistema/index.php" class="btn-ir-foto">
                        <i class="fas fa-camera"></i> Capturar Foto
                    </a>
                </div>

                <div class="form-group full-width">
                    <label>Senha de Acesso</label>
                    <input type="password" name="senha" placeholder="Crie uma senha para o formando" required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Finalizar Cadastro</button>
                    <a href="tabela_formando.php" class="btn-cancel">Cancelar</a>
                </div>

            </div>
        </form>
    </div>
</div>

</body>
</html>