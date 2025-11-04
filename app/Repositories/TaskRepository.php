<?php

namespace App\Repositories;

class TaskRepository
{
    /**
     * @param array<string, mixed> $filters
     * @return array<int, array<string, mixed>>
     */
    public function paginate(array $filters, string $sort, string $direction, int $limit, int $offset, int &$total): array
    {
        return fetch_tasks($filters, $sort, $direction, $limit, $offset, $total);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function photosForTasks(array $taskIds): array
    {
        return fetch_photos_for_tasks($taskIds);
    }

    public function find(int $id): ?array
    {
        return fetch_task($id);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function create(array $data): int
    {
        return insert_task($data);
    }

    /**
     * @param array<string, mixed> $data
     */
    public function update(int $id, array $data): void
    {
        update_task($id, $data);
    }

    public function delete(int $id): void
    {
        delete_task($id);
    }

    public function photos(int $taskId): array
    {
        return fetch_task_photos($taskId);
    }
}
