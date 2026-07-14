<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\RestaurantTable;
use Illuminate\Support\Facades\DB;

// Désactiver temporairement les contraintes de clé étrangère
DB::statement('SET FOREIGN_KEY_CHECKS=0');

// Supprimer les tables existantes
RestaurantTable::truncate();

// Réactiver les contraintes
DB::statement('SET FOREIGN_KEY_CHECKS=1');

// Créer les tables
$tables = [
    ['number' => '1', 'status' => 'available', 'zone' => 'Salle principale', 'capacity' => 4],
    ['number' => '2', 'status' => 'available', 'zone' => 'Salle principale', 'capacity' => 4],
    ['number' => '3', 'status' => 'occupied', 'zone' => 'Salle principale', 'capacity' => 6],
    ['number' => '4', 'status' => 'available', 'zone' => 'Terrasse', 'capacity' => 4],
    ['number' => '5', 'status' => 'available', 'zone' => 'Terrasse', 'capacity' => 4],
    ['number' => '6', 'status' => 'occupied', 'zone' => 'Terrasse', 'capacity' => 6],
    ['number' => '7', 'status' => 'reserved', 'zone' => 'VIP', 'capacity' => 8],
    ['number' => '8', 'status' => 'available', 'zone' => 'VIP', 'capacity' => 4],
    ['number' => '9', 'status' => 'available', 'zone' => 'Salle principale', 'capacity' => 2],
    ['number' => '10', 'status' => 'maintenance', 'zone' => 'Salle principale', 'capacity' => 4],
];

foreach ($tables as $table) {
    RestaurantTable::create($table);
}

echo "✅ " . RestaurantTable::count() . " tables créées !\n";