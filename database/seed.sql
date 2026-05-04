USE pulseops;

INSERT INTO users (name, email, password_hash)
VALUES ('Demo Operator', 'demo@pulseops.test', '$2y$10$GM1Jp6je2pMYWQpDr2BTle8y0fTV4l6EtZmOXJJ8JW2uFYrtBK6sO');

INSERT INTO incidents (user_id, title, service_name, severity, status, impact_summary, opened_at, resolved_at)
VALUES
(1, 'Checkout rechaza pagos internacionales', 'Payments API', 'SEV-1', 'monitoring', 'Clientes fuera de Costa Rica no pueden completar compra.', NOW() - INTERVAL 3 HOUR, NULL),
(1, 'Latencia elevada en busqueda', 'Search Gateway', 'SEV-2', 'resolved', 'Tiempo de respuesta subio sobre 2.8s en horas pico.', NOW() - INTERVAL 2 DAY, NOW() - INTERVAL 1 DAY);

INSERT INTO timeline_events (incident_id, event_type, note)
VALUES
(1, 'detection', 'Alerta de conversion cae 18% en el embudo de pagos.'),
(1, 'mitigation', 'Se activa proveedor secundario para transacciones cross-border.'),
(2, 'learning', 'Indice cacheado redujo el p95 de busqueda a 740ms.');
