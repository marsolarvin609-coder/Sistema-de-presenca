<?php 
session_start();
require_once '../config/db.php';

// Proteção de Acesso: Se não houver sessão de formador, volta para o login
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php"); 
    exit;
}

$email = $_SESSION['email'];
// Opcional: Buscar o nome real do formador no banco através do email
$stmt = $mysqli->prepare("SELECT nome FROM formador WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$resultado = $stmt->get_result();
$dadosFormador = $resultado->fetch_assoc();
$nomeExibicao = $dadosFormador ? $dadosFormador['nome'] : $email;
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Formador - ESCOLA +</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        :root {
            --cor-primaria: #2c3e50;
            --cor-destaque: #3498db;
            --cor-fundo: #f4f7f6;
            --cor-branco: #ffffff;
            --cor-texto: #333333;
            --sombra: 0 8px 30px rgba(0, 0, 0, 0.08);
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
            color: var(--cor-texto);
            min-height: 100vh;
        }

        /* BARRA SUPERIOR */
        .top-bar {
            background-color: var(--cor-primaria);
            color: white;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: 1px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-sair {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.1);
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: var(--transicao);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-sair:hover {
            background: #e74c3c;
            transform: translateY(-2px);
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            padding: 60px 5%;
            max-width: 1200px;
            margin: 0 auto;
        }

        .welcome-text h1 {
            color: var(--cor-primaria);
            font-size: 2.2rem;
            margin-bottom: 5px;
        }

        .user-name {
            color: var(--cor-destaque);
        }

        .main-content > p {
            color: #7f8c8d;
            margin-bottom: 50px;
            font-size: 1.1rem;
        }

        /* GRID DE CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 30px;
        }

        .card-link {
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .card {
            background: var(--cor-branco);
            padding: 40px 30px;
            border-radius: 15px;
            box-shadow: var(--sombra);
            transition: var(--transicao);
            text-align: center;
            border-bottom: 4px solid transparent;
            height: 100%;
        }

        .card:hover {
            transform: translateY(-10px);
            border-bottom: 4px solid var(--cor-destaque);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card i {
            font-size: 2.5rem;
            color: var(--cor-destaque);
            margin-bottom: 20px;
            background: #f0f7ff;
            width: 90px;
            height: 90px;
            line-height: 90px;
            border-radius: 50%;
            display: inline-block;
            transition: var(--transicao);
        }

        .card:hover i {
            background: var(--cor-destaque);
            color: white;
        }

        .card h3 {
            color: var(--cor-primaria);
            font-size: 1.4rem;
            margin-bottom: 15px;
        }

        .card p {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 600px) {
            .welcome-text h1 { font-size: 1.8rem; }
            .main-content { padding: 30px 5%; }
        }
    </style>
</head>
<body>

    <header class="top-bar">
        <div class="logo"><i class="fas fa-graduation-cap"></i> ESCOLA +</div>
        <a href="../../controller/AuthController.php?action=logout" class="btn-sair">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </header>

    <div class="main-content">
        
        <div class="welcome-text">
            <h1>Olá, <span class="user-name"><?= htmlspecialchars($nomeExibicao) ?></span></h1>
            <p>Seja bem-vindo ao seu espaço de gestão académica.</p>
        </div>
        
        <div class="stats-grid">
            <a href="minhas_turmas.php" class="card-link">
                <div class="card">
                    <i class="fas fa-chalkboard-teacher"></i>
                    <h3>Minhas Turmas</h3>
                    <p>Aceda à lista de alunos, registe faltas e consulte as pautas de avaliação de cada turma.</p>
                </div>
            </a>
            
            <a href="meus_horarios.php" class="card-link">
                <div class="card">
                    <i class="fas fa-calendar-alt"></i>
                    <h3>Meus Horários</h3>
                    <p>Visualize o seu calendário semanal, salas atribuídas e tempos letivos.</p>
                </div>
            </a>
        </div>
    </div>

</body>
</html>