<?php

namespace App\Controllers;

use App\Core\App;
use App\Core\Controller;
use App\Http\Request;
use App\Http\Response;
use App\Repositories\LocationRepository;
use App\Services\AuthService;
use PDO;
use PDOException;

class RoomController extends Controller
{
    public function __construct(
        App $app,
        Request $request,
        private AuthService $auth,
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

        if ($this->request->query('action') === 'by_building') {
            $buildingId = (int)$this->request->query('id', 0);
            $rooms = $this->locations->roomsByBuilding($buildingId);
            $formatted = array_map(static fn(array $room) => [
                'id' => $room['id'],
                'label' => $room['room_number'] . ($room['label'] ? ' - ' . $room['label'] : ''),
                'room_number' => $room['room_number'],
            ], $rooms);

            return $this->json($formatted);
        }

        $errors = [];
        $pdo = get_pdo();

        if ($this->request->isPost()) {
            if (!$this->auth->can('edit')) {
                return $this->forbidden();
            }

            if (!verify_csrf_token($this->request->input(CSRF_TOKEN_NAME))) {
                $errors['csrf'] = 'Invalid CSRF token.';
            } elseif ($this->request->input('add_building')) {
                $name = trim((string)$this->request->input('name', ''));
                if ($name === '') {
                    $errors['building'] = 'Name required.';
                } else {
                    $stmt = $pdo->prepare('INSERT INTO buildings (name) VALUES (?)');
                    $stmt->execute([$name]);
                    return $this->redirectWithMessage('rooms.php', 'Building added.');
                }
            } elseif ($this->request->input('delete_building')) {
                $buildingId = (int)$this->request->input('delete_building');
                $stmt = $pdo->prepare('DELETE FROM buildings WHERE id = ?');
                $stmt->execute([$buildingId]);
                return $this->redirectWithMessage('rooms.php', 'Building removed.');
            } elseif ($this->request->input('add_room')) {
                $buildingId = (int)$this->request->input('building_id');
                $roomNumber = trim((string)$this->request->input('room_number', ''));
                $label = trim((string)$this->request->input('label', '')) ?: null;
                if (!$buildingId || $roomNumber === '') {
                    $errors['room'] = 'Building and room number required.';
                } else {
                    try {
                        $stmt = $pdo->prepare('INSERT INTO rooms (building_id, room_number, label) VALUES (?, ?, ?)');
                        $stmt->execute([$buildingId, $roomNumber, $label]);
                        return $this->redirectWithMessage('rooms.php', 'Room added.');
                    } catch (PDOException $exception) {
                        $errors['room'] = 'Room already exists for building.';
                    }
                }
            } elseif ($this->request->input('delete_room')) {
                $roomId = (int)$this->request->input('delete_room');
                $stmt = $pdo->prepare('DELETE FROM rooms WHERE id = ?');
                $stmt->execute([$roomId]);
                return $this->redirectWithMessage('rooms.php', 'Room removed.');
            }
        }

        $buildings = $pdo->query('SELECT * FROM buildings ORDER BY name')->fetchAll(PDO::FETCH_ASSOC);
        $roomsByBuilding = [];
        if ($buildings) {
            $buildingIds = array_column($buildings, 'id');
            if ($buildingIds) {
                $placeholders = implode(',', array_fill(0, count($buildingIds), '?'));
                $stmt = $pdo->prepare("SELECT r.*, b.name AS building_name FROM rooms r JOIN buildings b ON b.id = r.building_id WHERE r.building_id IN ($placeholders) ORDER BY b.name, r.room_number");
                $stmt->execute($buildingIds);
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $roomsByBuilding[$row['building_id']][] = $row;
                }
            }
        }

        return $this->view('rooms/index', [
            'title' => 'Buildings & Rooms',
            'errors' => $errors,
            'buildings' => $buildings,
            'roomsByBuilding' => $roomsByBuilding,
        ]);
    }
}
