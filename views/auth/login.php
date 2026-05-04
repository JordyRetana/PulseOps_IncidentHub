<section class="auth-card">
  <div class="auth-brand">
    <span>PO</span>
    <div>
      <strong>PulseOps</strong>
      <small>IncidentHub</small>
    </div>
  </div>
  <p class="eyebrow">Incident intelligence</p>
  <h1>Coordina incidentes sin perder contexto.</h1>
  <p>Centraliza severidad, impacto, timeline y aprendizaje operativo en un solo panel.</p>

  <?php if (!empty($error)): ?><div class="alert"><strong>Error de acceso</strong><span><?= htmlspecialchars($error) ?></span></div><?php endif; ?>

  <form class="auth-form" method="POST" action="/login">
    <label>Email <input type="email" name="email" placeholder="demo@pulseops.test" required></label>
    <label>Password <input type="password" name="password" placeholder="Tu password" required></label>
    <button class="primary-action">Entrar al command center</button>
  </form>
  <p class="auth-switch">No tienes cuenta? <a href="/register">Crear cuenta nueva</a></p>
</section>
