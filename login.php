<?php
declare(strict_types=1);

require_once __DIR__ . '/lib.php';

start_session();
if (is_logged_in()) {
    redirect('/SnehaWTAssignment/dashboard.php');
}

$errors = [];
$email = '';
$justRegistered = isset($_GET['registered']) && $_GET['registered'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($password === '') {
        $errors[] = 'Please enter your password.';
    }

    if (!$errors) {
        $conn = db();
        $stmt = $conn->prepare('SELECT id, password_hash, name, email FROM users WHERE email = ? LIMIT 1');
        if (!$stmt) {
            $errors[] = 'Something went wrong. Please try again.';
        } else {
            $emailLower = mb_strtolower($email);
            $stmt->bind_param('s', $emailLower);
            $stmt->execute();
            $res = $stmt->get_result();
            $row = $res ? $res->fetch_assoc() : null;
            $stmt->close();

            if (!$row || !is_array($row) || empty($row['password_hash'])) {
                $errors[] = 'Invalid email or password.';
            } elseif (!password_verify($password, (string)$row['password_hash'])) {
                $errors[] = 'Invalid email or password.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$row['id'];
                redirect('/SnehaWTAssignment/dashboard.php');
            }
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login</title>
    <link rel="stylesheet" href="/SnehaWTAssignment/assets/style.css" />
    <script defer src="/SnehaWTAssignment/assets/app.js"></script>
  </head>
  <body>
    <main class="page">
      <section class="card">
        <header class="card__header">
          <h1>Welcome back</h1>
          <p class="muted">Log in to continue.</p>
        </header>

        <?php if ($justRegistered): ?>
          <div class="alert alert--success" role="status">
            Account created. Please log in.
          </div>
        <?php endif; ?>

        <?php if ($errors): ?>
          <div class="alert alert--error" role="alert">
            <ul>
              <?php foreach ($errors as $e): ?>
                <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form class="form" method="post" novalidate data-validate>
          <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') ?>" />

          <label class="field">
            <span class="field__label">Email</span>
            <input class="field__input" type="email" name="email" autocomplete="email" required
              value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" />
            <span class="field__error" data-error-for="email"></span>
          </label>

          <label class="field">
            <span class="field__label">Password</span>
            <input class="field__input" type="password" name="password" autocomplete="current-password" required />
            <span class="field__error" data-error-for="password"></span>
          </label>

          <button class="btn btn--primary" type="submit">Log in</button>

          <p class="muted center">
            New here?
            <a href="/SnehaWTAssignment/register.php">Create an account</a>
          </p>
        </form>
      </section>
    </main>
  </body>
</html>

