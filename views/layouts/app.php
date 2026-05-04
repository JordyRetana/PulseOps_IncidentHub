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
        <div class="brand pulse"><span>⌁</span><div><strong>PulseOps</strong><small>IncidentHub</small></div></div>
        <nav>
          <a class="active">◉ Overview</a><a>△ Incidents <b>6</b></a><a>◎ Services</a><a>♧ Alerts</a><a>☏ On-call</a><a>▤ Reports</a><a>▱ Postmortems</a><a>□ Runbooks</a><a>⚭ Integrations</a><a>⚙ Settings</a>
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
