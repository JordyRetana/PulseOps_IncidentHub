# PulseOps IncidentHub

## Idea creativa

PulseOps IncidentHub es una plataforma PHP MVC para equipos de producto, operaciones y soporte que necesitan coordinar incidentes criticos. Centraliza severidad, impacto, timeline, aprendizaje operativo y metricas como MTTR.

## Usuario objetivo

Startups SaaS, equipos DevOps, soporte tecnico avanzado y operaciones digitales que necesitan visibilidad durante interrupciones de servicio.

## Estructura

```text
PulseOps_IncidentHub/
  config/
  controllers/
  core/
  database/
  helpers/
  models/
  public/
  routes/
  views/
  assets/css/
  assets/js/
  assets/img/
```

## Flujo del sistema

1. El usuario se registra o inicia sesion.
2. Entra al command center con metricas de incidentes.
3. Registra una senal critica con servicio, severidad e impacto.
4. Visualiza incidentes activos y timeline operativo.
5. El equipo puede extender el sistema con postmortems, acciones y alertas.

## Base de datos

Tablas principales:

- `users`: autenticacion y perfil.
- `incidents`: incidente, severidad, estado, impacto y tiempos.
- `timeline_events`: eventos importantes durante la respuesta.
- `action_items`: tareas posteriores al incidente.

## Tecnologias

- PHP 8+
- MySQL
- PDO
- MVC simple
- HTML5, CSS3, JavaScript
- Sesiones PHP

## Como ejecutar

1. Crear la base con `database/schema.sql`.
2. Opcionalmente cargar `database/seed.sql`.
3. Configurar variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` o editar `config/database.php`.
4. Ejecutar:

```bash
php -S localhost:8000 -t public public/server.php
```

Demo seed:

- Email: `demo@pulseops.test`
- Password: `password`

## Mejoras futuras

- Webhooks con Slack/Discord.
- Timeline editable en tiempo real.
- Postmortem colaborativo.
- Graficos historicos de MTTR.
- Roles por equipo.
