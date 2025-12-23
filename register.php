<?php
// register.php
session_start();
require_once 'config.php';

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password2 = $_POST['password2'] ?? '';
    $phone    = trim($_POST['phone'] ?? '');

    // basic validation
    if ($fullname === '') $errors[] = 'Full name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $password2) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        // check existing email
        $stmt = $mysqli->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email already registered. Please login or use another email.';
        } else {
            $stmt->close();
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $mysqli->prepare("INSERT INTO users (fullname, email, password_hash, phone) VALUES (?, ?, ?, ?)");
            $insert->bind_param('ssss', $fullname, $email, $password_hash, $phone);
            if ($insert->execute()) {
                $success = 'Registration successful — you can now log in.';
                // Optionally auto-login:
                // $_SESSION['user_id'] = $insert->insert_id;
            } else {
                $errors[] = 'Database error, please try again later.';
            }
            $insert->close();
        }
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Register — MindBloom Path</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <style>
    body{font-family:Inter,Arial;background:#f6fffb;padding:30px}
    .box{max-width:480px;margin:20px auto;background:#fff;padding:20px;border-radius:10px;box-shadow:0 8px 30px rgba(0,0,0,0.06)}
    input,button{width:100%;padding:10px;margin:8px 0;border-radius:8px;border:1px solid #dfeff0}
    button{background:#2f9d77;color:white;border:none;font-weight:700}
    .err{color:#b00020;margin:8px 0}
    .ok{color:#0a7a3f;margin:8px 0}
    a{color:#2f9d77;text-decoration:none}
  </style>
</head>
<body>
  <div class="box">
    <h2>Create account</h2>

    <?php if (!empty($errors)): ?>
      <div class="err">
        <?php foreach ($errors as $e) echo htmlspecialchars($e) . "<br>"; ?>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="ok"><?=htmlspecialchars($success)?> <br><a href="login.php">Go to login</a></div>
    <?php endif; ?>

    <form method="post" action="register.php" novalidate>
      <label>Full name</label>
      <input type="text" name="fullname" required value="<?=htmlspecialchars($_POST['fullname'] ?? '')?>">

      <label>Email</label>
      <input type="email" name="email" required value="<?=htmlspecialchars($_POST['email'] ?? '')?>">

      <label>Password</label>
      <input type="password" name="password" required>

      <label>Confirm password</label>
      <input type="password" name="password2" required>

      <label>Phone (optional)</label>
      <input type="text" name="phone" value="<?=htmlspecialchars($_POST['phone'] ?? '')?>">

      <button type="submit">Register</button>
    </form>

    <p style="margin-top:12px">Already have an account? <a href="login.php">Sign in</a></p>
  </div>
</body>
</html>
