<?php
include 'db.php';
if (isset($_GET['id'])) {
  $id = (int) $_GET['id'];
  $conn->query("UPDATE goals SET votes = votes + 1 WHERE id = $id");
}
?>