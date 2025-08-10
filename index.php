<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BucketListr | Submit Goal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container my-5">
    <h1 class="text-center mb-4">🌟 BucketListr</h1>
    <div class="card p-4 shadow">
      <h4>Submit Your Dream</h4>
      <form action="submit.php" method="POST">
        <textarea name="goal_text" class="form-control mb-3" placeholder="What's one thing you want to do before you die?" required></textarea>
        <select name="category" class="form-control mb-3" required>
          <option value="Travel">Travel</option>
          <option value="Career">Career</option>
          <option value="Adventure">Adventure</option>
          <option value="Other">Other</option>
        </select>
        <button class="btn btn-primary w-100">Submit</button>
      </form>
      <div class="text-center mt-3">
        <a href="browse.php" class="btn btn-outline-secondary">Browse All Goals</a>
      </div>
    </div>
  </div>
</body>
</html>