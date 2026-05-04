<header class="hero">
  <div>
    <p class="eyebrow">Command center</p>
    <h1>Hola, <?= htmlspecialchars(Auth::user()['name']) ?>. Estado operativo en tiempo real.</h1>
  </div>
  <span class="live">Live response</span>
</header>

<section class="metrics">
  <article><span>Incidentes</span><strong><?= (int) $metrics['total'] ?></strong></article>
  <article><span>Resueltos</span><strong><?= (int) $metrics['resolved'] ?></strong></article>
  <article><span>Criticos</span><strong><?= (int) $metrics['critical'] ?></strong></article>
  <article><span>MTTR</span><strong><?= (int) $metrics['avg_minutes'] ?>m</strong></article>
</section>

<section class="grid">
  <article class="panel">
    <div class="panel-head">
      <div>
        <p class="eyebrow">Nuevo incidente</p>
        <h2>Registrar senal critica</h2>
      </div>
    </div>
    <form method="POST" action="/incidents">
      <label>Titulo <input name="title" placeholder="Checkout no procesa pagos" required></label>
      <label>Servicio <input name="service_name" placeholder="Payments API" required></label>
      <label>Severidad
        <select name="severity">
          <option>SEV-1</option>
          <option>SEV-2</option>
          <option>SEV-3</option>
        </select>
      </label>
      <label>Impacto <textarea name="impact_summary" rows="4" required></textarea></label>
      <button>Crear incidente</button>
    </form>
  </article>

  <article class="panel">
    <div class="panel-head">
      <div>
        <p class="eyebrow">Operaciones</p>
        <h2>Incidentes activos</h2>
      </div>
    </div>
    <div class="cards">
      <?php foreach ($incidents as $incident): ?>
        <div class="incident">
          <span><?= htmlspecialchars($incident['severity']) ?></span>
          <strong><?= htmlspecialchars($incident['title']) ?></strong>
          <p><?= htmlspecialchars($incident['service_name']) ?> | <?= htmlspecialchars($incident['status']) ?></p>
          <small><?= htmlspecialchars($incident['impact_summary']) ?></small>
        </div>
      <?php endforeach; ?>
      <?php if (!$incidents): ?><p class="empty">Sin incidentes registrados todavia.</p><?php endif; ?>
    </div>
  </article>
</section>

<section class="panel">
  <p class="eyebrow">Timeline reciente</p>
  <h2>Aprendizaje operativo</h2>
  <div class="timeline">
    <?php foreach ($events as $event): ?>
      <div><strong><?= htmlspecialchars($event['title']) ?></strong><p><?= htmlspecialchars($event['note']) ?></p></div>
    <?php endforeach; ?>
    <?php if (!$events): ?><p class="empty">Cuando agregues eventos al timeline apareceran aqui.</p><?php endif; ?>
  </div>
</section>

