<?php
session_start();
require_once 'config.php';

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $err = "Please enter both email and password.";
    } else {

        $stmt = $mysqli->prepare("SELECT id, fullname, password_hash FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {

            $stmt->bind_result($id, $fullname, $password_hash);
            $stmt->fetch();

            if (!empty($password_hash) && password_verify($password, $password_hash)) {

                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $fullname;

                session_regenerate_id(true);

                echo "SUCCESS";
                exit;

            } else {
                $err = "Invalid password.";
            }

        } else {
            $err = "No account found for this email.";
        }

        $stmt->close();
    }

   
}

// After successful login


?>
