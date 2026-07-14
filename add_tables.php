<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;

echo "=== AJOUT DES TABLES ===\n";

// Désactiver les contraintes
DB::statement('SET FOREIGN_KEY_CHECKS=0');

// Vider les tables
RestaurantTable::truncate();

// Réactiver les contraintes
DB::statement('SET FOREIGN_KEY_CHECKS=1');

// Récupérer les IDs des zones
$salleId = DB::table('zones')->where('name', 'Salle principale')->value('id');
$terrasseId = DB::table('zones')->where('name', 'Terrasse')->value('id');
$vipId = DB::table('zones')->where('name', 'VIP')->value('id');

if (!$salleId || !$terrasseId || !$vipId) {
    echo "❌ Erreur: Zones non trouvées !\n";
    echo "Vérifie que les zones existent dans la base.\n";
    exit;
}

echo "✅ IDs trouvés: Salle=$salleId, Terrasse=$terrasseId, VIP=$vipId\n";

// Créer les tables
$tables = [
    ['zone_id' => $salleId, 'name' => '1', 'seats' => 4, 'status' => 'available'],
    ['zone_id' => $salleId, 'name' => '2', 'seats' => 4, 'status' => 'available'],
    ['zone_id' => $salleId, 'name' => '3', 'seats' => 6, 'status' => 'occupied'],
    ['zone_id' => $terrasseId, 'name' => '4', 'seats' => 4, 'status' => 'available'],
    ['zone_id' => $terrasseId, 'name' => '5', 'seats' => 4, 'status' => 'available'],
    ['zone_id' => $terrasseId, 'name' => '6', 'seats' => 6, 'status' => 'occupied'],
    ['zone_id' => $vipId, 'name' => '7', 'seats' => 8, 'status' => 'reserved'],
    ['zone_id' => $vipId, 'name' => '8', 'seats' => 4, 'status' => 'available'],
    ['zone_id' => $salleId, 'name' => '9', 'seats' => 2, 'status' => 'available'],
    ['zone_id' => $salleId, 'name' => '10', 'seats' => 4, 'status' => 'maintenance'],
];

foreach ($tables as $table) {
    RestaurantTable::create($table);
    echo "✅ Table " . $table['name'] . " créée\n";
}

echo "\n✅ " . RestaurantTable::count() . " tables créées !\n";
echo "\n📋 Liste des tables :\n";
foreach (RestaurantTable::with('zone')->get() as $t) {
    echo "   Table " . $t->name . " - " . $t->status . " - Zone: " . ($t->zone ? $t->zone->name : 'N/A') . " - " . $t->seats . " places\n";
}

echo "\n✅ Terminé !\n";