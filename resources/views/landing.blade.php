<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduLib - Library Management System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        header {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
        }

        .navbar-brand {
            font-size: 1.8rem;
            font-weight: bold;
            color: #2c3e50;
        }

        .navbar-brand span {
            color: #3498db;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-secondary {
            background-color: transparent;
            color: #3498db;
            border: 2px solid #3498db;
        }

        .btn-secondary:hover {
            background-color: #3498db;
            color: white;
        }

        /* Hero Section */
        .hero {
            background-image:
                linear-gradient(rgba(28, 20, 12, 0.62), rgba(28, 20, 12, 0.62)),
                url('{{ asset('images/library-background.jpg') }}');
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
            color: white;
            padding: 6rem 2rem;
            text-align: center;
            position: relative;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .hero p {
            font-size: 1.3rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
            margin-top: 2rem;
        }

        .hero .btn {
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
        }

        .btn-light {
            background-color: white;
            color: #667eea;
        }

        .btn-light:hover {
            background-color: #f0f0f0;
        }

        /* Features Section */
        .features {
            padding: 5rem 2rem;
            background-color: #f9f9f9;
        }

        .section-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            color: #2c3e50;
            margin-bottom: 3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .feature-card {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .feature-card h3 {
            color: #2c3e50;
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .feature-card p {
            color: #7f8c8d;
            line-height: 1.8;
        }

        /* How It Works Section */
        .how-it-works {
            padding: 5rem 2rem;
            background-color: white;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .step {
            text-align: center;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background-color: #3498db;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }

        .step h3 {
            color: #2c3e50;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .step p {
            color: #7f8c8d;
        }

        /* Benefits Section */
        .benefits {
            padding: 5rem 2rem;
            background-color: #f9f9f9;
        }

        .benefits-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .benefits-text h2 {
            color: #2c3e50;
            font-size: 2.2rem;
            margin-bottom: 1.5rem;
        }

        .benefit-item {
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
        }

        .benefit-check {
            color: #27ae60;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .benefit-item p {
            color: #555;
        }

        .benefits-image {
            text-align: center;
            font-size: 5rem;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .hero .btn {
                width: 100%;
            }

            .benefits-content {
                grid-template-columns: 1fr;
            }

            .navbar {
                flex-direction: column;
                gap: 1rem;
            }
        }

        /* CTA Section */
        .cta-section {
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            color: white;
            padding: 4rem 2rem;
            text-align: center;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.1rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        .cta-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Footer */
        footer {
            background-color: #2c3e50;
            color: white;
            text-align: center;
            padding: 2rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-links {
            margin-bottom: 1rem;
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .footer-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-links a:hover {
            color: #3498db;
        }
    </style>
</head>
<body>
    <!-- Header/Navigation -->
    <header>
        <nav class="navbar">
            <div class="navbar-brand">📚 Edu<span>Lib</span></div>
            <div class="nav-buttons">
                @if(Auth::check())
                    <span style="color: #2c3e50;">{{ __('messages.welcome') }}, {{ Auth::user()->name }}</span>
                    <a href="/" class="btn btn-primary">{{ __('messages.dashboard') }}</a>
                    <form action="/logout" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary">{{ __('messages.logout') }}</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-secondary">{{ __('messages.log_in') }}</a>
                    <a href="/signup" class="btn btn-primary">{{ __('messages.register') }}</a>
                @endif
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>{{ __('messages.welcome_to_edulib') }} 📚</h1>
            <p>{{ __('messages.complete_digital_library') }}</p>
            <p style="font-size: 1.1rem; opacity: 0.9;">
                {{ __('messages.manage_search') }}
            </p>
            <div class="hero-buttons">
                @if(!Auth::check())
                    <a href="/signup" class="btn btn-light">{{ __('messages.get_started') }}</a>
                    <a href="/login" class="btn btn-primary" style="background-color: rgba(255,255,255,0.2); border: 2px solid white;">{{ __('messages.log_in') }}</a>
                @else
                    <a href="/" class="btn btn-light">{{ __('messages.go_to_dashboard') }}</a>
                @endif
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="section-container">
            <h2 class="section-title">{{ __('messages.key_features') }}</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🔍</div>
                    <h3>{{ __('messages.search_discover') }}</h3>
                    <p>{{ __('messages.search_discover_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📖</div>
                    <h3>{{ __('messages.borrow_books') }}</h3>
                    <p>{{ __('messages.borrow_books_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>{{ __('messages.rate_review') }}</h3>
                    <p>{{ __('messages.rate_review_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎯</div>
                    <h3>{{ __('messages.personalized_lists') }}</h3>
                    <p>{{ __('messages.personalized_lists_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔔</div>
                    <h3>{{ __('messages.smart_notifications') }}</h3>
                    <p>{{ __('messages.smart_notifications_desc') }}</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>{{ __('messages.reading_statistics') }}</h3>
                    <p>{{ __('messages.reading_statistics_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="how-it-works">
        <div class="section-container">
            <h2 class="section-title">{{ __('messages.how_it_works') }}</h2>
            <div class="steps-grid">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>{{ __('messages.create_account') }}</h3>
                    <p>{{ __('messages.create_account_desc') }}</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>{{ __('messages.browse_library') }}</h3>
                    <p>{{ __('messages.browse_library_desc') }}</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>{{ __('messages.manage_borrowing') }}</h3>
                    <p>{{ __('messages.manage_borrowing_desc') }}</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>{{ __('messages.share_grow') }}</h3>
                    <p>{{ __('messages.share_grow_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="benefits">
        <div class="section-container">
            <div class="benefits-content">
                <div class="benefits-text">
                    <h2>{{ __('messages.why_choose') }}</h2>
                    
                    <div class="benefit-item">
                        <div class="benefit-check">✓</div>
                        <p>{{ __('messages.easy_to_use') }}</p>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-check">✓</div>
                        <p>{{ __('messages.comprehensive_db') }}</p>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-check">✓</div>
                        <p>{{ __('messages.mobile_friendly') }}</p>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-check">✓</div>
                        <p>{{ __('messages.community_driven') }}</p>
                    </div>

                    <div class="benefit-item">
                        <div class="benefit-check">✓</div>
                        <p>{{ __('messages.completely_free') }}</p>
                    </div>
                </div>
                <div class="benefits-image">
                    📚💻📱
                </div>
            </div>
        </div>
    </section>

    <!-- Resources Section -->
    <section class="features">
        <div class="section-container">
            <h2 class="section-title">Nos Ressources</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📚</div>
                    <h3>Bibliothèque de Livres</h3>
                    <p>Accédez à notre collection de livres spécialisés dans le développement informatique, la gestion d'entreprise et les métiers de santé.</p>
                    <a href="{{ route('books.index') }}" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Parcourir les livres</a>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎓</div>
                    <h3>Catalogue de Cours</h3>
                    <p>Apprenez auprès de professionnels expérimentés avec nos cours en ligne couvrant les trois domaines professionnels clés.</p>
                    <a href="{{ route('courses.index') }}" class="btn btn-primary" style="margin-top: 1rem; display: inline-block;">Parcourir les cours</a>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="section-container">
            <h2>{{ __('messages.ready_to_start') }}</h2>
            <p>{{ __('messages.join_thousands') }}</p>
            <div class="cta-buttons">
                @if(!Auth::check())
                    <a href="/signup" class="btn btn-light">{{ __('messages.create_free_account') }}</a>
                    <a href="/login" class="btn btn-secondary" style="border-color: white; color: white;">{{ __('messages.already_member') }}</a>
                @else
                    <a href="/" class="btn btn-light">{{ __('messages.go_to_dashboard') }}</a>
                @endif
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-links">
                <a href="#">{{ __('messages.about_us') }}</a>
                <a href="#">{{ __('messages.privacy_policy') }}</a>
                <a href="#">{{ __('messages.terms_of_service') }}</a>
                <a href="#">{{ __('messages.contact') }}</a>
                <a href="#">{{ __('messages.faq') }}</a>
            </div>
            <p>&copy; 2026 EduLib - {{ __('messages.library_management_system') }}. {{ __('messages.all_rights_reserved') }}</p>
        </div>
    </footer>
</body>
</html>
