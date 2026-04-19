<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$missingDb = isset($_GET['missing_db']) && $_GET['missing_db'] === '1';
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Only create DB/tables if user explicitly clicks the button.
    $doCreate = isset($_POST['create']) && $_POST['create'] === '1';
    if ($doCreate) {
        mysqli_report(MYSQLI_REPORT_OFF);

       $server = @new mysqli(DB_HOST, DB_USER, DB_PASS, '', 3307);
        if ($server->connect_errno) {
            $error = 'Cannot connect to MySQL server. Check XAMPP MySQL is running and credentials in config.php.';
        } else {
            $dbName = DB_NAME;
            $dbNameSql = str_replace('`', '``', $dbName);

            $ok = $server->query("CREATE DATABASE IF NOT EXISTS `{$dbNameSql}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            if (!$ok) {
                $error = 'Failed to create database. Create it manually in phpMyAdmin.';
            } else {
                $server->select_db($dbName);
                $schemaPath = __DIR__ . '/sql/schema.sql';
                $schema = is_file($schemaPath) ? file_get_contents($schemaPath) : '';
                if ($schema === '' || $schema === false) {
                    $error = 'Schema file not found: sql/schema.sql';
                } else {
                    // Split by semicolon at end of statements (good enough for this simple schema).
                    $statements = array_filter(array_map('trim', preg_split('/;\s*[\r\n]+/', $schema) ?: []));
                    $allOk = true;
                    foreach ($statements as $sql) {
                        if ($sql === '' || str_starts_with($sql, '--')) {
                            continue;
                        }
                        if (!$server->query($sql)) {
                            $allOk = false;
                            break;
                        }
                    }

                    if ($allOk) {
                        $message = 'Database and table created. You can now use Login/Register.';
                    } else {
                        $error = 'Database created, but schema import failed. Import sql/schema.sql via phpMyAdmin.';
                    }
                }
            }

            $server->close();
        }
    }
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Setup</title>
    <link rel="stylesheet" href="/SnehaWTAssignment/assets/style.css" />
  </head>
  <body>
    <main class="page">
      <section class="card">
        <header class="card__header">
          <h1>Setup</h1>
          <p class="muted">Configure the MySQL database for this project.</p>
        </header>

        <?php if ($missingDb): ?>
          <div class="alert alert--error" role="alert">
            Database <b><?= h(DB_NAME) ?></b> was not found.
          </div>
        <?php endif; ?>

        <?php if ($message): ?>
          <div class="alert alert--success" role="status">
            <?= h($message) ?>
          </div>
        <?php endif; ?>

        <?php if ($error): ?>
          <div class="alert alert--error" role="alert">
            <?= h($error) ?>
          </div>
        <?php endif; ?>

        <div class="kv">
          <div class="kv__row">
            <div class="kv__k">Host</div>
            <div class="kv__v"><?= h(DB_HOST) ?></div>
          </div>
          <div class="kv__row">
            <div class="kv__k">User</div>
            <div class="kv__v"><?= h(DB_USER) ?></div>
          </div>
          <div class="kv__row">
            <div class="kv__k">Database</div>
            <div class="kv__v"><?= h(DB_NAME) ?></div>
          </div>
        </div>

        <div class="actions" style="flex-direction:column; align-items:stretch;">
          <form method="post">
            <input type="hidden" name="create" value="1" />
            <button class="btn btn--primary" type="submit">Create database + table (one time)</button>
          </form>

          <div class="alert" role="note">
            If you don’t want auto-creation, skip the button and do it manually in phpMyAdmin:
            <div style="margin-top:8px;" class="muted">
              Create database <b><?= h(DB_NAME) ?></b> → import <b>sql/schema.sql</b>
            </div>
          </div>

          <a class="btn" href="/SnehaWTAssignment/login.php">Go to Login</a>
        </div>
      </section>
    </main>
  </body>
</html>

