<?php

namespace App\Services;

use App\Helpers\ImageOptimizer;
use App\Models\Facility;
use App\Repositories\FacilityRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FacilityService
{
    public function __construct(protected FacilityRepository $repository) {}

    public function getActive(array $fields = ['*'])
    {
        return $this->repository->getActive($fields);
    }

    public function findById(int $id): Facility
    {
        return $this->repository->findById($id);
    }

    public function create(array $data): Facility
    {
        $path = $this->storeImage($data['image']);
        $data['image_path'] = $path;
        unset($data['image']);

        try {
            return $this->repository->create($data);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }
    }

    public function update(int $id, array $data): Facility
    {
        $facility = $this->repository->findById($id, ['id', 'image_path']);

        if (($data['image'] ?? null) instanceof UploadedFile) {
            $newPath = $this->storeImage($data['image']);
            $oldPath = $facility->image_path;
            $data['image_path'] = $newPath;

            try {
                $updated = $this->repository->update($id, $this->withoutUpload($data));
            } catch (\Throwable $exception) {
                Storage::disk('public')->delete($newPath);
                throw $exception;
            }

            if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            return $updated;
        }

        return $this->repository->update($id, $this->withoutUpload($data));
    }

    public function delete(int $id): void
    {
        $this->repository->delete($id);
    }

    private function storeImage(UploadedFile $image): string
    {
        $path = $image->store('facility_images', 'public');

        try {
            ImageOptimizer::optimize($path);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($path);
            throw $exception;
        }

        return $path;
    }

    private function withoutUpload(array $data): array
    {
        unset($data['image']);

        return $data;
    }
}
