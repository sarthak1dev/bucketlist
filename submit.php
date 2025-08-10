<?php
include 'db.php';

function clean($data) {
  return htmlspecialchars(trim($data));
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $goal = clean($_POST['goal_text']);
  $category = clean($_POST['category']);
  $stmt = $conn->prepare("INSERT INTO goals (goal_text, category) VALUES (?, ?)");
  $stmt->bind_param("ss", $goal, $category);
  $stmt->execute();
  $stmt->close();
}

header("Location: browse.php");
exit();
?>