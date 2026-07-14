<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "=== CRÉATION DES ZONES ===\n";

// Vérifier si la table zones existe
if (!Schema::hasTable('zones')) {
    echo "❌ La table 'zones' n'existe pas. Création...\n";
    
    DB::statement('CREATE TABLE zones (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(191) NOT NULL,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL
    )');
    
    echo "✅ Table 'zones' créée !\n";
} else {
    echo "✅ Table 'zones' existe déjà.\n";
}

// Ajouter les zones
$zones = ['Salle principale', 'Terrasse', 'VIP', 'Bar', 'Mezzanine'];

foreach ($zones as $zone) {
    $existing = DB::table('zones')->where('name', $zone)->first();
    if (!$existing) {
        DB::table('zones')->insert([
            'name' => $zone,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        echo "✅ Zone ajoutée : " . $zone . "\n";
    } else {
        echo "⏭️ Zone déjà existante : " . $zone . "\n";
    }
}

echo "\n📋 Liste des zones :\n";
$allZones = DB::table('zones')->get();
foreach ($allZones as $z) {
    echo "   ID: " . $z->id . " - " . $z->name . "\n";
}

echo "\n✅ Terminé !\n";