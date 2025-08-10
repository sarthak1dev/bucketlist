<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BucketListr | Browse Dreams</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script>
    function vote(id) {
      fetch('vote.php?id=' + id)
        .then(() => location.reload());
    }
  </script>
</head>
<body>
  <div class="container my-5">
    <h1 class="text-center mb-4">📜 Bucket List Goals</h1>
    <div class="mb-3 text-end">
      <a href="index.php" class="btn btn-outline-primary">➕ Add Another</a>
    </div>
    <?php
    $result = $conn->query("SELECT * FROM goals ORDER BY votes DESC, created_at DESC");
    while ($row = $result->fetch_assoc()):
    ?>
      <div class="card shadow-sm mb-3 goal-card">
        <div class="card-body">
          <h5><?= htmlspecialchars($row['goal_text']); ?></h5>
          <small class="text-muted">Category: <?= $row['category']; ?> | Submitted on <?= $row['created_at']; ?></small>
          <div class="mt-2">
            <button onclick="vote(<?= $row['id']; ?>)" class="btn btn-sm btn-success">👍 <?= $row['votes']; ?></button>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</body>
</html>