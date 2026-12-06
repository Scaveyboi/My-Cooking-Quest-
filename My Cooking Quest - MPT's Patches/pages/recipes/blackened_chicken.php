<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'blackened-chicken',

  // Dish Title & Optional Local Name
  'name'        => 'Blackened Chicken',
  'local_name'  => 'Black Chicken',

  // Country Flag & Origin Label
  'flag'        => '🇳🇬',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Nigeria',

  // Dish Summary
  'description' => 'Lean, juicy boneless chicken breasts coated in a smoky, aromatic blend of paprika, cayenne, cumin, thyme, and white pepper, seared in a piping-hot cast iron skillet and finished in the oven.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.6,
  'base_count'  => 84,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/blackened_chicken/blackened_chicken_1.jpg',
    '../../assets/blackened_chicken/blackened_chicken_2.jpg',
    '../../assets/blackened_chicken/blackened_chicken_3.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Cooking spray',
    '1/2 teaspoon paprika',
    '1/4 teaspoon cayenne pepper',
    '1/4 teaspoon ground cumin',
    '1/4 teaspoon dried thyme',
    '1/8 teaspoon onion powder',
    '1/8 teaspoon ground white pepper',
    '1/8 teaspoon salt',
    '2 skinless, boneless chicken breast halves'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Cast iron skillet',
    'Baking sheet',
    'Small mixing bowl',
    'Tongs and instant-read thermometer',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Gather all ingredients. Preheat the oven to 350 degrees F (175 degrees C). Spray a baking sheet with cooking spray.',
    'Heat a cast iron skillet over high heat until it is smoking hot, about 3 to 5 minutes.',
    'While the skillet is heating, mix paprika, cayenne, cumin, thyme, onion powder, white pepper, and salt together in a small bowl.',
    'Spray chicken breasts on both sides with cooking spray, then coat evenly with spice mixture.',
    'Place chicken in the hot pan and cook for 1 minute. Turn, and cook 1 minute on other side. Transfer chicken to the prepared baking sheet.',
    'Bake in the preheated oven until chicken is no longer pink in the center and the juices run clear, about 5 to 10 minutes. An instant-read thermometer inserted into the center should read at least 165 degrees F (74 degrees C).',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
