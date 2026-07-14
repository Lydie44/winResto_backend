<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$email = 'garde@gmail.com';
$newPassword = 'password123';

$user = User::where('email', $email)->first();

if ($user) {
    $user->password = bcrypt($newPassword);
    $user->save();
    echo "✅ Mot de passe réinitialisé avec succès !\n";
    echo "📧 Email : " . $email . "\n";
    echo "🔑 Nouveau mot de passe : " . $newPassword . "\n";
} else {
    echo "❌ Utilisateur non trouvé : " . $email . "\n";
    echo "📋 Liste des utilisateurs disponibles :\n";
    $users = User::all();
    foreach ($users as $u) {
        echo "   - " . $u->email . "\n";
    }
}