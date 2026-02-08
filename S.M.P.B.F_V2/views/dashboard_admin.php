<?php 
session_start();
require_once '../config/db.php';

// 1. Proteção de Acesso
if (!isset($_SESSION['email'])) {
    header("Location: ../index.php"); 
    exit;
}

$email = $_SESSION['email'];

// 2. Buscar estatísticas reais do banco de dados
// Total de Formadores
$resFormadores = $mysqli->query("SELECT COUNT(*) as total FROM formador");
$totalFormadores = $resFormadores ? $resFormadores->fetch_assoc()['total'] : 0;

// Total de Turmas
$resTurmas = $mysqli->query("SELECT COUNT(*) as total FROM turma"); 
$totalTurmas = $resTurmas ? $resTurmas->fetch_assoc()['total'] : 0;

// Total de Formandos
$resFormandos = $mysqli->query("SELECT COUNT(*) as total FROM formando"); 
$totalFormandos = $resFormandos ? $resFormandos->fetch_assoc()['total'] : 0;
?>
<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - ESCOLA +</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
    :root {
        --primary-color: #2c3e50;
        --accent-color: #3498db;
        --success-color: #27ae60;
        --warning-color: #f1c40f;
        --bg-color: #f4f7f6;
        --text-color: #333;
        --white: #ffffff;
        --danger-color: #e74c3c;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Poppins', sans-serif;
        background-color: var(--bg-color);
        color: var(--text-color);
        line-height: 1.6;
    }

    /* Top Bar */
    .top-bar {
        background-color: var(--primary-color);
        color: var(--white);
        padding: 1rem 5%;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: fixed;
        width: 100%;
        top: 0;
        z-index: 1000;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .logo {
        font-size: 1.5rem;
        font-weight: 600;
        letter-spacing: 1px;
    }

    .btn-sair {
        background: var(--danger-color);
        color: white;
        text-decoration: none;
        padding: 8px 20px;
        border-radius: 5px;
        font-size: 0.9rem;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .btn-sair:hover {
        background: #c0392b;
        transform: scale(1.05);
    }

    /* Main Content */
    .main-content {
        margin-top: 80px;
        padding: 40px 5%;
        max-width: 1400px;
        margin-left: auto;
        margin-right: auto;
    }

    .welcome-text h1 {
        font-size: 2rem;
        color: var(--primary-color);
    }

    .user-span {
        color: var(--accent-color);
        text-decoration: underline;
    }

    /* Grid de Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 30px;
    }

    .card {
        background: var(--white);
        padding: 30px;
        border-radius: 12px;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s ease;
        border-top: 5px solid var(--accent-color);
        box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .card:hover {
        transform: translateY(-10px);
        box-shadow: 0 12px 25px rgba(0,0,0,0.1);
    }

    /* Cores das Bordas dos Cards */
    .card.formadores { border-top-color: var(--warning-color); }
    .card.turmas { border-top-color: var(--accent-color); }
    .card.formandos { border-top-color: var(--primary-color); }
    .card.horarios { border-top-color: var(--success-color); }

    .card i {
        font-size: 2.5rem;
        color: var(--primary-color);
        margin-bottom: 15px;
        transition: 0.3s;
    }

    .card:hover i {
        color: var(--accent-color);
    }

    .count {
        font-size: 2.2rem;
        font-weight: 600;
        display: block;
        margin: 5px 0;
        color: var(--text-color);
    }

    .card h3 {
        margin-bottom: 10px;
        font-size: 1.3rem;
        color: var(--primary-color);
    }

    .card p {
        font-size: 0.85rem;
        color: #777;
    }

    @media (max-width: 768px) {
        .stats-grid { grid-template-columns: 1fr; }
    }
</style>
</head>
<body>

    <header class="top-bar">
        <div class="logo"><i class="fas fa-graduation-cap"></i> S.M.P.B.F</div>
        <a href="../../controller/AuthController.php?action=logout" class="btn-sair">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </header>

    <div class="main-content">
        <div class="welcome-text">
            <h1>Bem-vindo, <span class="user-span"><?= htmlspecialchars($email) ?></span></h1>
            <p style="opacity: 0.7; font-size: 1.1rem;">Painel Administrativo Escola +</p>
        </div>

        <div class="stats-grid">
            <a href="tabela_formando.php" class="card formandos">
                <i class="fas fa-user-graduate"></i>
                <h3>Formandos</h3>
                <span class="count"><?= $totalFormandos ?></span>
                <p>Gerencie as matrículas e perfis académicos dos alunos.</p>
            </a>

            <a href="tabela_formadores.php" class="card formadores">
                <i class="fas fa-chalkboard-teacher"></i>
                <h3>Formadores</h3>
                <span class="count"><?= $totalFormadores ?></span>
                <p>Administre a lista de docentes e seus acessos ao sistema.</p>
            </a>

            <a href="tabela_turma.php" class="card turmas">
                <i class="fas fa-users"></i>
                <h3>Turmas</h3>
                <span class="count"><?= $totalTurmas ?></span>
                <p>Organização de turmas e gestão de horários escolares.</p>
            </a>

            <a href="#" class="card horarios">
    <i class="fas fa-clipboard-check"></i>
    <h3>Auditoria</h3>
    <span class="count">
        <i class="fas fa-history" style="font-size: 1.8rem;"></i>
    </span>
    <p>Monitoramento e conferência de registros e processos.</p>
</a>

            
        </div>
    </div>
</body>
</html>