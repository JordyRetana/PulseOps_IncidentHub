<?php

class PageController extends Controller
{
    private array $pages = [
        'incidents' => [
            'title' => 'Incidents',
            'summary' => 'Operaciones activas para priorizar, asignar y resolver incidentes por servicio.',
            'metrics' => [['Critical', '2'], ['High', '3'], ['Mean age', '41m'], ['Assigned', '6']],
            'columns' => ['ID', 'Incident', 'Service', 'Owner', 'Status'],
            'rows' => [
                ['INC-2025-1042', 'Checkout service is down', 'Checkout', 'Platform Team', 'Active'],
                ['INC-2025-1041', 'Database replication lag high', 'Database', 'Data Team', 'Active'],
                ['INC-2025-1038', 'Payment gateway errors', 'Payments', 'Payments Team', 'Investigating'],
                ['INC-2025-1037', 'Mobile API error rate high', 'Mobile API', 'App Team', 'Monitoring'],
            ],
        ],
        'services' => [
            'title' => 'Services',
            'summary' => 'Mapa de salud por servicio, dependencias criticas y cambios recientes.',
            'metrics' => [['Operational', '9'], ['Degraded', '4'], ['Down', '1'], ['SLO avg.', '98.7%']],
            'columns' => ['Service', 'Tier', 'Health', 'SLO', 'Last deploy'],
            'rows' => [
                ['Checkout', 'Tier 1', 'Down', '91.2%', 'Today 09:10'],
                ['Database', 'Tier 1', 'Degraded', '95.8%', 'Yesterday'],
                ['Search', 'Tier 2', 'Degraded', '97.1%', 'May 23'],
                ['Email', 'Tier 3', 'Operational', '99.9%', 'May 21'],
            ],
        ],
        'alerts' => [
            'title' => 'Alerts',
            'summary' => 'Alertas recientes agrupadas por severidad, ruido y regla de monitoreo.',
            'metrics' => [['Triggered', '23'], ['Muted', '4'], ['Escalated', '7'], ['Noise', '18%']],
            'columns' => ['Rule', 'Severity', 'Service', 'Count', 'Action'],
            'rows' => [
                ['HTTP 5xx above baseline', 'Critical', 'Checkout', '8', 'Escalated'],
                ['Replication lag', 'High', 'Database', '5', 'Assigned'],
                ['Queue depth high', 'Medium', 'Payments', '6', 'Watching'],
                ['Email retries', 'Low', 'Email', '4', 'Muted'],
            ],
        ],
        'on-call' => [
            'title' => 'On-call',
            'summary' => 'Turnos, escalaciones y disponibilidad del equipo operativo.',
            'metrics' => [['Primary', 'Ana'], ['Backup', 'Luis'], ['Rotation', 'Weekly'], ['Load', '72%']],
            'columns' => ['Engineer', 'Role', 'Window', 'Status', 'Handoff'],
            'rows' => [
                ['Ana Torres', 'Primary', '08:00 - 16:00', 'Available', 'Checkout context'],
                ['Luis Ramirez', 'Backup', '16:00 - 00:00', 'Available', 'DB watch'],
                ['Sofia Mendez', 'Manager', 'On demand', 'Standby', 'Escalation owner'],
            ],
        ],
        'reports' => [
            'title' => 'Reports',
            'summary' => 'Reportes ejecutivos de confiabilidad, tiempos de respuesta y tendencias.',
            'metrics' => [['Weekly report', 'Ready'], ['MTTR trend', '-9%'], ['SLO breach', '3'], ['Exports', '12']],
            'columns' => ['Report', 'Period', 'Owner', 'Status', 'Format'],
            'rows' => [
                ['Reliability Executive Summary', 'May 2025', 'Ops Team', 'Ready', 'PDF'],
                ['Incident Trend Analysis', 'Last 30 days', 'Platform', 'Draft', 'CSV'],
                ['SLO Review', 'Q2 2025', 'Leadership', 'Ready', 'PDF'],
            ],
        ],
        'postmortems' => [
            'title' => 'Postmortems',
            'summary' => 'Analisis posteriores al incidente con acciones correctivas y responsables.',
            'metrics' => [['Open', '4'], ['Approved', '8'], ['Actions', '17'], ['Overdue', '2']],
            'columns' => ['Incident', 'Root cause', 'Owner', 'Due date', 'Status'],
            'rows' => [
                ['INC-2025-1038', 'Gateway timeout config', 'Payments', 'May 28', 'In review'],
                ['INC-2025-1029', 'Missing cache fallback', 'Platform', 'May 30', 'Draft'],
                ['INC-2025-1018', 'Deploy rollback delay', 'Release', 'Jun 02', 'Approved'],
            ],
        ],
        'runbooks' => [
            'title' => 'Runbooks',
            'summary' => 'Guias operativas para resolver incidentes repetibles con pasos claros.',
            'metrics' => [['Published', '18'], ['Updated', '5'], ['Used 7d', '42'], ['Coverage', '86%']],
            'columns' => ['Runbook', 'Service', 'Owner', 'Updated', 'Confidence'],
            'rows' => [
                ['Checkout outage response', 'Checkout', 'Platform', 'Today', 'High'],
                ['Database failover', 'Database', 'Data', 'May 22', 'High'],
                ['Payment gateway rollback', 'Payments', 'Payments', 'May 18', 'Medium'],
            ],
        ],
        'integrations' => [
            'title' => 'Integrations',
            'summary' => 'Conectores para monitoreo, comunicacion y automatizacion de incidentes.',
            'metrics' => [['Connected', '7'], ['Pending', '2'], ['Webhooks', '14'], ['Health', '99%']],
            'columns' => ['Integration', 'Type', 'Status', 'Last sync', 'Owner'],
            'rows' => [
                ['Datadog', 'Monitoring', 'Connected', '2 min ago', 'Ops'],
                ['Slack', 'ChatOps', 'Connected', '1 min ago', 'Ops'],
                ['PagerDuty', 'Escalation', 'Connected', '4 min ago', 'SRE'],
                ['GitHub', 'Deployments', 'Pending', 'Setup needed', 'Release'],
            ],
        ],
        'settings' => [
            'title' => 'Settings',
            'summary' => 'Preferencias del workspace, politicas de escalacion y reglas de notificacion.',
            'metrics' => [['Workspace', 'Ops Team'], ['Timezone', 'CST'], ['Policy', 'Strict'], ['Audit', 'On']],
            'columns' => ['Setting', 'Current value', 'Scope', 'Updated by', 'Status'],
            'rows' => [
                ['Incident severity policy', 'Impact based', 'Global', 'Admin', 'Active'],
                ['Auto assignment', 'Enabled', 'Incidents', 'Admin', 'Active'],
                ['Executive digest', 'Every Friday', 'Reports', 'Ops Lead', 'Active'],
            ],
        ],
    ];

    public function show(string $slug): void
    {
        Auth::requireAuth();
        $page = $this->pages[$slug] ?? null;

        if (!$page) {
            http_response_code(404);
            $page = [
                'title' => 'Module not found',
                'summary' => 'La pagina solicitada no existe.',
                'metrics' => [],
                'columns' => [],
                'rows' => [],
            ];
        }

        $this->view('pages/show', [
            'title' => $page['title'],
            'page' => $page,
        ]);
    }
}
