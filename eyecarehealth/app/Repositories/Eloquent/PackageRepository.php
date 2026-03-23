<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Contracts\PackageRepositoryInterface;
use App\Models\Package;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

class PackageRepository implements PackageRepositoryInterface
{
    protected $model;

    public function __construct(Package $model)
    {
        $this->model = $model;
    }
    
    public function all(): Collection
    {
        return $this->model->with('exams')->get();
    }

    public function paginate(int $perPage, ?string $query = null)
    {
        $builder = $this->model->with('exams');
        if ($query) {
            $builder->where('name', 'like', "%{$query}%");
        }
        return $builder->paginate($perPage);
    }

    public function find(int $id): ?Model
    {
        return $this->model->with('exams')->find($id);
    }

    public function create(array $data): Model
    {
        $package = $this->model->create($data);
        
        if (array_key_exists('exams', $data)) {
            $package->exams()->sync($data['exams']);
        }
        return $package;
    }

    public function update(int $id, array $data): bool
    {
        $package = $this->model->find($id);
        if (!$package) {
            return false;
        }
        
        $updated = $package->update($data);
        
        if ($updated && isset($data['exams'])) {
            $package->exams()->sync($data['exams']);
        }
        
        return $updated;
        
    }

    public function delete(int $id): bool
    {
        $package = $this->model->find($id);
        if (!$package) {
            return false;
        }
        
        return $package->delete();
    }

}