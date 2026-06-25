<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificar Email - EDULIB</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary-color: #667eea;
            --secondary-color: #764ba2;
            --dark-bg: #1a1a2e;
            --text-dark: #2d3436;
            --text-light: #636e72;
            --border-color: #dfe6e9;
            --success-color: #00b894;
            --danger-color: #d63031;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 500px;
            padding: 40px;
            text-align: center;
        }

        .icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        h1 {
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 28px;
        }

        .subtitle {
            color: var(--text-light);
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 0.95rem;
            text-align: left;
        }

        .alert-info {
            background-color: #d1ecf1;
            color: #0c5460;
            border: 1px solid #bee5eb;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-warning {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            flex-direction: column;
        }

        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.95rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-secondary {
            background-color: var(--border-color);
            color: var(--text-dark);
        }

        .btn-secondary:hover {
            background-color: #ccc;
        }

        .resend-form {
            margin-top: 20px;
        }

        .divider {
            margin: 20px 0;
            color: var(--text-light);
        }

        .email-address {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin: 15px 0;
            font-weight: 500;
            color: var(--primary-color);
        }

        .steps {
            text-align: left;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .steps h3 {
            color: var(--text-dark);
            margin-bottom: 10px;
            font-size: 0.95rem;
        }

        .steps ol {
            margin-left: 20px;
            color: var(--text-light);
            line-height: 1.8;
        }

        .steps li {
            margin-bottom: 8px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="icon">✉️</div>
        <h1>Verificar Email</h1>
        <p class="subtitle">
            Por favor, verifique seu email para ativar sua conta
        </p>

        <div class="alert alert-info">
            <strong>Email enviado!</strong> Verifique sua caixa de entrada para um link de confirmação.
        </div>

        <div class="email-address">
            {{ auth()->user()->email }}
        </div>

        <div class="steps">
            <h3>📋 O que fazer agora:</h3>
            <ol>
                <li>Abra seu email</li>
                <li>Procure por um email da EDULIB</li>
                <li>Clique no link de verificação</li>
                <li>Você será redirecionado para o dashboard</li>
            </ol>
        </div>

        <div class="alert alert-warning">
            <strong>Não recebeu o email?</strong> Verifique sua pasta de spam ou resend o código abaixo.
        </div>

        <div class="btn-group">
            <form method="POST" action="{{ route('verification.resend') }}" class="resend-form">
                @csrf
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    ✓ Reenviar Código de Verificação
                </button>
            </form>

            <a href="{{ route('logout') }}" class="btn btn-secondary" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                ← Fazer Logout
            </a>

            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                @csrf
            </form>
        </div>

        <div class="divider">
            <small style="color: var(--text-light);">
                Já verificou seu email? <a href="{{ route('dashboard') }}" style="color: var(--primary-color); text-decoration: none;">Ir para Dashboard</a>
            </small>
        </div>
    </div>
</body>
</html>
