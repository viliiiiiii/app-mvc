<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Controller;
use App\Http\Request;
use App\Http\Response;
use App\Repositories\LocationRepository;
use App\Repositories\TaskRepository;
use App\Services\AuthService;

class TaskController extends Controller
{
    public function __construct(
        App $app,
        Request $request,
        private AuthService $auth,
        private TaskRepository $tasks,
        private LocationRepository $locations
    ) {
        parent::__construct($app, $request);
    }

    public function index(): Response
    {
        $this->auth->requireLogin();
        if (!$this->auth->can('view')) {
            return $this->forbidden();
        }

        $filters = get_filter_values();
        $page = max(1, (int)$this->request->query('page', 1));
        $perPage = 30;
        $sort = (string)$this->request->query('sort', 'id');
        $direction = (string)$this->request->query('direction', 'DESC');
        $total = 0;

        $tasks = $this->tasks->paginate($filters, $sort, $direction, $perPage, ($page - 1) * $perPage, $total);
        $taskIds = array_column($tasks, 'id');
        $photos = $taskIds ? $this->tasks->photosForTasks($taskIds) : [];
        $buildings = $this->locations->buildings();
        $rooms = $filters['building_id'] ? $this->locations->roomsByBuilding((int)$filters['building_id']) : [];

        $query = $_GET;
        unset($query['page']);
        $baseQuery = http_build_query(array_filter($query, fn($value) => $value !== '' && $value !== []));
        $pages = (int)ceil($total / $perPage);

        $allStatuses = get_statuses();
        $allPriorities = get_priorities();

        $csrfName = defined('CSRF_TOKEN_NAME') ? CSRF_TOKEN_NAME : '_csrf';
        $csrfToken = csrf_token();

        return $this->view('tasks/index', [
            'title' => 'Tasks',
            'filters' => $filters,
            'tasks' => $tasks,
            'photos' => $photos,
            'buildings' => $buildings,
            'rooms' => $rooms,
            'page' => $page,
            'pages' => $pages,
            'perPage' => $perPage,
            'total' => $total,
            'sort' => $sort,
            'direction' => $direction,
            'baseQuery' => $baseQuery,
            'query' => $query,
            'allStatuses' => $allStatuses,
            'allPriorities' => $allPriorities,
            'csrfName' => $csrfName,
            'csrfToken' => $csrfToken,
        ]);
    }

    public function quickUpdate(): Response
    {
        $this->auth->requireLogin();
        if (!$this->auth->can('edit')) {
            return $this->forbidden();
        }

        if (!$this->request->isPost()) {
            return $this->json(['error' => 'Invalid method'], 405);
        }

        if (!verify_csrf_token($this->request->input(CSRF_TOKEN_NAME))) {
            return $this->json(['error' => 'Invalid CSRF token'], 422);
        }

        $ids = array_filter(array_map('intval', explode(',', (string)$this->request->input('selected', ''))));
        if (!$ids) {
            return $this->json(['error' => 'No tasks selected'], 422);
        }

        $fields = [];
        $allowed = ['status', 'priority', 'assigned_to', 'due_date'];
        foreach ($allowed as $field) {
            $value = $this->request->input($field, null);
            switch ($field) {
                case 'assigned_to':
                    if ($value === null) {
                        break;
                    }
                    $fields[$field] = trim((string)$value);
                    break;
                case 'due_date':
                    if ($value === null) {
                        break;
                    }
                    $fields[$field] = $value === '' ? null : $value;
                    break;
                default:
                    if ($value !== null && $value !== '') {
                        $fields[$field] = $value;
                    }
            }
        }

        if (!$fields) {
            return $this->json(['error' => 'No changes supplied'], 422);
        }

        $updated = 0;
        foreach ($ids as $id) {
            $task = $this->tasks->find($id);
            if (!$task) {
                continue;
            }

            $payload = array_merge($task, $fields);
            $errors = [];
            if (!validate_task_payload($payload, $errors)) {
                continue;
            }

            $this->tasks->update($id, $payload);
            $updated++;
        }

        return $this->json(['updated' => $updated]);
    }
}
