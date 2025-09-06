<?php
$baseUrl = "/recipe-sharing"; // <-- change if your folder name is different
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?= $pageTitle ?? "Recipe Sharing System" ?></title>
  <link rel="stylesheet" href="<?= $baseUrl ?>/includes/style.css">
</head>
<body>
  <header>
    <h1>🍲 Recipe Sharing System</h1>
    <nav>
      <a href="<?= $baseUrl ?>/index.php">Home</a>
      <a href="<?= $baseUrl ?>/modules/recipes/add_recipe.php">Add Recipe</a>
      <a href="<?= $baseUrl ?>/modules/recipes/view_recipes.php">View Recipes</a>
    </nav>
  </header>
  <main>
