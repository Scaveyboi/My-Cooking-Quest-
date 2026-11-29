<?php
// =========================================================================
// 1. SAFETY FALLBACK (Prevents VS Code warnings & protects direct access)
// =========================================================================
if (!isset($recipe_data) || !is_array($recipe_data)) {
  $recipe_data = [
    'slug'        => 'unknown',
    'name'        => 'Recipe Not Found',
    'description' => '',
    'images'      => ['../../assets/sample_dish.jpg'],
    'ingredients' => [],
    'equipment'   => [],
    'steps'       => [],
  ];
}

// =========================================================================
// 2. COMMENTS STORAGE SETUP (Creates /data/comments.json automatically)
// =========================================================================
$data_dir = __DIR__ . '/../data';
if (!is_dir($data_dir)) {
  mkdir($data_dir, 0755, true);
}

$comments_file = $data_dir . '/comments.json';
$all_comments  = file_exists($comments_file)
  ? json_decode(file_get_contents($comments_file), true)
  : [];

if (!is_array($all_comments)) {
  $all_comments = [];
}

$slug = $recipe_data['slug'];
if (!isset($all_comments[$slug])) {
  $all_comments[$slug] = [];
}

// =========================================================================
// 3. HANDLE NEW COMMENT SUBMISSION (Post-Redirect-Get prevents duplicates)
// =========================================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
  $author = trim($_POST['author'] ?? 'Guest Cook');
  $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
  $text   = trim($_POST['comment_text'] ?? '');

  if ($text !== '') {
    array_unshift($all_comments[$slug], [
      'author' => $author !== '' ? $author : 'Guest Cook',
      'rating' => $rating,
      'text'   => $text,
      'date'   => date('M j, Y'),
    ]);
    file_put_contents($comments_file, json_encode($all_comments, JSON_PRETTY_PRINT));
  }

  header('Location: ' . $_SERVER['REQUEST_URI']);
  exit;
}

// =========================================================================
// 4. CALCULATE RATING STRICTLY FROM USER COMMENTS
// =========================================================================
$user_reviews = $all_comments[$slug];
$total_count  = count($user_reviews);

$sum = 0;
foreach ($user_reviews as $rev) {
  $sum += (int)$rev['rating'];
}

$avg_rating = $total_count > 0 ? round($sum / $total_count, 1) : 0;
$images     = $recipe_data['images'] ?? ['../../assets/sample_dish.jpg'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($recipe_data['name']) ?> - My Cooking Quest</title>
  <link rel="stylesheet" href="../../style/general_recipes.css?v=<?= time() ?>">
</head>

<body>
  <!-- ===================================================================== -->
  <!-- SITE HEADER & STICKY NAVIGATION                                       -->
  <!-- ===================================================================== -->
  <header>
    <img src="../../assets/logo.png" alt="My Cooking Quest Logo">
    <a href="../index.php" class="logo">My Cooking Quest</a>

    <div class="account-menu">
      <button type="button" class="account-btn" id="accountBtn" aria-expanded="false">
        <img src="../../assets/user_account_logo.png" alt="Profile" class="profile-picture">
        <span class="dropdown-badge">▾</span>
      </button>
      <div class="account-dropdown" id="accountDropdown"></div>
    </div>
  </header>

<div class="sub-header">
    <a href="../index.php">🏠︎ Home</a>
    <a href="../favorites.php">❤︎ Favorites</a>
    <a href="../about_us.php">𝓲 About Us</a>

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

  <!-- ===================================================================== -->
  <!-- MAIN RECIPE CONTENT                                                   -->
  <!-- ===================================================================== -->
  <main class="recipe-detail-container">

    <!-- TOP ROW: Image Gallery (Left) + Dish Info & Rating (Right) -->
    <section class="recipe-top-grid">

      <!-- Left: Vertical Thumbnails + Main Selected Image -->
      <div class="gallery-wrapper">
        <div class="thumb-strip" id="thumbStrip">
          <?php foreach ($images as $index => $img_path): ?>
            <button
              type="button"
              class="thumb-btn <?= $index === 0 ? 'active' : '' ?>"
              data-full="<?= htmlspecialchars($img_path) ?>"
            >
              <img src="<?= htmlspecialchars($img_path) ?>" alt="Thumbnail <?= $index + 1 ?>">
            </button>
          <?php endforeach; ?>
        </div>

        <div class="main-image-box">
          <img id="mainRecipeImage" src="<?= htmlspecialchars($images[0]) ?>" alt="<?= htmlspecialchars($recipe_data['name']) ?>">
        </div>
      </div>

      <!-- Right: Dish Name, Origin Flag, Description, Action Buttons & Live Rating -->
      <div class="info-column">
        <div class="info-card">
          <div class="info-header">
            <div>
              <h1 class="dish-name"><?= htmlspecialchars($recipe_data['name']) ?></h1>
              <?php if (!empty($recipe_data['local_name'])): ?>
                <p class="dish-local-name"><?= htmlspecialchars($recipe_data['local_name']) ?></p>
              <?php endif; ?>
            </div>

            <?php if (!empty($recipe_data['flag'])): ?>
              <div class="origin-badge" title="<?= htmlspecialchars($recipe_data['origin'] ?? '') ?>">
                <span class="flag-icon"><?= htmlspecialchars($recipe_data['flag']) ?></span>
                <span class="origin-text"><?= htmlspecialchars($recipe_data['origin'] ?? '') ?></span>
              </div>
            <?php endif; ?>
          </div>

          <p class="dish-description"><?= htmlspecialchars($recipe_data['description']) ?></p>

          <!-- User Action Toggles -->
            <div class="action-buttons">
              <button
                type="button"
                class="action-btn"
                id="wannaTryBtn"
                 data-slug="<?= htmlspecialchars($recipe_data['slug']) ?>"
                 data-title="<?= htmlspecialchars($recipe_data['name']) ?>"
                 data-local="<?= htmlspecialchars($recipe_data['local_name'] ?? '') ?>"
                 data-flag="<?= htmlspecialchars($recipe_data['flag'] ?? '') ?>"
                 data-image="<?= htmlspecialchars($images[0]) ?>"
                 data-link="recipes/<?= basename($_SERVER['PHP_SELF']) ?>"
               >❤︎ Wanna try?</button>
    <button
      type="button"
      class="action-btn"
      id="detailAddToListBtn"
      data-slug="<?= htmlspecialchars($recipe_data['slug']) ?>"
      data-title="<?= htmlspecialchars($recipe_data['name']) ?>"
      data-link="recipes/<?= basename($_SERVER['PHP_SELF']) ?>"
    >＋ Add to list</button>
  </div>
        <!-- Live Rating Bar (Updates automatically from user comments) -->
        <div class="rating-summary-bar">
          <span class="rating-number"><?= number_format($avg_rating, 1) ?></span>
          <span class="rating-stars"><?= str_repeat('★', (int)round($avg_rating)) . str_repeat('☆', 5 - (int)round($avg_rating)) ?></span>
          <span class="rating-count">
            <?php if ($total_count === 0): ?>
              (No ratings yet)
            <?php elseif ($total_count === 1): ?>
              (1 rating)
            <?php else: ?>
              (<?= number_format($total_count) ?> ratings)
            <?php endif; ?>
          </span>
        </div>
      </div>

    </section>

    <!-- BOTTOM ROW: Reviews & Comments (Left) + Ingredients & Equipment (Right) -->
    <section class="recipe-bottom-grid">

      <!-- Left: Comment Submission Form + Comment Cards -->
      <div class="comments-panel">
        <div class="comments-header">
          <h2>Reviews &amp; Comments</h2>
        </div>

        <form method="POST" class="comment-form">
          <div class="comment-form-row">
            <input type="text" name="author" placeholder="Your name (optional)" class="comment-input">
            <select name="rating" class="comment-select" aria-label="Star Rating">
              <option value="5">★★★★★ (5)</option>
              <option value="4">★★★★☆ (4)</option>
              <option value="3">★★★☆☆ (3)</option>
              <option value="2">★★☆☆☆ (2)</option>
              <option value="1">★☆☆☆☆ (1)</option>
            </select>
          </div>
          <textarea name="comment_text" rows="2" placeholder="Share how your dish turned out..." required class="comment-textarea"></textarea>
          <button type="submit" name="submit_comment" class="comment-submit-btn">Post Comment</button>
        </form>

        <div class="comment-cards-grid">
          <?php if (empty($user_reviews)): ?>
            <p class="empty-comments">No comments yet. Be the first to rate and review this dish!</p>
          <?php else: ?>
            <?php foreach ($user_reviews as $review): ?>
              <article class="comment-card">
                <div class="comment-card-top">
                  <div class="comment-avatar"><?= strtoupper(substr($review['author'], 0, 1)) ?></div>
                  <div class="comment-meta">
                    <span class="comment-author"><?= htmlspecialchars($review['author']) ?></span>
                    <span class="comment-stars"><?= str_repeat('★', $review['rating']) . str_repeat('☆', 5 - $review['rating']) ?></span>
                  </div>
                </div>
                <p class="comment-body"><?= nl2br(htmlspecialchars($review['text'])) ?></p>
                <span class="comment-date"><?= htmlspecialchars($review['date']) ?></span>
              </article>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right: Collapsible Checklists for Ingredients, Equipment & Steps -->
      <aside class="prep-panel">
        <!-- Ingredients -->
        <div class="prep-section">
          <button type="button" class="prep-toggle" aria-expanded="true" data-target="ingredientsList">
            <span>Ingredients</span>
            <span class="prep-chevron">▾</span>
          </button>
          <ul id="ingredientsList" class="prep-list open">
            <?php foreach ($recipe_data['ingredients'] as $item): ?>
              <li>
                <label class="prep-check-item">
                  <input type="checkbox">
                  <span><?= htmlspecialchars($item) ?></span>
                </label>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Equipment -->
        <div class="prep-section">
          <button type="button" class="prep-toggle" aria-expanded="true" data-target="equipmentList">
            <span>Equipment</span>
            <span class="prep-chevron">▾</span>
          </button>
          <ul id="equipmentList" class="prep-list open">
            <?php foreach ($recipe_data['equipment'] as $tool): ?>
              <li>
                <label class="prep-check-item">
                  <input type="checkbox">
                  <span><?= htmlspecialchars($tool) ?></span>
                </label>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <!-- Optional Cooking Steps -->
        <?php if (!empty($recipe_data['steps'])): ?>
          <div class="prep-section">
            <button type="button" class="prep-toggle" aria-expanded="true" data-target="stepsList">
              <span>Instructions</span>
              <span class="prep-chevron">▾</span>
            </button>
            <ol id="stepsList" class="prep-list prep-steps open">
              <?php foreach ($recipe_data['steps'] as $step): ?>
                <li><?= htmlspecialchars($step) ?></li>
              <?php endforeach; ?>
            </ol>
          </div>
        <?php endif; ?>
      </aside>

    </section>

  </main>

  <!-- SCRIPTS                                                               -->
      <script src="../../js/account_menu.js"></script>
      <script src="../../js/recipe_detail.js"></script>
      <script src="../../js/saved_list.js"></script>
      <script src="../../js/favorites.js"></script>
</body>
</body>
</html>
