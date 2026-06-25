<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Completar Perfil - EDULIB</title>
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
        }

        .progress-bar {
            height: 4px;
            background-color: var(--border-color);
            border-radius: 2px;
            margin-bottom: 30px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            width: 50%;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-color);
        }

        .logo span {
            color: #ffd700;
        }

        h1 {
            color: var(--text-dark);
            margin-bottom: 10px;
            text-align: center;
            font-size: 28px;
        }

        .subtitle {
            text-align: center;
            color: var(--text-light);
            margin-bottom: 30px;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.95rem;
        }

        select, input {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 0.95rem;
            transition: all 0.3s;
            font-family: inherit;
        }

        select:focus, input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .division-options {
            display: grid;
            gap: 10px;
        }

        .division-option {
            display: flex;
            align-items: center;
            padding: 15px;
            border: 2px solid var(--border-color);
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .division-option:hover {
            border-color: var(--primary-color);
            background-color: rgba(102, 126, 234, 0.05);
        }

        .division-option input[type="radio"] {
            width: auto;
            margin-right: 12px;
            cursor: pointer;
        }

        .division-option input[type="radio"]:checked {
            accent-color: var(--primary-color);
        }

        .division-option.checked {
            border-color: var(--primary-color);
            background-color: rgba(102, 126, 234, 0.1);
        }

        .division-label {
            flex: 1;
        }

        .division-label strong {
            display: block;
            color: var(--text-dark);
            margin-bottom: 3px;
        }

        .division-label small {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        .year-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }

        .year-option {
            position: relative;
        }

        .year-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .year-option label {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            border: 2px solid var(--border-color);
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 0;
        }

        .year-option input[type="radio"]:checked + label {
            border-color: var(--primary-color);
            background-color: rgba(102, 126, 234, 0.1);
            color: var(--primary-color);
            font-weight: 600;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .alert {
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .error-text {
            color: var(--danger-color);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .form-footer {
            margin-top: 20px;
            text-align: center;
            font-size: 0.9rem;
            color: var(--text-light);
        }

        .form-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .form-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="progress-bar">
            <div class="progress-fill"></div>
        </div>

        <div class="logo">EDU<span>LIB</span></div>
        <h1>Completar Perfil</h1>
        <p class="subtitle">Selecione sua divisão e ano de estudo para continuar</p>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Erro!</strong>
                <ul style="margin-bottom: 0;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.store') }}">
            @csrf

            <div class="form-group">
                <label><strong>👨‍🎓 Qual é a sua divisão?</strong></label>
                <div class="division-options">
                    @foreach ($divisions as $key => $label)
                        <div class="division-option" onclick="document.getElementById('division-{{ $loop->index }}').checked = true; this.classList.add('checked');">
                            <input 
                                type="radio" 
                                id="division-{{ $loop->index }}"
                                name="division" 
                                value="{{ $key }}"
                                {{ old('division') === $key ? 'checked' : '' }}
                                onchange="this.parentElement.classList.toggle('checked')"
                            >
                            <div class="division-label">
                                <strong>{{ $label }}</strong>
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('division')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label><strong>📅 Qual é o seu ano de estudo?</strong></label>
                <div class="year-options">
                    <div class="year-option">
                        <input 
                            type="radio" 
                            id="year1"
                            name="year_of_study" 
                            value="1"
                            {{ old('year_of_study') === '1' ? 'checked' : '' }}
                        >
                        <label for="year1">1º Ano</label>
                    </div>
                    <div class="year-option">
                        <input 
                            type="radio" 
                            id="year2"
                            name="year_of_study" 
                            value="2"
                            {{ old('year_of_study') === '2' ? 'checked' : '' }}
                        >
                        <label for="year2">2º Ano</label>
                    </div>
                </div>
                @error('year_of_study')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">✓ Completar Perfil</button>
        </form>

        <div class="form-footer">
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Fazer Logout
            </a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                @csrf
            </form>
        </div>
    </div>
</body>
</html>
