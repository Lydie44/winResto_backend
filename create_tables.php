<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\RestaurantTable;
use App\Models\Order;

// D'abord supprimer les commandes liées
echo "🔄 Suppression des commandes...\n";
Order::truncate();

// Ensuite vider les tables
echo "🔄 Suppression des tables...\n";
RestaurantTable::truncate();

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
echo "\n📋 Liste des tables :\n";
foreach (RestaurantTable::all() as $t) {
    echo "   Table " . $t->number . " - " . $t->status . " - " . $t->zone . "\n";
}