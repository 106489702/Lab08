<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
  session_start();
  if (isset($_SESSION['user'])) {
    include 'header.inc';
    echo "<h2>Welcome, " . $_SESSION['user'] . "!</h2>";
    include 'footer.inc';
  } else {
    header('Location: login.php');
  }
?>
</body>
</html>