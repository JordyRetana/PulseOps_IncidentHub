<section class="auth-card">
  <div class="auth-brand">
    <span>PO</span>
    <div>
      <strong>PulseOps</strong>
      <small>IncidentHub</small>
    </div>
  </div>
  <p class="eyebrow">Crear workspace</p>
  <h1>Activa tu centro de respuesta.</h1>
  <form class="auth-form" method="POST" action="/register">
    <label>Nombre <input name="name" placeholder="Tu nombre" required></label>
    <label>Email <input type="email" name="email" placeholder="correo@empresa.com" required></label>
    <label>Password <input type="password" name="password" minlength="8" placeholder="Minimo 8 caracteres" required></label>
    <button class="primary-action">Crear workspace</button>
  </form>
  <p class="auth-switch">Ya tienes cuenta? <a href="/login">Iniciar sesion</a></p>
</section>
