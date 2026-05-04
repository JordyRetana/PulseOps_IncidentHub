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
      <?php $currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/dashboard', PHP_URL_PATH) ?: '/dashboard'; ?>
      <aside class="sidebar">
        <div class="brand pulse"><span>PO</span><div><strong>PulseOps</strong><small>IncidentHub</small></div></div>
        <nav>
          <?php
            $navItems = [
              '/dashboard' => ['Overview', ''],
              '/incidents' => ['Incidents', '6'],
              '/services' => ['Services', ''],
              '/alerts' => ['Alerts', ''],
              '/on-call' => ['On-call', ''],
              '/reports' => ['Reports', ''],
              '/postmortems' => ['Postmortems', ''],
              '/runbooks' => ['Runbooks', ''],
              '/integrations' => ['Integrations', ''],
              '/settings' => ['Settings', ''],
            ];
          ?>
          <?php foreach ($navItems as $path => [$label, $badge]): ?>
            <a href="<?= $path ?>" class="<?= $currentPath === $path ? 'active' : '' ?>">
              <?= htmlspecialchars($label) ?><?= $badge ? " <b>{$badge}</b>" : '' ?>
            </a>
          <?php endforeach; ?>
        </nav>
        <div class="system-card"><i></i><strong>System Status</strong><p>All Systems Operational</p><small>Last updated: 10:24:30</small></div>
      </aside>
    <?php endif; ?>
    <main class="<?= Auth::user() ? 'shell' : 'auth-shell' ?>">
      <?php require BASE_PATH . "/views/{$view}.php"; ?>
    </main>
    <script src="/assets/js/app.js"></script>
  </body>
</html>
