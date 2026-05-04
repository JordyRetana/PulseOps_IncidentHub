<?php

class IncidentController extends Controller
{
    public function store(): void
    {
        Auth::requireAuth();

        (new Incident())->create([
            'user_id' => Auth::user()['id'],
            'title' => trim($_POST['title']),
            'service_name' => trim($_POST['service_name']),
            'severity' => $_POST['severity'],
            'status' => 'investigating',
            'impact_summary' => trim($_POST['impact_summary']),
        ]);

        $this->redirect('/dashboard');
    }
}

