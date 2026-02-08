<?php
session_start();
require_once '../config/db.php';

$error = ""; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']); // Trim para evitar espaços acidentais
    $senha = $_POST['senha'];

    // Mapeamento de tabelas e seus respectivos destinos
    $tabelas = [
        'administrador' => '../views/dashboard_admin.php',
        'formador'      => '../views/dashboard_formador.php',
        'formando'      => '../views/dashboard_formando.php'
    ];

    $usuario_encontrado = false;

    foreach ($tabelas as $tabela => $destino) {
        // Busca o usuário na tabela atual
        $stmt = $mysqli->prepare("SELECT email, senha FROM $tabela WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verifica a senha (suporta hash e texto simples para testes iniciais)
            if (password_verify($senha, $user['senha']) || $senha === $user['senha']) {
                $_SESSION['email'] = $user['email'];
                $_SESSION['tipo_usuario'] = $tabela;
                
                header("Location: " . $destino);
                exit;
            } else {
                $error = "Palavra-passe incorreta!";
            }
            $usuario_encontrado = true;
            break; 
        }
        $stmt->close(); // Fecha o statement para a próxima iteração
    }

    if (!$usuario_encontrado && empty($error)) {
        $error = "Utilizador não encontrado!";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ESCOLA +</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #3498db;
            --bg-color: #f4f7f6;
            --white: #ffffff;
            --error-color: #e74c3c;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }

        body {
            background: linear-gradient(135deg, var(--primary-color) 0%, #1a252f 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            background: var(--white);
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
            width: 100%;
            max-width: 400px;
            text-align: center;
            transition: 0.3s;
        }

        header {
            font-size: 28px;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 10px;
            letter-spacing: -1px;
        }

        header span { color: var(--accent-color); }

        .subtitle {
            font-size: 14px;
            color: #7f8c8d;
            margin-bottom: 30px;
            display: block;
        }

        .erro-msg {
            color: var(--white);
            background: var(--error-color);
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        form { display: flex; flex-direction: column; gap: 15px; }

        .input-group {
            position: relative;
            text-align: left;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #bdc3c7;
            transition: 0.3s;
        }

        input {
            width: 100%;
            padding: 14px 15px 14px 45px;
            border: 2px solid #ecf0f1;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        input:focus { 
            border-color: var(--accent-color);
            box-shadow: 0 0 0 4px rgba(52, 152, 219, 0.1);
        }

        input:focus + i { color: var(--accent-color); }

        button {
            background: var(--accent-color);
            color: white;
            padding: 15px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        button:hover { 
            background: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }

        .footer-link {
            margin-top: 30px;
            font-size: 12px;
            color: #95a5a6;
            border-top: 1px solid #eee;
            padding-top: 20px;
        }
    </style>
</head>
<body>

    <div class="login-container">
        <header>S.M.P.<span>B.F</span></header>
        <span class="subtitle">Sistema de Gestão de Presenças</span>

        <?php if ($error): ?>
            <div class="erro-msg">
                <i class="fas fa-exclamation-triangle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST">
            <div class="input-group">
                <input type="email" name="email" placeholder="E-mail de acesso" required>
                <i class="fas fa-envelope"></i>
            </div>
            
            <div class="input-group">
                <input type="password" name="senha" placeholder="Palavra-passe" required>
                <i class="fas fa-lock"></i>
            </div>

            <button type="submit">
                Entrar no Sistema <i class="fas fa-arrow-right"></i>
            </button>
        </form>

        <div class="footer-link">
            &copy; <?php echo date('Y'); ?> <strong>ESCOLA +</strong><br>
            Todos os direitos reservados.
        </div>
    </div>

</body>
</html>