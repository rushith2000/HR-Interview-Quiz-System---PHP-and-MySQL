<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Interview Result</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="assets/star-theme.css">
</head>
<body>
  <main class="card" style="max-width: 560px; margin: 0 auto; padding: 32px; text-align: center;">
    <img class="card-logo" src="assets/star-logo.jpg" alt="STAR logo">
    <h2>Interview Result</h2>

    <?php
    $name = $_GET['name'] ?? 'Candidate';
    $category = $_GET['category'] ?? 'Pending';
    ?>

    <p>Thank you, <b><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></b>.</p>
    <p>Your interview has been analyzed.</p>
    <h3>Predicted Employee Type: <span class="result"><?php echo htmlspecialchars($category, ENT_QUOTES, 'UTF-8'); ?></span></h3>

    <a href="index.php" class="btn btn-primary">Add Another Interview</a>
  </main>
</body>
</html>
