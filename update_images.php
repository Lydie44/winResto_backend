<?php
require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\Dish;

$dishes = [
    ['name' => 'Pizza Margherita', 'photo' => 'https://images.unsplash.com/photo-1513104890138-7c749659a591?w=200'],
    ['name' => 'Pizza Pepperoni', 'photo' => 'https://images.unsplash.com/photo-1628840042765-356cda07504e?w=200'],
    ['name' => 'Burger Classique', 'photo' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?w=200'],
    ['name' => 'Double Cheeseburger', 'photo' => 'https://images.unsplash.com/photo-1606131731446-5568d87113aa?w=200'],
    ['name' => 'Salade César', 'photo' => 'https://images.unsplash.com/photo-1540420773420-3366772f4999?w=200'],
    ['name' => 'Pâtes Carbonara', 'photo' => 'https://images.unsplash.com/photo-1563379926898-05f4575a45d8?w=200'],
    ['name' => 'Steak Frites', 'photo' => 'https://images.unsplash.com/photo-1546964124-0cce460f38ef?w=200'],
    ['name' => 'Poulet Rôti', 'photo' => 'https://images.unsplash.com/photo-1562967914-608f82629710?w=200'],
    ['name' => 'Poisson Grillé', 'photo' => 'https://images.unsplash.com/photo-1519708227418-c8fd9a32b7a2?w=200'],
    ['name' => 'Sushi Mix', 'photo' => 'https://images.unsplash.com/photo-1579871494447-9811cf80d66c?w=200'],
    ['name' => 'Tacos Mexicains', 'photo' => 'https://images.unsplash.com/photo-1565299585323-38d6b0865b47?w=200'],
    ['name' => 'Frites Maison', 'photo' => 'https://images.unsplash.com/photo-1630384060421-cb20d0e0649d?w=200'],
    ['name' => 'Tiramisu', 'photo' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?w=200'],
    ['name' => 'Crêpe Nutella', 'photo' => 'https://images.unsplash.com/photo-1519676867240-f03562e64548?w=200'],
    ['name' => 'Café Gourmand', 'photo' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=200'],
];

foreach ($dishes as $dishData) {
    Dish::where('name', $dishData['name'])->update(['photo' => $dishData['photo']]);
}

echo "✅ " . count($dishes) . " plats mis à jour avec des images !\n";