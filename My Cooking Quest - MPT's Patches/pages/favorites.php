<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Favorites - My Cooking Quest</title>
  <link rel="stylesheet" href="../style/favorites.css?v=<?= time() ?>">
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

  <!-- Page Header -->
  <section class="favorites-header">
    <h1>❤︎ Recipes I Wanna Try</h1>
    <p>Dishes you saved using <b>Wanna try?</b> on any recipe page.</p>
  </section>

  <!-- Dynamic Favorites Grid (Populated automatically by js/favorites.js) -->
  <div class="grid-container" id="favoritesGrid"></div>

  <!-- Scripts -->
  <script src="../js/account_menu.js"></script>
  <script src="../js/saved_list.js"></script>
  <script src="../js/favorites.js"></script>
</body>

</html>