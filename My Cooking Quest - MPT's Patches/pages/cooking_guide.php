<?php
/*
 * Cooking Guide page.
 * Reads the saved instructions from data/instructions.json (see includes/recipe_store.php).
 * Edits are saved by api/save_recipe_content.php.
 */
require_once __DIR__ . '/../includes/recipe_store.php';

$recipeKey = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($_GET['recipe'] ?? ''));
if ($recipeKey === '') {
    http_response_code(400);
    exit('Missing recipe identifier.');
}

$recipePage = __DIR__ . '/recipes/' . $recipeKey . '.php';
if (!is_file($recipePage)) {
    http_response_code(404);
    exit('Recipe not found.');
}

$recipeContent = recipe_store_read('instructions', $recipeKey);
if (!is_array($recipeContent)) {
    $recipeContent = [];
}

$recipeName = ucwords(str_replace(['_', '-'], ' ', $recipeKey));
$defaultSteps = [];

/* Read the recipe's existing data and suppress its normal HTML output. */
ob_start();
include $recipePage;
ob_end_clean();

$defaultSteps = $recipe_data['steps'] ?? [];
$defaultIngredients = $recipe_data['ingredients'] ?? [];
$recipeName = $recipe_data['name'] ?? $recipeName;

/* If instructions.json has steps for this recipe, use them even if the list is empty. */
if (isset($recipeContent['steps']) && is_array($recipeContent['steps'])) {
    $stepsForPage = array_values($recipeContent['steps']);
} else {
    $stepsForPage = [];
    foreach ($defaultSteps as $index => $description) {
        $stepsForPage[] = [
            'id' => 'default-' . ($index + 1),
            'title' => 'Step ' . ($index + 1),
            'description' => (string) $description,
            'image' => '',
        ];
    }
}

$stepsForPage = array_values($stepsForPage);
$stepsJson = json_encode(
    $stepsForPage,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cooking Guide - <?= htmlspecialchars($recipeName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="../style/general_recipes.css">
    <link rel="stylesheet" href="../style/cooking_guide.css">
</head>

<body class="cooking-guide-page">
    <header>
        <img src="../assets/logo.png" alt="My Cooking Quest Logo">
        <a href="index.php" class="logo">My Cooking Quest</a>
    </header>

    <div class="sub-header">
        <a href="recipes/<?= htmlspecialchars($recipeKey, ENT_QUOTES, 'UTF-8') ?>.php">← Back to Recipe</a>
        <a href="index.php">🏠︎ Home</a>
    </div>

    <main class="cooking-guide-container"
      id="cookingGuide"
      data-recipe="<?= htmlspecialchars($recipeKey, ENT_QUOTES, 'UTF-8') ?>"
      data-recipe-name="<?= htmlspecialchars($recipeName, ENT_QUOTES, 'UTF-8') ?>">
        
        <div class="guide-title-row">
            <div>
                <p class="guide-eyebrow">STEP-BY-STEP COOKING GUIDE</p>
                <h1><?= htmlspecialchars($recipeName, ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="guide-subtitle">Follow each card as you prepare your dish.</p>
            </div>
        </div>

        <section class="flashcard" aria-live="polite">
            <div class="flashcard-top">
                <span id="stepCounter">Step 1 of <?= count($stepsForPage) ?></span>
                <label class="step-jump-control">Jump to
                    <select id="stepJump" aria-label="Jump to cooking step"></select>
                </label>
                <span id="stepProgressLabel">0% through guide</span>
            </div>

            <div class="guide-progress"><span id="guideProgressBar"></span></div>
            
            <div class="flashcard-image-wrap" id="stepImageWrap">
                <img id="stepImage" alt="Cooking step illustration" hidden>
                <div class="no-step-image" id="noStepImage">No illustration has been added for this step yet.</div>
            </div>

            <div class="instruction-edit-row">
                <button type="button" class="guide-edit-toggle" id="editModeToggle">Edit Instructions</button>
            </div>

            <div class="flashcard-copy">
                <h2 id="stepTitle">Preparing your guide…</h2>
                <p id="stepDescription"></p>
            </div>

            <div class="flashcard-controls">
                <button type="button" class="guide-secondary-btn" id="previousStep">← Previous</button>
                <button type="button" class="guide-primary-btn" id="nextStep">Next Step →</button>
            </div>
        </section>

        <section class="guide-editor" id="guideEditor" hidden aria-hidden="true">
            <div class="guide-editor-dialog" role="dialog" aria-modal="true" aria-labelledby="editorTitle">
                <div class="editor-heading">
                    <div>
                        <h2 id="editorTitle">Manage Cooking Instructions</h2>
                        <p>Select <strong>Save Instructions</strong> to keep your changes for this recipe.</p>
                    </div>
                    <div class="editor-header-actions">
                        <button type="button" id="closeEditor" class="guide-secondary-btn">Close</button>
                        <button type="button" id="importJsonButton" class="guide-secondary-btn">Import Backup</button>
                        <input type="file" id="importJsonFile" accept="application/json,.json" hidden>
                        <button type="button" id="addStep" class="guide-primary-btn">＋ Add Step</button>
                    </div>
                </div>

                <div id="stepEditorList" class="step-editor-list"></div>

                <div class="editor-footer">
                    <button type="button" id="saveSteps" class="guide-primary-btn">Save Instructions</button>
                    <button type="button" id="exportBackup" class="guide-secondary-btn">Download Backup</button>
                    <span id="saveStatus" role="status" aria-live="polite"></span>
            </div>
        </section>
    </main>

    <script>
        window.RECIPE_SAVE_URL = '../api/save_recipe_content.php';
        window.COOKING_GUIDE_INITIAL_STEPS = <?= $stepsJson ?: '[]' ?>;
    </script>

    <script src="../js/cooking_guide.js?v=<?= (int) @filemtime(__DIR__ . '/../js/cooking_guide.js') ?>"></script>
</body>
</html>