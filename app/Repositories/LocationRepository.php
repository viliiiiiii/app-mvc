<?php

namespace App\Repositories;

class LocationRepository
{
    public function buildings(): array
    {
        return fetch_buildings();
    }

    public function roomsByBuilding(?int $buildingId): array
    {
        return fetch_rooms_by_building($buildingId);
    }
}
