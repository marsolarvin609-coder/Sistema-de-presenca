<?php 
require_once '../config/db.php';

// Captura o ID da URL
$id = $_GET['id'] ?? '';

if (empty($id)) {
    header("Location: tabela_formadores.php");
    exit;
}

// Busca os dados atuais do formador
$stmt = $mysqli->prepare("SELECT * FROM formador WHERE id_formador = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$formador = $resultado->fetch_assoc();

if (!$formador) {
    die("Formador não encontrado.");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Formador</title>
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
        --cor-texto: #333333;
        --sombra: 0 10px 25px rgba(0, 0, 0, 0.1);
        --transicao: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--cor-fundo);
        color: var(--cor-texto);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    /* CONTAINER DO FORMULÁRIO */
    .content-section {
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .form-container {
        background: var(--cor-branco);
        border-radius: 15px;
        padding: 40px;
        width: 100%;
        max-width: 850px;
        box-shadow: var(--sombra);
        border-top: 5px solid var(--cor-destaque);
    }

    .form-container h2 {
        color: var(--cor-primaria);
        font-size: 1.8rem;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
    }

    .form-container h2 i {
        color: var(--cor-destaque);
    }

    /* GRID DO FORMULÁRIO */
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

    .form-group label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #555;
    }

    .form-group input,
    .form-group select {
        padding: 12px 15px;
        border: 2px solid #eee;
        border-radius: 10px;
        font-size: 1rem;
        transition: var(--transicao);
        outline: none;
        background: #fdfdfd;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: var(--cor-destaque);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
    }

    /* AÇÕES / BOTÕES */
    .form-actions {
        grid-column: span 2;
        display: flex;
        gap: 15px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #eee;
    }

    .btn-save {
        background: var(--cor-destaque);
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
        background: #2980b9;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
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

    /* RESPONSIVIDADE */
    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .full-width, .form-actions {
            grid-column: span 1;
        }
        .form-actions {
            flex-direction: column;
        }
        .form-container {
            padding: 25px;
        }
    }
</style>
</head>
<body>

<div class="content-section">
    <div class="form-container">
        <h2><i class="fas fa-user-edit"></i> Editar Formador</h2>

        <form action="../controllers/formador_update.php" method="POST">
            <input type="hidden" name="id_formador" value="<?= $formador['id_formador'] ?>">

            <div class="form-grid">
                <div class="form-group">
                    <label>Nome Completo</label>
                    <input type="text" name="nome" value="<?= htmlspecialchars($formador['nome']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Género</label>
                    <select name="genero" required>
                        <option value="Masculino" <?= $formador['genero'] == 'Masculino' ? 'selected' : '' ?>>Masculino</option>
                        <option value="Feminino" <?= $formador['genero'] == 'Feminino' ? 'selected' : '' ?>>Feminino</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Data De Nascimento</label>
                    <input type="date" name="data_nascimento" value="<?= $formador['data_nascimento'] ?>" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?= htmlspecialchars($formador['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label>Telefone</label>
                    <input type="text" name="telefone" value="<?= htmlspecialchars($formador['telefone']) ?>">
                </div>

                <div class="form-group full-width">
                    <label>Nova Senha (deixe em branco para manter a atual)</label>
                    <input type="password" name="senha">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-save">Salvar Alterações</button>
                    <a href="tabela_formadores.php" class="btn-cancel">Cancelar</a>
                </div>
            </div>
        </form>
    </div>
</div>
</body>
</html>