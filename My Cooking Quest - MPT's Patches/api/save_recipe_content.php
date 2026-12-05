<?php
/*
 * Saves ONE section of ONE recipe into the file that belongs to it:
 *   nutrition   -> data/nutrition.json
 *   ingredients -> data/ingredients.json
 *   steps       -> data/instructions.json
 * Each editor has its own file, so they can never overwrite each other's work.
 *
 * Request (POST, JSON):  { "recipe": "chicken_cassoulet",
 *                          "section": "nutrition" | "ingredients" | "steps",
 *                          "data": ... }
 */
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function respond(int $status, array $payload): void
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function fail(string $message, int $status = 422): void
{
    respond($status, ['ok' => false, 'error' => $message]);
}

/* Trim to N characters (works even if the mbstring extension is missing). */
function limit(string $text, int $max): string
{
    if (function_exists('mb_substr')) {
        return mb_substr($text, 0, $max);
    }
    return preg_match('/^.{0,' . $max . '}/su', $text, $m) ? $m[0] : substr($text, 0, $max);
}

/*
 * Accepts a blank, a number ("79"), or a number with a daily-value percentage
 * ("79 (10%)" or "79 10%"). Returns null, a number, or the text "79 (10%)".
 */
function clean_number($value, string $label)
{
    if ($value === null || $value === '') {
        return null;
    }
    $text = trim((string) $value);
    $pattern = '/^(\d+(?:\.\d+)?)(?:\s*\(\s*(\d+(?:\.\d+)?)\s*%\s*\)|\s+(\d+(?:\.\d+)?)\s*%)?$/';
    if (!preg_match($pattern, $text, $m)) {
        fail($label . ' must be a number, or a number with a percentage like 79 (10%).');
    }
    $amount = $m[1] + 0;
    $percent = ($m[2] ?? '') !== '' ? $m[2] : ($m[3] ?? '');
    return $percent !== '' ? $amount . ' (' . ($percent + 0) . '%)' : $amount;
}

require_once __DIR__ . '/../includes/nutrition_schema.php';
require_once __DIR__ . '/../includes/recipe_store.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    fail('Use POST.', 405);
}
if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') === false) {
    fail('Content-Type must be application/json.', 415);
}

$raw = file_get_contents('php://input');
if ($raw === false || $raw === '' || strlen($raw) > 16 * 1024 * 1024) {
    fail('Request body is empty or too large.', 413);
}
$request = json_decode($raw, true);
if (!is_array($request)) {
    fail('Invalid JSON.', 400);
}

$recipeKey = (string) ($request['recipe'] ?? '');
if (!preg_match('/^[a-zA-Z0-9_-]+$/', $recipeKey)
    || !is_file(__DIR__ . '/../pages/recipes/' . $recipeKey . '.php')) {
    fail('Unknown recipe.', 404);
}

$section = (string) ($request['section'] ?? '');
$data = $request['data'] ?? null;
$clean = null;

switch ($section) {
    case 'nutrition':
        if (!is_array($data)) fail('Nutrition data is missing.');
        $standard = [];
        foreach (nutrition_schema() as $group) {
            foreach ($group['items'] as $item) {
                $standard[$item['key']] = clean_number($data['nutrition'][$item['key']] ?? null, $item['label']);
            }
        }
        $custom = [];
        foreach (($data['custom_nutrition'] ?? []) as $item) {
            if (!is_array($item)) continue;
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') continue;               // unnamed rows are dropped
            $name = limit($name, 60);
            $custom[] = [
                'name'  => $name,
                'unit'  => limit(trim((string) ($item['unit'] ?? '')), 20),
                'value' => clean_number($item['value'] ?? null, $name),
            ];
            if (count($custom) >= 60) break;
        }
        $clean = ['nutrition' => $standard, 'custom_nutrition' => $custom];
        break;

    case 'ingredients':
        if (!is_array($data)) fail('Ingredients data is missing.');
        $list = [];
        foreach ($data as $item) {
            $text = limit(trim((string) $item), 180);
            if ($text !== '') $list[] = $text;
            if (count($list) >= 200) break;
        }
        $clean = ['ingredients' => $list];
        break;

    case 'steps':
        if (!is_array($data)) fail('Steps data is missing.');
        $steps = [];
        foreach ($data as $i => $step) {
            if (!is_array($step)) continue;
            $image = trim((string) ($step['image'] ?? ''));
            if ($image !== '') {
                if (preg_match('#^data:image/(jpeg|png|webp|gif);base64,(.+)$#s', $image, $m)) {
                    if (strlen($image) > 3 * 1024 * 1024 || base64_decode($m[2], true) === false) {
                        fail('Step ' . ($i + 1) . ' has an invalid or oversized image.');
                    }
                } elseif (!preg_match('#^(https?://|\.{0,2}/)?[\w\-./%]+\.(jpe?g|png|webp|gif)$#i', $image)) {
                    fail('Step ' . ($i + 1) . ' has an unsupported image reference.');
                }
            }
            $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($step['id'] ?? ''));
            $steps[] = [
                'id'          => $id !== '' ? substr($id, 0, 64) : 'step-' . uniqid(),
                'title'       => limit(trim((string) ($step['title'] ?? '')), 120),
                'description' => limit((string) ($step['description'] ?? ''), 3000),
                'image'       => $image,
            ];
            if (count($steps) >= 100) break;
        }
        $clean = ['steps' => $steps];
        break;

    default:
        fail('Unknown section.');
}

/* ---- Write to the file that belongs to this kind of data ---- */
$kind = ['nutrition' => 'nutrition', 'ingredients' => 'ingredients', 'steps' => 'instructions'][$section];

if (!recipe_store_write($kind, $recipeKey, $clean)) {
    fail('The server could not write data/' . recipe_store_kinds()[$kind]['file'] . '. Check that the data folder is writable.', 500);
}

respond(200, ['ok' => true] + $clean);
