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
            padding: 80px 5% 40px; /* Aumentado o padding superior para descer o conteúdo */
            max-width: 1200px;
            margin: 0 auto;
        }

        .welcome-section {
            margin-bottom: 60px; /* Espaço generoso antes dos cards */
        }

        .welcome-section h1 {
            color: var(--cor-primaria);
            font-size: 3rem;
            margin-bottom: 10px;
        }

        .welcome-section p {
            opacity: 0.7;
            font-size: 1.1rem;
        }

        /* GRID DE CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .card {
            background: var(--cor-branco);
            padding: 40px;
            border-radius: 15px;
            box-shadow: var(--sombra);
            transition: var(--transicao);
            text-align: center;
            border-top: 4px solid var(--cor-destaque);
            cursor: pointer;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card i {
            font-size: 3rem;
            color: var(--cor-destaque);
            margin-bottom: 20px;
            background: #f0f7ff;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            display: inline-block;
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

        @media (max-width: 768px) {
            .welcome-section h1 { font-size: 2.2rem; }
            .main-content { padding-top: 40px; }
        }
    </style>
</head>
<body>

    <header class="top-bar">
        <div class="logo">ESCOLA +</div>
        <a href="logout.php" class="btn-sair">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </header>

    <div class="main-content">
        <div id="resumo" class="content-section active">
            <div class="welcome-section">
                <h1>Bem-vindo,</h1>
                <p>Visão geral do sistema de gestão escolar.</p>
            </div>
            
            <div class="stats-grid">
                <div class="card">
                    <i class="fas fa-user-circle"></i>
                    <h3>Meus Dados</h3>
                    <p>Visualize e edite suas informações pessoais de perfil.</p>
                </div>
                
                <div class="card">
                    <i class="fa-solid fa-check-double"></i>
                    <h3>Marcar Presença</h3>
                    <p>Faça o controle diário de presença dos seus alunos de forma rápida.</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>