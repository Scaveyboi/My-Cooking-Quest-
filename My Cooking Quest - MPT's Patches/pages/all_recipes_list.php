<?php
$filter_sections = [
  'Main' => [
    'chicken' => 'Chicken',
    'beef'     => 'Beef',
    'lamb'    => 'Lamb',
    'turkey'   => 'Turkey',
    'pork'     => 'Pork',
    'fish'     => 'Fish',
    'shrimp/prawns'  => 'Shrimp/Prawns',
    'salad'    => 'Salad'
  ],
        [
    'quick' => 'Quick',
    'one-pot' => 'One-Pot',
    'stewy slow-cooked' => 'Stewy/Slow-Cooked',
    'slow cooker' => 'Slow Cooker',
    'BBQ' => 'BBQ',
    'vegetarian' => 'Vegetarian',
    'halal' => 'Halal',
    'kosher' => 'Kosher',
  ],
    'Cuisines' => [
    // Local & Asian
    'filipino' => 'Filipino',
    'chinese' => 'Chinese',
    'japanese' => 'Japanese',
    'korean' => 'Korean',
    'thai' => 'Thai',
    'vietnamese' => 'Vietnamese',
    'malaysian' => 'Malaysian',
    'indonesian' => 'Indonesian',
    'singaporean' => 'Singaporean',
    'indian' => 'Indian',

    // European
    'italian' => 'Italian',
    'french' => 'French',
    'spanish' => 'Spanish',
    'greek' => 'Greek',
    'british' => 'British',
    'german' => 'German',

    // Americas
    'american' => 'American',
    'mexican' => 'Mexican',
    'tex-mex' => 'Tex-Mex',
    'peruvian' => 'Peruvian',
    'brazilian' => 'Brazilian',
    'jamaican' => 'Jamaican',
    'cuban' => 'Cuban',

    // Middle Eastern & African
    'lebanese' => 'Lebanese',
    'turkish' => 'Turkish',
    'persian' => 'Persian',
    'moroccan' => 'Moroccan',
    'ethiopian' => 'Ethiopian',

    // Catch-Alls
    'mediterranean' => 'Mediterranean',
    'fusion' => 'Fusion',
    ],
   ];
      // Grid layout recipes
  $recipes = [
  [
    'title' => 'Garlic Butter Chicken',
    'image' => '../assets/sample_dish.jpg',
    'link' => 'recipes/garlic_butter_chicken.php',
    'tags'  => [
      'chicken',
      'one-pot',
      'quick',
      'filipino',
      'budget',
      'garlic',
      'dinner'
      ],
  ],
  [
    'title' => 'Classic Pancakes',
    'image' => '../assets/sample_dish.jpg',
    'link' => 'recipes/classic_pancakes.php',
    'tags'  => ['breakfast', 'quick', 'sweet', 'budget'],
  ],
  [
    'title' => 'Creamy Garlic Pasta',
    'image' => '../assets/sample_dish.jpg',
    'link' => 'recipes/creamy_garlic_pasta.php',
    'tags'  => ['pasta', 'vegetarian', 'quick', 'italian', 'one-pot', 'creamy'],
  ],
    [
    'title' => 'Chicken Cassoulet – French Chicken & Bean Casserole',
    'image' => '../assets/sample_dish.jpg',
    'link' => 'recipes/creamy_garlic_pasta.php',
    'tags'  => ['pasta', 'vegetarian', 'quick', 'french', 'one-pot', 'creamy'],
  ],
    [
    'title' => 'Creamy Garlic Pasta',
    'image' => '../assets/sample_dish.jpg',
    'link' => 'recipes/creamy_garlic_pasta.php',
    'tags'  => ['pasta', 'vegetarian', 'quick', 'italian', 'one-pot', 'creamy'],
  ],
    [
    'title' => 'Creamy Garlic Pasta',
    'image' => '../assets/sample_dish.jpg',
    'link' => 'recipes/creamy_garlic_pasta.php',
    'tags'  => ['pasta', 'vegetarian', 'quick', 'italian', 'one-pot', 'creamy'],
  ],
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Cooking Quest</title>
  <link rel="stylesheet" href="../style/index.css?v=<?= time() ?>">
</head>

<body>
  
  <!-- Main-Header -->
  <header>
    <img src="../assets/logo.png" alt="My Cooking Quest Logo">
    <a href="index.php" class="logo">My Cooking Quest</a>

    <!-- Account Avatar + Dropdown -->
    <div class="account-menu">
      
      <button type="button" class="account-btn" id="accountBtn" aria-expanded="false">
        <img src="../assets/user_account_logo.png" alt="Profile" class="profile-picture">
        <span class="dropdown-badge">▾</span>
      </button>

      <!-- Blank Dropdown Panel (Ready for Settings, Profile, Logout, etc.) -->
      <div class="account-dropdown" id="accountDropdown">
        <!-- Leave blank for now, or drop menu links in here later -->
      </div>
    </div>
  </header>

  <!-- Sticky Sub-Header -->
  <div class="sub-header">
    <a href="index.php">🏠︎ Home</a>
    <a href="all_recipes_list.php">☰ Recipes</a>
    <a href="favorites.php">❤︎ Favorites</a>
    <a href="about_us.php">𝓲 About Us</a>
  </div>

  <section class="intro">
    <p class="tagline">An Interactive Website for accessible delicacies</p>
    <h1 class="h1">My Cooking Quest</h1>
    
  </section>

        <!-- Main Content Area (Sidebar + Recipe Grid) -->
  <div class="content-layout">
    
    <!-- Filter Sidebar -->
    <aside class="filter">
      <h2 class="filter-title">Filter Recipes</h2>

      <!-- Search Bar -->
      <div class="filter-group">
        <label for="recipeSearch" class="filter-label">Search</label>
        <input 
          type="text" 
          id="recipeSearch" 
          class="filter-search" 
          placeholder="Search recipes..."
        >
      </div>

      <!-- Dynamic Filter Sections (Loops through $filter_sections) -->
  <?php foreach ($filter_sections as $section_title => $tags): ?>
    <div class="filter-group">

      <?php if (is_string($section_title)): ?>
        <p class="filter-label"><?= htmlspecialchars($section_title) ?></p>
      <?php endif; ?>

      <?php foreach ($tags as $value => $label): ?>
        <label class="tag-option">
          <input type="checkbox" class="tag-checkbox" value="<?= htmlspecialchars($value) ?>">
          <span><?= htmlspecialchars($label) ?></span>
        </label>
      <?php endforeach; ?>

    </div>
  <?php endforeach; ?>

      <!-- Slot for future controls (e.g. Sort dropdown, Prep time slider) -->
      <!-- <div class="filter-group"> ... </div> -->

      <button type="button" id="clearFilters" class="clear-btn">Clear Filters</button>
    </aside>

    <!-- Multi Column Layout -->
            
  <div class="Multi-Column" id="recipeGrid">
    <?php foreach ($recipes as $recipe): ?>
      
    <?php
      $all_tags     = $recipe['tags'];
      $visible_tags = array_slice($all_tags, 0, 5); // Take only the first 5 tags
      $has_more     = count($all_tags) > 5;         // Check if there are more than 5
      $recipe_link  = $recipe['link'] ?? '#';
    ?>

      <a href="<?= htmlspecialchars($recipe_link) ?>" class="recipe" data-tags="<?= htmlspecialchars(implode(' ', $all_tags)) ?>">
        <img src="<?= htmlspecialchars($recipe['image']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>" class="recipe-thumb">

        <div class="recipe-info">
          <h3 class="recipe-title"><?= htmlspecialchars($recipe['title']) ?></h3>

          <div class="recipe-tags">
            <?php foreach ($visible_tags as $tag): ?>
              <span class="recipe-tag"><?= htmlspecialchars(ucwords(str_replace('-', ' ', $tag))) ?></span>
            <?php endforeach; ?>

            <?php if ($has_more): ?>
              <span class="recipe-tag recipe-tag-more" title="More tags">...</span>
            <?php endif; ?>
          </div>
        </div>
      </a>

      <?php endforeach; ?>

      <p id="noResultsMessage" class="no-results" style="display: none;">
        No recipes match your selected filters.
      </p>
    </div>
  </div>
 
  <!-- Scripts -->
  <script src="../js/account_menu.js"></script>
  <script src="../js/recipe_filter.js"></script>
</body>
</html>