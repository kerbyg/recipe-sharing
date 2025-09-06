<?php 
$pageTitle = "View Recipes"; 
include "../../includes/header.php"; 
require "../../db.php"; 
?>

<div class="container">
  <div class="card">
    <h2>All Recipes</h2>
  </div>

  <?php
  $stmt = $pdo->query("SELECT * FROM recipes ORDER BY created_at DESC");
  if ($stmt->rowCount() === 0) {
      echo "<div class='alert-error'>❌ No recipes found. Try adding one!</div>";
  }
  while ($recipe = $stmt->fetch()) {
      echo "<div class='card'>";
      echo "<h3>" . htmlspecialchars($recipe['title']) . "</h3>";
      echo "<p><strong>Ingredients:</strong><br>" . nl2br(htmlspecialchars($recipe['ingredients'])) . "</p>";
      echo "<p><strong>Instructions:</strong><br>" . nl2br(htmlspecialchars($recipe['instructions'])) . "</p>";
      echo "<p><em>Posted on " . date("F j, Y, g:i a", strtotime($recipe['created_at'])) . "</em></p>";
      echo "</div>";
  }
  ?>
</div>

<?php include "../../includes/footer.php"; ?>
