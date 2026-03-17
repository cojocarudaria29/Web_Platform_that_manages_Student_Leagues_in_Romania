<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'])) {
    $username = $_POST['username'];

    if ($username === 'admin') {
        $_SESSION['role'] = 'admin';
    } elseif ($username === 'voluntar') {
        $_SESSION['role'] = 'voluntar';
    } else {
        $_SESSION['role'] = 'guest';
    }

    header("Location: index.php"); // intri în site-ul tău real
    exit();
}
?>
<!DOCTYPE html>
<html lang="ro">
<head>
  <meta charset="UTF-8">
  <title>Autentificare</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #cfe2f3, #6fa8dc);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .login-container {
      background-color: #f0f8ff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 51, 102, 0.3);
      width: 100%;
      max-width: 400px;
    }

    .login-container h2 {
      text-align: center;
      color: #084c8d;
      margin-bottom: 24px;
    }

    .login-container label {
      font-weight: 600;
      color: #084c8d;
      display: block;
      margin-bottom: 6px;
    }

    .login-container input[type="text"] {
      width: 100%;
      padding: 10px;
      margin-bottom: 18px;
      border: 1px solid #5a8dd0;
      border-radius: 6px;
    }

    .login-container button {
      width: 100%;
      padding: 12px;
      background-color: #0b3d91;
      color: white;
      font-weight: bold;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.3s ease;
    }

    .login-container button:hover {
      background-color: #084c8d;
    }

    .error-message {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <h2>Autentificare</h2>

    <?php if (isset($_GET['error'])): ?>
      <div class="error-message"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form action="" method="POST">
      <label for="username">Utilizator</label>
      <input type="text" id="username" name="username" required>

      <button type="submit">Conectează-te</button>
    </form>
  </div>

</body>
</html>
