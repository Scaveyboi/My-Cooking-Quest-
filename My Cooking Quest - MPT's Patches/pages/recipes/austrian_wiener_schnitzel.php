<?php
// ============================================================
// EDIT ONLY THE VALUES INSIDE $recipe_data BELOW.
// Keep the keys ('slug', 'name', 'images', etc.) intact so the
// layout template never breaks.
// ============================================================

$recipe_data = [
  // Unique ID for saving this recipe's comments (no spaces)
  'slug'        => 'austrian-wiener-schnitzel',

  // Dish Title & Optional Local Name
  'name'        => 'Austrian Wiener Schnitzel',
  'local_name'  => 'Wiener Schnitzel',

  // Country Flag & Origin Label
  'flag'        => '🇦🇹',     //https://www.alt-codes.net/flags get it here
  'origin'      => 'Austria',

  // Dish Summary
  'description' => 'Thinly pounded cutlets coated in crisp, golden panko breadcrumbs and shallow-fried to crunchy perfection—an iconic Austrian comfort dish best served hot with fresh lemon wedges.',

  // Starting Rating & Vote Count (new user comments automatically update this!)
  'base_rating' => 4.8,
  'base_count'  => 112,

  // Gallery Pictures (first image loads as the big selected picture)
  'images'      => [
    '../../assets/austrian_wiener_schnitzel/austrian_wiener_schnitzel_1.jpg',
    '../../assets/austrian_wiener_schnitzel/austrian_wiener_schnitzel_2.jpg',
    '../../assets/austrian_wiener_schnitzel/austrian_wiener_schnitzel_3.jpg',
  ],

  // Ingredients Checklist
  'ingredients' => [
    'Choose ONE: 600g / 1.2 lb boneless pork (4 steaks/chops), large chicken breasts (2 pieces), veal/beef steaks (4 pieces), or turkey breast cutlets (4 pieces)',
    'Salt and pepper',
    '3/4 cup flour',
    '2 eggs',
    '1 1/2 cups panko breadcrumbs',
    'Oil for frying (canola, vegetable)',
    'Lemon wedges, for serving'

  ],

  // Equipment Checklist
  'equipment'   => [
    'Rolling pin or meat mallet',
    'Baking paper or cling wrap',
    '3 shallow breading dishes or trays',
    'Heavy-based deep skillet',
    'Tongs and paper towels',
  ],

  // Cooking Steps (optional - delete or leave [] if you only want ingredients/equipment)
  'steps'       => [
    'Chicken breast prep (if using): cut in half horizontally to create two steaks. Place the protein of choice on a work surface and cover with a sheet of baking paper or cling wrap.',
    'Use a rolling pin to pound to even thickness about 0.8 cm / 1/3" thick (don\'t pound too thin, hard to handle / might tear).',
    'Sprinkle both sides of meat with salt and pepper.',
    'Place flour in one dish, panko in another, and whisk eggs in a bowl.',
    'Coat meat in flour, shake off excess. Dip into egg, shake off excess. Press into breadcrumbs, and turn, pressing to adhere, then transfer to plate. Repeat.',
    'Heat 1.5 cm / 3/5" oil in a heavy based deep skillet over medium high heat. Dip the end of a schnitzel in to check if the oil is hot enough - it should sizzle straight away.',
    'Carefully place 2 schnitzels in the oil and cook for 3 minutes until deep golden, turn then cook the other side for 3 minutes.',
    'Transfer to a paper towel lined plate to drain excess oil. Repeat with remaining schnitzel and serve with lemon wedges.',
  ],
];

// Loads the shared page layout without risking accidental HTML edits
require_once __DIR__ . '/../../includes/recipe_template.php';
