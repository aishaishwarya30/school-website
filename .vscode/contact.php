<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = htmlspecialchars($_POST['name']);
  $email = htmlspecialchars($_POST['email']);
  $message = nl2br(htmlspecialchars($_POST['message']));
} else {
  echo "🛑 Invalid request or file accessed directly.";
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Message Received</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header> <h1>Our School</h1> </header>
  <main style="max-width:600px;margin:auto;padding:40px;">
    <h2>Thank you for contacting us!</h2>
    <p><strong>Name:</strong> <?= $name ?></p>
    <p><strong>Email:</strong> <?= $email ?></p>
    <p><strong>Message:</strong><br><?= $message ?></p>
    <p><a href="contact.html">← Back to Contact Form</a></p>
  </main>
</body>
</html>
