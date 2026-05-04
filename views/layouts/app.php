<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? APP_NAME) ?> | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="/assets/css/app.css">
  </head>
  <body>
    <?php if (Auth::user()): ?>
      <aside class="sidebar">
        <div class="brand"><span>PO</span><strong>PulseOps</strong></div>
        <nav>
          <a href="/dashboard">Command center</a>
        </nav>
        <form method="POST" action="/logout">
          <button class="ghost">Salir</button>
        </form>
      </aside>
    <?php endif; ?>

    <main class="<?= Auth::user() ? 'shell' : 'auth-shell' ?>">
      <?php require BASE_PATH . "/views/{$view}.php"; ?>
    </main>
    <script src="/assets/js/app.js"></script>
  </body>
</html>

