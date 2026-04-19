<?php
declare(strict_types=1);

require_once __DIR__ . '/lib.php';

start_session();
if (is_logged_in()) {
    redirect('/SnehaWTAssignment/dashboard.php');
}

$errors = [];
$old = ['name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_csrf();

    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $confirm = (string)($_POST['confirm_password'] ?? '');

    $old['name'] = $name;
    $old['email'] = $email;

    if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Name must be between 2 and 100 characters.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (mb_strlen($password) < 8) {
        $errors[] = 'Password must be at least 8 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (!$errors) {
        $conn = db();
        $stmt = $conn->prepare('INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)');
        if (!$stmt) {
            $errors[] = 'Something went wrong. Please try again.';
        } else {
            $emailLower = mb_strtolower($email);
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bind_param('sss', $name, $emailLower, $hash);
            $ok = $stmt->execute();
            $errno = $stmt->errno;
            $stmt->close();

            if ($ok) {
                redirect('/SnehaWTAssignment/login.php?registered=1');
            } elseif ($errno === 1062) {
                $errors[] = 'That email is already registered. Try logging in.';
            } else {
                $errors[] = 'Registration failed. Please try again.';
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
    <title>Register</title>
    <link rel="stylesheet" href="/SnehaWTAssignment/assets/style.css" />
    <script defer src="/SnehaWTAssignment/assets/app.js"></script>
  </head>
  <body>
    <main class="page">
      <section class="card">
        <header class="card__header">
          <h1>Create account</h1>
          <p class="muted">Register to access your dashboard.</p>
        </header>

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
            <span class="field__label">Name</span>
            <input class="field__input" type="text" name="name" autocomplete="name" required minlength="2" maxlength="100"
              value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>" />
            <span class="field__error" data-error-for="name"></span>
          </label>

          <label class="field">
            <span class="field__label">Email</span>
            <input class="field__input" type="email" name="email" autocomplete="email" required maxlength="190"
              value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>" />
            <span class="field__error" data-error-for="email"></span>
          </label>

          <label class="field">
            <span class="field__label">Password</span>
            <input class="field__input" type="password" name="password" autocomplete="new-password" required minlength="8" />
            <span class="field__hint">Use at least 8 characters.</span>
            <span class="field__error" data-error-for="password"></span>
          </label>

          <label class="field">
            <span class="field__label">Confirm password</span>
            <input class="field__input" type="password" name="confirm_password" autocomplete="new-password" required minlength="8" />
            <span class="field__error" data-error-for="confirm_password"></span>
          </label>

          <button class="btn btn--primary" type="submit">Create account</button>

          <p class="muted center">
            Already have an account?
            <a href="/SnehaWTAssignment/login.php">Log in</a>
          </p>
        </form>
      </section>
    </main>
  </body>
</html>

