<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Controller;
use App\Http\Request;
use App\Http\Response;
use App\Services\AuthService;

class DashboardController extends Controller
{
    public function __construct(
        App $app,
        Request $request,
        private AuthService $auth
    ) {
        parent::__construct($app, $request);
    }

    public function index(): Response
    {
        $this->auth->requireLogin();

        if (!$this->auth->can('view')) {
            return $this->forbidden();
        }

        $counts = analytics_counts();
        $priorityData = analytics_group("SELECT priority, COUNT(*) AS total FROM tasks GROUP BY priority");
        $statusData = analytics_group("SELECT status, COUNT(*) AS total FROM tasks GROUP BY status");
        $assigneeData = analytics_group("SELECT COALESCE(NULLIF(TRIM(assigned_to), ''), 'Unassigned') AS label, COUNT(*) AS total FROM tasks GROUP BY label ORDER BY total DESC LIMIT 10");
        $ageData = analytics_group("SELECT " . get_age_bucket_sql() . " AS bucket, COUNT(*) AS total FROM tasks t WHERE t.status <> 'done' GROUP BY bucket");
        $buildingData = analytics_group("SELECT b.name AS label, COUNT(*) AS total FROM tasks t JOIN buildings b ON b.id = t.building_id GROUP BY b.id ORDER BY total DESC LIMIT 10");
        $roomData = analytics_group("SELECT CONCAT(r.room_number, IF(r.label IS NULL OR r.label = '', '', CONCAT(' - ', r.label))) AS label, COUNT(*) AS total FROM tasks t JOIN rooms r ON r.id = t.room_id GROUP BY r.id ORDER BY total DESC LIMIT 10");

        return $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'counts' => $counts,
            'priorityData' => $priorityData,
            'statusData' => $statusData,
            'assigneeData' => $assigneeData,
            'ageData' => $ageData,
            'buildingData' => $buildingData,
            'roomData' => $roomData,
        ]);
    }
}
