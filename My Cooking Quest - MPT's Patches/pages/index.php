<?php
$filter_sections = [
  'Main' => [
    'chicken'       => 'Chicken',
    'beef'          => 'Beef',
    'lamb'          => 'Lamb',
    'turkey'        => 'Turkey',
    'pork'          => 'Pork',
    'fish'          => 'Fish',
    'shrimp/prawns' => 'Shrimp/Prawns',
    'salad'         => 'Salad'
  ],
  [
    'quick'             => 'Quick',
    'one-pot'           => 'One-Pot',
    'stewy slow-cooked' => 'Stewy/Slow-Cooked',
    'slow cooker'       => 'Slow Cooker',
    'BBQ'               => 'BBQ',
    'vegetarian'        => 'Vegetarian',
    'halal'             => 'Halal',
    'kosher'            => 'Kosher',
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
// Grid layout recipes (with metadata for Popular Spotlight & Saved List)
$recipes = [
  [
    'slug'        => 'chicken cassoulet – french chicken & bean casserole',
    'title'       => 'Chicken Cassoulet – French Chicken & Bean Casserole',
    'local_name'  => 'caçolet',
    'flag'        => '🇫🇷',
    'description' => 'Inspired by the French classic cassoulet, JB has traded the duck confit and Toulouse sausages for chicken and bacon, and skipped the overnight bean soaking in favour of canned beans. But he’s kept all the things that make cassoulet so wonderful – tender meat, creamy beans, the crunchy topping (LOVE THIS!) and a beautiful tomato-based sauce that rich with wine and herbs.',
    'image'       => '../assets/chicken_cassoulet/chicken_cassoulet_1.jpg',
    'link'        => 'recipes/chicken_cassoulet.php',
    'tags'        => ['chicken', 'one-pot', 'stewy slow-cooked', 'french'],
  ],
  [
    'slug'        => 'honey-glazed-pork-chops-with-broccolini',
    'title'       => 'Honey-Glazed Pork Chops With Broccolini',
    'local_name'  => '',
    'flag'        => '🇺🇸',
    'description' => 'Juicy bone-in pork rib chops seared in butter and olive oil, then roasted alongside crisp-tender broccolini in a sweet and savory honey, soy, and ginger glaze with a subtle kick of cayenne and toasted sliced almonds.',
    'image'       => '../assets/honey_glazed_pork_chops_with_broccolini/honey_glazed_pork_chops_with_broccolini_1.jpg',
    'link'        => 'recipes/honey_glazed_pork_chops_with_broccolini.php',
    'tags'        => ['pork', 'one-pot', 'quick', 'american'],
  ],
  [
    'slug'        => 'taiwanese-three-cup-chicken',
    'title'       => 'Taiwanese Three Cup Chicken',
    'local_name'  => 'San Bei Ji',
    'flag'        => '🇹🇼',
    'description' => 'A classic Taiwanese stir-fry where tender chicken thighs are seared with aromatic slices of ginger, garlic, and dried red chillies, then simmered in a rich, glossy glaze of soy sauce, rice wine, sugar, toasted sesame oil, and fragrant Thai basil.',
    'image'       => '../assets/taiwanese_three_cup_chicken/taiwanese_three_cup_chicken_1.jpg',
    'link'        => 'recipes/taiwanese_three_cup_chicken.php',
    'tags'        => ['chicken', 'one-pot', 'quick', 'chinese'],
  ],
  [
    'slug'        => 'asian-chilli-garlic-prawns',
    'title'       => 'Asian Chilli Garlic Prawns (Shrimp)',
    'local_name'  => '',
    'flag'        => '🇹🇭',
    'description' => 'Plump, golden-seared prawns tossed in a bold, sticky-sweet and spicy sauce made with Sriracha, toasted sesame oil, caramelized garlic, ginger, soy sauce, and brown sugar—ready in minutes and ideal over steamed rice.',
    'image'       => '../assets/asian_chilli_garlic_prawns/asian_chilli_garlic_prawns_1.jpg',
    'link'        => 'recipes/asian_chilli_garlic_prawns.php',
    'tags'        => ['shrimp/prawns', 'one-pot', 'quick', 'thai'],
  ],
  [
    'slug'        => 'dukkah',
    'title'       => 'Dukkah',
    'local_name'  => '',
    'flag'        => '🇪🇬',
    'description' => 'An aromatic Egyptian blend of oven-roasted hazelnuts, almonds, pistachios, sesame, and fennel seeds coarsely ground with warm cumin, coriander, and cayenne—perfect for dipping crusty bread in olive oil or sprinkling over roasted veggies and eggs.',
    'image'       => '../assets/dukkah/dukkah_1.jpg',
    'link'        => 'recipes/dukkah.php',
    'tags'        => ['vegetarian', 'quick', 'halal', 'kosher', 'mediterranean'],
  ],
  [
    'slug'        => 'mushroom-risotto',
    'title'       => 'Mushroom Risotto',
    'local_name'  => '',
    'flag'        => '🇮🇹',
    'description' => 'Velvety, comforting Italian risotto loaded with golden garlic-butter mushrooms and slowly simmered in white wine and savory stock until creamy, rich, and tender.',
    'image'       => '../assets/mushroom_risotto/mushroom_risotto_1.jpg',
    'link'        => 'recipes/mushroom_risotto.php',
    'tags'        => ['vegetarian', 'one-pot', 'italian'],
  ],
  [
    'slug'        => 'mousaka-greek-beef-and-eggplant-lasagna',
    'title'       => 'Mousaka (Greek Beef and Eggplant Lasagna)',
    'local_name'  => '',
    'flag'        => '🇬🇷',
    'description' => 'A hearty Greek baked casserole layering tender roasted eggplant slices with a spiced tomato-and-wine beef or lamb ragù, crowned with a thick, velvety parmesan béchamel sauce and golden panko crust.',
    'image'       => '../assets/mousaka/mousaka_1.jpg',
    'link'        => 'recipes/mousaka.php',
    'tags'        => ['beef', 'lamb', 'stewy slow-cooked', 'greek', 'mediterranean'],
  ],
  [
    'slug'        => 'japanese-gyoza-dumplings',
    'title'       => 'Japanese GYOZA (Dumplings)',
    'local_name'  => 'Gyoza',
    'flag'        => '🇯🇵',
    'description' => 'Crispy-bottomed, juicy Japanese pan-fried dumplings packed with seasoned ground pork, finely chopped cabbage, garlic chives, ginger, and sesame oil, steamed to tender perfection in a single skillet.',
    'image'       => '../assets/japanese_gyoza_dumpling/japanese_gyoza_dumpling_1.jpg',
    'link'        => 'recipes/japanese_gyoza.php',
    'tags'        => ['pork', 'one-pot', 'japanese'],
  ],
  [
    'slug'        => 'lamb-tagine',
    'title'       => 'Lamb Tagine',
    'local_name'  => '',
    'flag'        => '🇲🇦',
    'description' => 'Melt-in-your-mouth Moroccan lamb shoulder slow-braised in a fragrant blend of homemade ras el hanout, cinnamon, ginger, sweet dried apricots, and bright lemon zest, served over fluffy couscous with toasted almonds and fresh cilantro.',
    'image'       => '../assets/lamb_tagine/lamb_tagine_1.jpg',
    'link'        => 'recipes/lamb_tagine.php',
    'tags'        => ['lamb', 'one-pot', 'stewy slow-cooked', 'halal', 'moroccan'],
  ],
  [
    'slug'        => 'pasta-with-creamy-zucchini-sauce',
    'title'       => 'Pasta with Creamy Zucchini Sauce',
    'local_name'  => '',
    'flag'        => '🇮🇹',
    'description' => 'Long strands of al dente pasta tossed in a silky parmesan-and-cream sauce enriched with sweet grated zucchini, sautéed garlic, onions, and pops of sweet corn.',
    'image'       => '../assets/pasta_with_creamy_zucchini_sauce/pasta_with_creamy_zucchini_sauce_1.jpg',
    'link'        => 'recipes/pasta_with_creamy_zucchini_sauce.php',
    'tags'        => ['vegetarian', 'quick', 'italian'],
  ],
  [
    'slug'        => 'austrian-wiener-schnitzel',
    'title'       => 'Austrian Wiener Schnitzel',
    'local_name'  => 'Wiener Schnitzel',
    'flag'        => '🇦🇹',
    'description' => 'Thinly pounded cutlets coated in crisp, golden panko breadcrumbs and shallow-fried to crunchy perfection—an iconic Austrian comfort dish best served hot with fresh lemon wedges.',
    'image'       => '../assets/austrian_wiener_schnitzel/austrian_wiener_schnitzel_1.jpg',
    'link'        => 'recipes/austrian_wiener_schnitzel.php',
    'tags'        => ['pork', 'chicken', 'beef', 'turkey', 'quick', 'german'],
  ],
  [
    'slug'        => 'jambalaya',
    'title'       => 'Jambalaya',
    'local_name'  => '',
    'flag'        => '🇺🇸',
    'description' => 'A vibrant one-pot Louisiana classic packed with smoky bacon, andouille sausage, golden chicken thighs, succulent prawns, and long-grain rice baked in a richly spiced Creole tomato broth.',
    'image'       => '../assets/jambalaya/jambalaya_1.jpg',
    'link'        => 'recipes/jambalaya.php',
    'tags'        => ['chicken', 'pork', 'shrimp/prawns', 'one-pot', 'american'],
  ],
  [
    'slug'        => 'banh-mi-no-cook-meal',
    'title'       => 'Banh Mi (No-Cook Meal)',
    'local_name'  => 'Bánh Mì',
    'flag'        => '🇻🇳',
    'description' => 'Crispy, airy French-Vietnamese baguettes layered with rich pâté, creamy mayo, savory Vietnamese cold cuts, tangy pickled carrots, crisp cucumber, fresh cilantro, spicy red chillies, and a drizzle of Maggi seasoning.',
    'image'       => '../assets/banh_mi/banh_mi_1.jpg',
    'link'        => 'recipes/banh_mi.php',
    'tags'        => ['pork', 'quick', 'vietnamese', 'fusion'],
  ],
  [
    'slug'        => 'blackened-chicken',
    'title'       => 'Blackened Chicken',
    'local_name'  => 'Black Chicken',
    'flag'        => '🇳🇬',
    'description' => 'Lean, juicy boneless chicken breasts coated in a smoky, aromatic blend of paprika, cayenne, cumin, thyme, and white pepper, seared in a piping-hot cast iron skillet and finished in the oven.',
    'image'       => '../assets/blackened_chicken/blackened_chicken_1.jpg',
    'link'        => 'recipes/blackened_chicken.php',
    'tags'        => ['chicken', 'quick', 'halal', 'american'],
  ],
  [
    'slug'        => 'chinese-chicken-salad',
    'title'       => 'Chinese Chicken Salad',
    'local_name'  => '',
    'flag'        => '🇨🇳',
    'description' => 'A crisp, refreshing salad combining shredded Chinese and red cabbage, julienned carrots, tender chicken, scallions, and crunchy fried noodles tossed in a zesty soy-sesame-ginger vinaigrette.',
    'image'       => '../assets/chinese_chicken_salad/chinese_chicken_salad_1.jpg',
    'link'        => 'recipes/chinese_chicken_salad.php',
    'tags'        => ['chicken', 'salad', 'quick', 'chinese'],
  ],
  [
    'slug'        => 'one-pot-lasagna',
    'title'       => 'One Pot Lasagna',
    'local_name'  => '',
    'flag'        => '🇮🇹',
    'description' => 'All the comforting layers of classic beef lasagna—rich tomato meat sauce, tender pasta sheets, creamy whipped ricotta, and melted cheese—made effortlessly in a single oven-safe skillet.',
    'image'       => '../assets/one_pot_lasagna/one_pot_lasagna_1.jpg',
    'link'        => 'recipes/one_pot_lasagna.php',
    'tags'        => ['beef', 'one-pot', 'italian'],
  ],
  [
    'slug'        => 'fish-fingers',
    'title'       => 'Fish Fingers',
    'local_name'  => '',
    'flag'        => '🇬🇧',
    'description' => 'Crispy, golden oven-baked white fish strips coated in toasted parmesan-and-paprika panko breadcrumbs—crunchy on the outside, flaky inside, and ready to dip in tangy tartare sauce.',
    'image'       => '../assets/fish_fingers/fish_fingers_1.jpg',
    'link'        => 'recipes/fish_fingers.php',
    'tags'        => ['fish', 'quick', 'british'],
  ],
  [
    'slug'        => 'smoked-salmon-appetizer-bites',
    'title'       => 'Smoked Salmon Appetizer Bites',
    'local_name'  => '',
    'flag'        => '🇸🇪',
    'description' => 'Elegant, bite-sized layered tortilla pinwheel squares filled with silky smoked salmon and a zesty lemon-dill cream cheese spread—an effortless make-ahead party appetizer.',
    'image'       => '../assets/smoked_salmon_appetizer_bites/smoked_salmon_appetizer_bites_1.jpg',
    'link'        => 'recipes/smoked_salmon_appetizer_bites.php',
    'tags'        => ['fish', 'quick', 'kosher'],
  ],
  [
    'slug'        => 'salmon-alfredo-pasta',
    'title'       => 'Salmon Alfredo Pasta',
    'local_name'  => '',
    'flag'        => '🇮🇹',
    'description' => 'Silky fettuccine ribbons coated in a velvety butter, heavy cream, and Parmigiano Reggiano sauce, tossed with tender flakes of smoky hot-smoked salmon and finished with fresh parsley.',
    'image'       => '../assets/salmon_alfredo_pasta/salmon_alfredo_pasta_1.jpg',
    'link'        => 'recipes/salmon_alfredo_pasta.php',
    'tags'        => ['fish', 'quick', 'italian'],
  ],
  [
    'slug'        => 'mongolian-lamb',
    'title'       => 'Mongolian Lamb',
    'local_name'  => '',
    'flag'        => '🇨🇳',
    'description' => 'Velvety, tenderized strips of lamb stir-fried over high heat with sweet onions, garlic, and scallions, glazed in a glossy, savory-sweet hoisin, soy, and five-spice sauce.',
    'image'       => '../assets/mongolian_lamb/mongolian_lamb_1.jpg',
    'link'        => 'recipes/mongolian_lamb.php',
    'tags'        => ['lamb', 'one-pot', 'quick', 'chinese'],
  ],
  [
    'slug'        => 'thai-fried-rice',
    'title'       => 'Thai Fried Rice',
    'local_name'  => 'Khao Pad',
    'flag'        => '🇹🇭',
    'description' => 'Fragrant jasmine rice wok-tossed over high heat with scrambled egg, crisp Chinese kale, juicy tomato wedges, and savory fish, soy, and oyster sauces, finished with fresh cilantro, cucumber, and lime.',
    'image'       => '../assets/thai_fried_rice/thai_fried_rice_1.jpg',
    'link'        => 'recipes/thai_fried_rice.php',
    'tags'        => ['shrimp/prawns', 'chicken', 'one-pot', 'quick', 'thai'],
  ],
  [
    'slug'        => 'broken-rice',
    'title'       => 'Broken Rice',
    'local_name'  => 'Cơm Tấm',
    'flag'        => '🇻🇳',
    'description' => 'Vietnam\'s beloved street-food platter featuring caramelized, garlicky grilled pork shoulder served over tender broken rice drizzled with scallion oil, topped with a crispy fried egg, pickled vegetables, and tangy nước chấm.',
    'image'       => '../assets/broken_rice/broken_rice_1.jpg',
    'link'        => 'recipes/broken_rice.php',
    'tags'        => ['pork', 'BBQ', 'vietnamese'],
  ],
  [
    'slug'        => 'nalesniki-z-serem-polish-sweet-cheese-pancakes',
    'title'       => 'Naleśniki z Serem (Polish Sweet Cheese Pancakes)',
    'local_name'  => 'Naleśniki z Serem',
    'flag'        => '🇵🇱',
    'description' => 'Delicate, paper-thin Polish crepes stuffed with a creamy vanilla-scented farmer\'s cheese and raisin filling, pan-fried in butter until golden and crisp, and served warm with soured cream or fresh berries.',
    'image'       => '../assets/naleśniki _z _serem/naleśniki_z_serem_1.jpg',
    'link'        => 'recipes/nalesniki_z_serem.php',
    'tags'        => ['vegetarian', 'quick'],
  ],
  [
    'slug'        => 'salmon-vol-au-vents',
    'title'       => 'Salmon Vol-au-Vents',
    'local_name'  => '',
    'flag'        => '🇫🇷',
    'description' => 'Crisp, golden puff pastry shells baked to flaky perfection and generously mounded with a creamy, lemon-and-dill poached salmon salad—a classic French bistro hors d\'oeuvre.',
    'image'       => '../assets/salmon_vol_au_vents/salmon_vol_au_vents_1.jpg',
    'link'        => 'recipes/salmon_vol_au_vents.php',
    'tags'        => ['fish', 'french'],
  ],
  [
    'slug'        => 'sour-cream-and-chive-dip',
    'title'       => 'Sour Cream and Chive Dip',
    'local_name'  => '',
    'flag'        => '🇺🇸',
    'description' => 'Cool, creamy, and punchy with fresh garden chives, pressed garlic, and cracked black pepper—an effortless 5-minute party dip made for kettle chips, crisp veggies, and baked potatoes.',
    'image'       => '../assets/sour_cream_and_chive_dip/sour_cream_and_chive_dip_1.jpg',
    'link'        => 'recipes/sour_cream_and_chive_dip.php',
    'tags'        => ['vegetarian', 'quick', 'american'],
  ],
  [
    'slug'        => 'loaded-baked-potato-dip',
    'title'       => 'Loaded Baked Potato Dip',
    'local_name'  => '',
    'flag'        => '🇺🇸',
    'description' => 'All the indulgent flavors of a loaded baked potato—tangy sour cream, cream cheese, sharp cheddar, crispy smoky bacon, fresh chives, ranch seasoning, and a hint of jalapeño—whipped into a crowd-pleasing party dip.',
    'image'       => '../assets/loaded_baked_potato_dip/loaded_baked_potato_dip_1.jpg',
    'link'        => 'recipes/loaded_baked_potato_dip.php',
    'tags'        => ['pork', 'quick', 'american'],
  ],
  [
    'slug'        => 'garlic-parmesan-chicken-skewers',
    'title'       => 'Garlic Parmesan Chicken Skewers',
    'local_name'  => '',
    'flag'        => '🇺🇸',
    'description' => 'Juicy, tender chicken breast cubes marinated in Italian herbs, lemon, and parmesan, roasted until golden and broiled to crispy perfection before being brushed with a rich garlic-herb-honey butter.',
    'image'       => '../assets/garlic_parmesan_chicken_skewers/garlic_parmesan_chicken_skewers_1.jpg',
    'link'        => 'recipes/garlic_parmesan_chicken_skewers.php',
    'tags'        => ['chicken', 'BBQ', 'american'],
  ],
  [
    'slug'        => 'instant-pot-turkey-breast',
    'title'       => 'Instant Pot Turkey Breast',
    'local_name'  => '',
    'flag'        => '🇺🇸',
    'description' => 'Succulent, herb-rubbed bone-in turkey breast brined for maximum juiciness, pressure-cooked in the Instant Pot in under an hour, and finished under the broiler for golden, crispy skin.',
    'image'       => '../assets/instant_pot_turkey_breast_recipe/instant_pot_turkey_breast_recipe_1.jpg',
    'link'        => 'recipes/instant_pot_turkey_breast.php',
    'tags'        => ['turkey', 'one-pot', 'american'],
  ],
  [
    'slug'        => 'grinder-salad',
    'title'       => 'Grinder Salad',
    'local_name'  => '',
    'flag'        => '🇮🇹',
    'description' => 'The viral Italian sub-inspired chopped salad loaded with crisp shredded iceberg lettuce, deli ham, salami, diced provolone, tangy pepperoncini, cherry tomatoes, and parmesan tossed in a creamy, zesty red wine vinaigrette.',
    'image'       => '../assets/grinder_salad/grinder_salad_1.jpg',
    'link'        => 'recipes/grinder_salad.php',
    'tags'        => ['salad', 'pork', 'quick', 'italian', 'american'],
  ],
  [
    'slug'        => 'beef-bibimbap',
    'title'       => 'Beef Bibimbap',
    'local_name'  => '비빔밥',
    'flag'        => '🇰🇷',
    'description' => 'Korea\'s iconic colorful rice bowl topped with sweet-savory marinated beef, six individually seasoned vegetables, a runny sunny-side-up egg, toasted sesame seeds, and spicy-sweet gochujang sauce.',
    'image'       => '../assets/beef_bibimbap/beef_bibimbap_1.jpg',
    'link'        => 'recipes/beef_bibimbap.php',
    'tags'        => ['beef', 'korean'],
  ],
];

// Dynamically pick "Popular of all time" from data/commentDs.json
$comments_file = __DIR__ . '/../data/comments.json';
$all_comments  = file_exists($comments_file)
  ? json_decode(file_get_contents($comments_file), true)
  : [];
if (!is_array($all_comments)) {
  $all_comments = [];
}

$popular_recipe = $recipes[0];
$popular_avg    = 0;
$popular_count  = 0;
$best_score     = -1;

foreach ($recipes as $r) {
  $reviews = $all_comments[$r['slug']] ?? [];
  $count   = count($reviews);
  $sum     = 0;
  foreach ($reviews as $rev) {
    $sum += (int)$rev['rating'];
  }

  $exact_avg = $count > 0 ? ($sum / $count) : 0;
  $avg       = round($exact_avg, 1);

  // Rank by exact unrounded average first, then by total review count
  $score = ($exact_avg * 1000) + $count;

  if ($score > $best_score) {
    $best_score     = $score;
    $popular_recipe = $r;
    $popular_avg    = $avg;
    $popular_count  = $count;
  }
}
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

      <div class="account-dropdown" id="accountDropdown">
      </div>
    </div>
  </header>

  <!-- Sticky Sub-Header -->
  <div class="sub-header">
    <a href="index.php">🏠︎ Home</a>
    <a href="favorites.php">❤︎ Favorites</a>
    <a href="about_us.php">𝓲 About Us</a>

    <!-- Right-side Saved List Dropdown -->
    <div class="saved-list-menu">
      <button type="button" class="saved-list-btn" id="savedListToggle">
        🗒 My List (<span id="savedListCount">0</span>) ▾
      </button>
      <div class="saved-list-dropdown" id="savedListDropdown">
        <div class="saved-list-header">Saved Recipes</div>
        <div id="savedListItems" class="saved-list-items"></div>
      </div>
    </div>
  </div>

  <!-- Top Hero Row: Intro Left + Popular of All Time Spotlight Right -->
  <section class="hero-top-grid">
    <div class="intro">
      <p class="tagline">An Interactive Website for accessible delicacies</p>
      <h1 class="h1">My Cooking Quest</h1>

      <p class="p">
        Welcome to <b>Cooking Quest!</b> This website is designed to help you explore and create delicious recipes that are accessible to everyone. Whether you're a beginner or an experienced cook, you'll find a variety of recipes, cooking tips, and resources to enhance your culinary journey.
      </p>
    </div>

    <!-- Popular of All Time Card -->
    <div class="popular-spotlight">
      <div class="popular-left">
        <span class="popular-badge">🔥 Popular of all time</span>
        <div class="popular-img-box">
          <img src="<?= htmlspecialchars($popular_recipe['image']) ?>" alt="<?= htmlspecialchars($popular_recipe['title']) ?>">
        </div>
      </div>

      <div class="popular-right">
        <div class="popular-header">
          <div>
            <h2 class="popular-title"><?= htmlspecialchars($popular_recipe['title']) ?></h2>
            <p class="popular-local"><?= htmlspecialchars($popular_recipe['local_name']) ?></p>
          </div>
          <span class="popular-flag"><?= htmlspecialchars($popular_recipe['flag']) ?></span>
        </div>

        <p class="popular-desc"><?= htmlspecialchars($popular_recipe['description']) ?></p>

        <div class="popular-cta-wrap">
          <a href="<?= htmlspecialchars($popular_recipe['link']) ?>" class="start-now-btn">Start Now</a>
        </div>

        <div class="popular-rating">
          <strong><?= number_format($popular_avg, 1) ?></strong>
          <span class="stars"><?= str_repeat('★', (int)round($popular_avg)) . str_repeat('☆', 5 - (int)round($popular_avg)) ?></span>
          <span class="count">(<?= $popular_count ?> <?= $popular_count === 1 ? 'review' : 'reviews' ?>)</span>
        </div>
      </div>
    </div>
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

      <!-- Dynamic Filter Sections -->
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

      <button type="button" id="clearFilters" class="clear-btn">Clear Filters</button>
    </aside>

    <!-- Multi Column Layout -->
    <div class="Multi-Column" id="recipeGrid">
      <?php foreach ($recipes as $recipe): ?>
        <?php
          $all_tags     = $recipe['tags'];
          $visible_tags = array_slice($all_tags, 0, 5);
          $has_more     = count($all_tags) > 5;
          $recipe_link  = $recipe['link'] ?? '#';
        ?>
        <a href="<?= htmlspecialchars($recipe_link) ?>" class="recipe" data-tags="<?= htmlspecialchars(implode(' ', $all_tags)) ?>">
          <img src="<?= htmlspecialchars($recipe['image']) ?>" alt="<?= htmlspecialchars($recipe['title']) ?>" class="recipe-thumb">

          <div class="recipe-info">
            <div class="recipe-card-header">
              <h3 class="recipe-title"><?= htmlspecialchars($recipe['title']) ?></h3>
              <button
                type="button"
                class="card-save-btn"
                data-slug="<?= htmlspecialchars($recipe['slug']) ?>"
                data-title="<?= htmlspecialchars($recipe['title']) ?>"
                data-link="<?= htmlspecialchars($recipe_link) ?>"
                title="Add to my list"
              >＋</button>
            </div>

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
  <script src="../js/saved_list.js"></script>
</body>
</html>
