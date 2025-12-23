<?php
// profile.php
session_start();
require_once 'config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_name = $_SESSION['user_name'] ?? 'User';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Profile — MindBloom Path</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Inter,Arial;background:#f6fffb;padding:20px}
    .box{max-width:700px;margin:40px auto;background:white;padding:20px;border-radius:12px;box-shadow:0 8px 30px rgba(0,0,0,0.06)}
    a{color:#2f9d77;text-decoration:none}
  </style>
</head>
<body>
  <div class="box">
    <h2>Welcome, <?=htmlspecialchars($user_name)?></h2>
    <p>You're logged in. This is a protected page.</p>

    
    <p><a href="index.html">Back to site</a></p>
  </div>
</body>
</html>
