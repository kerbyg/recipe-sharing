<?php 
$pageTitle = "Add Recipe"; 
include "../../includes/header.php"; 
require "../../db.php"; 
?>

<div class="container">
  <?php
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $title = trim($_POST['title']);
      $ingredients = trim($_POST['ingredients']);
      $instructions = trim($_POST['instructions']);

      if ($title && $ingredients && $instructions) {
          $stmt = $pdo->prepare("INSERT INTO recipes (title, ingredients, instructions, created_at) VALUES (?, ?, ?, NOW())");
          $stmt->execute([$title, $ingredients, $instructions]);
          echo "<div class='alert-success'>✅ Recipe added successfully!</div>";
      } else {
          echo "<div class='alert-error'>⚠️ Please fill in all fields.</div>";
      }
  }
  ?>

  <div class="card">
    <h2>Add a New Recipe</h2>
    <form method="post">
      <label for="title">Recipe Title</label>
      <input type="text" id="title" name="title" placeholder="Enter recipe title" required>

      <label for="ingredients">Ingredients</label>
      <textarea id="ingredients" name="ingredients" rows="4" placeholder="List ingredients..." required></textarea>

      <label for="instructions">Instructions</label>
      <textarea id="instructions" name="instructions" rows="6" placeholder="Write the cooking steps..." required></textarea>

      <button type="submit">Save Recipe</button>
    </form>
  </div>
</div>

<?php include "../../includes/footer.php"; ?>
