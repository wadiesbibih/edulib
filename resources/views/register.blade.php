<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - EDULIB</title>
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

        .register-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 450px;
            padding: 40px;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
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
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--text-dark);
            font-weight: 500;
            font-size: 0.95rem;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid var(--border-color);
            border-radius: 5px;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 500px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }

        .btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .error-messages {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #f5c6cb;
            font-size: 0.9rem;
        }

        .error-messages ul {
            list-style: none;
        }

        .error-messages li {
            margin-bottom: 5px;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #c3e6cb;
            font-size: 0.9rem;
        }

        .field-error {
            color: var(--danger-color);
            font-size: 0.85rem;
            margin-top: 5px;
        }

        .footer-links {
            margin-top: 20px;
            text-align: center;
            font-size: 0.9rem;
        }

        .footer-links a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s;
            margin: 0 5px;
        }

        .footer-links a:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-bottom: 20px;
        }

        .back-home a {
            color: var(--text-light);
            text-decoration: none;
            transition: color 0.3s;
            font-size: 0.9rem;
        }

        .back-home a:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="back-home">
            <a href="/">← Voltar para Home</a>
        </div>

        <div class="logo">EDU<span>LIB</span></div>
        <h1>Criar Conta</h1>
        <p class="subtitle">Junte-se à nossa comunidade de aprendizagem</p>

        @if ($errors->any())
            <div class="error-messages">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email" 
                    value="{{ old('email') }}"
                    required
                    placeholder="seu@email.com">
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Senha</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password" 
                    required
                    placeholder="Mínimo 8 caracteres">
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirmar Senha</label>
                <input 
                    type="password" 
                    name="password_confirmation" 
                    id="password_confirmation" 
                    required
                    placeholder="Confirme sua senha">
                @error('password_confirmation')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="division">Divisão</label>
                    <select name="division" id="division" required>
                        <option value="">Selecione...</option>
                        <option value="Informática" {{ old('division') === 'Informática' ? 'selected' : '' }}>Informática</option>
                        <option value="Educação" {{ old('division') === 'Educação' ? 'selected' : '' }}>Educação</option>
                        <option value="Ciências" {{ old('division') === 'Ciências' ? 'selected' : '' }}>Ciências</option>
                        <option value="Humanas" {{ old('division') === 'Humanas' ? 'selected' : '' }}>Humanas</option>
                        <option value="Tecnologia" {{ old('division') === 'Tecnologia' ? 'selected' : '' }}>Tecnologia</option>
                    </select>
                    @error('division')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="study_year">Ano de Estudo</label>
                    <select name="study_year" id="study_year" required>
                        <option value="">Selecione...</option>
                        <option value="1º Ano" {{ old('study_year') === '1º Ano' ? 'selected' : '' }}>1º Ano</option>
                        <option value="2º Ano" {{ old('study_year') === '2º Ano' ? 'selected' : '' }}>2º Ano</option>
                        <option value="3º Ano" {{ old('study_year') === '3º Ano' ? 'selected' : '' }}>3º Ano</option>
                        <option value="4º Ano" {{ old('study_year') === '4º Ano' ? 'selected' : '' }}>4º Ano</option>
                        <option value="Outro" {{ old('study_year') === 'Outro' ? 'selected' : '' }}>Outro</option>
                    </select>
                    @error('study_year')
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn">Registrar</button>
        </form>

        <div class="footer-links">
            <p>Já tem conta? <a href="{{ route('login') }}">Faça login aqui</a></p>
        </div>
    </div>
</body>
</html>
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
        
        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
        
        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        
        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Inscription Stagiaire</h1>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Erreurs d'inscription :</strong>
                <ul style="margin-top: 8px; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        
        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    value="{{ old('email') }}"
                    required 
                    placeholder="votre.email@example.com"
                >
                @error('email')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="division">Division</label>
                <select id="division" name="division" required>
                    <option value="">-- Sélectionnez votre division --</option>
                    <option value="Développement informatique" {{ old('division') === 'Développement informatique' ? 'selected' : '' }}>Développement informatique</option>
                    <option value="Gestion d'entreprise" {{ old('division') === 'Gestion d\'entreprise' ? 'selected' : '' }}>Gestion d'entreprise</option>
                    <option value="Métiers de santés" {{ old('division') === 'Métiers de santés' ? 'selected' : '' }}>Métiers de santés</option>
                </select>
                @error('division')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="study_year">Année d'étude</label>
                <select id="study_year" name="study_year" required>
                    <option value="">-- Sélectionnez votre année --</option>
                    <option value="1ère année" {{ old('study_year') === '1ère année' ? 'selected' : '' }}>1ère année</option>
                    <option value="2ème année" {{ old('study_year') === '2ème année' ? 'selected' : '' }}>2ème année</option>
                    <option value="3ème année" {{ old('study_year') === '3ème année' ? 'selected' : '' }}>3ème année</option>
                </select>
                @error('study_year')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    required 
                    placeholder="Minimum 8 caractères"
                >
                @error('password')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input 
                    type="password" 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    required 
                    placeholder="Confirmez votre mot de passe"
                >
            </div>
            
            <button type="submit">S'inscrire</button>
        </form>
        
        <div class="login-link">
            Vous avez déjà un compte ? <a href="{{ route('login') }}">Se connecter</a>
        </div>
    </div>
</body>
</html>
