<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;

echo "=== Vérification des utilisateurs admin ===\n\n";

// Compter tous les utilisateurs
$totalUsers = User::count();
echo "Total utilisateurs: $totalUsers\n";

// Compter les admins
$adminCount = User::where('role', 'admin')->count();
echo "Utilisateurs avec rôle 'admin': $adminCount\n\n";

// Lister tous les utilisateurs avec leurs rôles
if ($totalUsers > 0) {
    echo "=== Liste des utilisateurs ===\n";
    $users = User::all(['id', 'name', 'email', 'role', 'created_at']);
    
    foreach ($users as $user) {
        echo "ID: {$user->id} | Nom: {$user->name} | Email: {$user->email} | Rôle: {$user->role} | Créé le: {$user->created_at}\n";
    }
} else {
    echo "Aucun utilisateur dans la base de données.\n";
}

echo "\n=== Routes admin disponibles ===\n";
echo "URL: http://127.0.0.1:8000/admin\n";
echo "URL: http://127.0.0.1:8000/admin/dashboard\n\n";

echo "=== Pour créer un admin ===\n";
echo "1. Connectez-vous avec un compte existant\n";
echo "2. Mettez à jour le rôle manuellement dans la base de données:\n";
echo "   UPDATE users SET role = 'admin' WHERE email = 'votre_email@example.com';\n";