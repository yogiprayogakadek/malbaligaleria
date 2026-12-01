<?php

namespace App\Repositories;

use App\Models\Facility;

class FacilityRepository
{
    public function __construct(protected Facility $model) {}

    public function getActive(array $fields = ['*'])
    {
        return $this->model::select($fields)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    public function findById(int $id, array $fields = ['*']): Facility
    {
        return $this->model::select($fields)->findOrFail($id);
    }

    public function create(array $data): Facility
    {
        return $this->model::create($data);
    }

    public function update(int $id, array $data): Facility
    {
        $facility = $this->model::findOrFail($id);
        $facility->update($data);

        return $facility;
    }

    public function delete(int $id): void
    {
        $this->model::findOrFail($id)->delete();
    }
}
