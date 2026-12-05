<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Cooking Quest</title>
  <link rel="stylesheet" href="../style/about_us.css?v=<?= time() ?>">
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
    <a href="favorites.php">❤︎ Favorites</a>
    <a href="about_us.php">𝓲 About Us</a>
  </div>

  <section class="intro">
    <p class="tagline">An Interactive Website for accessible delicacies</p>
    <h1 class="h1">My Cooking Quest</h1>
    <p class="p">
      Welcome to <b>Cooking Quest!</b> This website is designed to help you explore and create delicious recipes that are accessible to everyone. Whether you're a beginner or an experienced cook, you'll find a variety of recipes, cooking tips, and resources to enhance your culinary journey.
    </p>
  </section>

  <!-- Scripts -->
  <script src="../js/account_menu.js"></script>

	</body>
</html>