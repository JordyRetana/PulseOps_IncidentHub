<?php

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();
        $incidentModel = new Incident();
        $userId = Auth::user()['id'];

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'metrics' => $incidentModel->metrics($userId),
            'incidents' => $incidentModel->allForUser($userId),
            'events' => (new TimelineEvent())->recentForUser($userId),
        ]);
    }
}

