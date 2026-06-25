<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduLib')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <nav class="bg-gray-800 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold">EduLib</a>
            <div class="space-x-4">
                <a href="{{ route('admin.users.index') }}" class="hover:text-gray-300">Utilisateurs</a>
                @auth
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="hover:text-gray-300">Déconnexion</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gray-300">Connexion</a>
                    <a href="{{ route('register') }}" class="hover:text-gray-300">Inscription</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center p-4 mt-8">
        <p>&copy; 2026 EduLib. All rights reserved.</p>
    </footer>
</body>
</html>
