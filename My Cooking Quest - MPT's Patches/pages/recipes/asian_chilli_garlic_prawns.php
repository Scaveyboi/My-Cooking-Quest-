<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'asian-chilli-garlic-prawns',

  // Dish Title & Optional Local Name
  'name'        => 'Asian Chilli Garlic Prawns (Shrimp)',
  'local_name'  => '',

  // Country Flag & Origin Label
  'flag'        => '🇹🇭',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Thailand',

  // Dish Summary
  'description' => 'Plump, golden-seared prawns tossed in a bold, sticky-sweet and spicy sauce made with Sriracha, toasted sesame oil, caramelized garlic, ginger, soy sauce, and brown sugar—ready in minutes and ideal over steamed rice.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 119,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/asian_chilli_garlic_prawns/asian_chilli_garlic_prawns_1.jpg',
    '../../assets/asian_chilli_garlic_prawns/asian_chilli_garlic_prawns_2.jpg',
    '../../assets/asian_chilli_garlic_prawns/asian_chilli_garlic_prawns_3.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    '1 lb prawns / shrimp, raw',
    '1 1/2 tbsp vegetable oil',
    '1 tsp sesame oil',
    '3 garlic cloves',
    '2 tsp ginger',
    '1 tsp chilli flakes',
    '1/2 cup (125 ml) water',
    '3 tbsp Sriracha',
    '2 tsp soy sauce',
    '3 tbsp brown sugar',
    'Garnish (optional): Sesame seeds',
    'Garnish (optional): Green onions',
    'Garnish (optional): Red chillies'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Large skillet',
    'Tongs or spatula',
    'Mixing bowl',
    'Chef knife and cutting board',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Heat oil in a large skillet over high heat. Add half the prawns and sear for about 45 seconds on each side until golden, then remove into bowl. Repeat.',
    'Remove skillet from stove to cool down slightly, turn down to medium.',
    'Return skillet to stove, heat sesame oil.',
    'Add garlic, ginger and chilli flakes. Cook until garlic turns golden.',
    'Add water, then Sriracha, soy sauce and sugar. Stir, increase heat to medium high, and let it simmer for 3 minutes or until the sauce starts to thicken to a thin syrup consistency.',
    'Return prawns into skillet and toss to coat in sauce and reheat, and cook for 1 - 2 minutes until sauce is reduced and coats the prawns nicely.',
    'Garnish with sesame seeds, fresh chilli and shallots if desired. Serve with rice to soak up the awesome sauce!',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
