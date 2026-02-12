<?php
require_once "auth.php";

$role = $_SESSION["user"]["role"];
$message = ($role === "admin") ? "Welcome Admin" : "Welcome Encoder";
?>

<div class="nav">
  <a href="dashboard.php">Dashboard</a>
 ➜ <a href="categories.php">Categories</a>
  <a href="products.php">Products</a>
  <a href="logout.php" style="float:right;">Logout</a>
</div>

<div class="box" style="margin-top:16px;">
  <h2>Dashboard</h2>
  <p><strong><?= htmlspecialchars($message) ?></strong></p>
  <p>Logged in as: <?= htmlspecialchars($_SESSION["user"]["username"]) ?> (<?= htmlspecialchars($role) ?>)</p>
</div>
