<?php
declare(strict_types=1);

require_once __DIR__ . '/lib.php';

require_login();
$user = current_user();
if (!$user) {
    // Session exists but user missing/deleted.
    redirect('/SnehaWTAssignment/logout.php');
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard</title>
    <link rel="stylesheet" href="/SnehaWTAssignment/assets/style.css" />
  </head>
  <body>
    <main class="page">
      <section class="card">
        <header class="card__header">
          <h1>Dashboard</h1>
          <p class="muted">You’re logged in.</p>
        </header>

        <div class="kv">
          <div class="kv__row">
            <div class="kv__k">Name</div>
            <div class="kv__v"><?= htmlspecialchars((string)$user['name'], ENT_QUOTES, 'UTF-8') ?></div>
          </div>
          <div class="kv__row">
            <div class="kv__k">Email</div>
            <div class="kv__v"><?= htmlspecialchars((string)$user['email'], ENT_QUOTES, 'UTF-8') ?></div>
          </div>
          <div class="kv__row">
            <div class="kv__k">Joined</div>
            <div class="kv__v"><?= htmlspecialchars((string)$user['created_at'], ENT_QUOTES, 'UTF-8') ?></div>
          </div>
        </div>

        <div class="actions">
          <a class="btn" href="/SnehaWTAssignment/logout.php">Log out</a>
        </div>
      </section>
    </main>
  </body>
</html>

