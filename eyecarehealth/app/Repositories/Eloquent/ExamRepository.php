<?php

namespace App\Repositories\Eloquent;

use App\Models\Exam;
use App\Repositories\Contracts\ExamRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ExamRepository implements ExamRepositoryInterface
{
    protected $model;

    public function __construct(Exam $model)
    {
        $this->model = $model;
    }

    public function all(): Collection
    {
        return $this->model->orderBy('name')->get();
    }

    public function find(int $id): ?Model
    {
        return $this->model->find($id);
    }

    public function create(array $data): Model
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): bool
    {
        $exam = $this->model->find($id);

        if (!$exam) {
            return false;
        }
        return $exam->update($data);
    }

    public function delete(int $id): bool
    {
        $exam = $this->model->find($id);

        if (!$exam) {
            return false;
        }

        return $exam->delete();
    }

    public function paginate(int $perPage, ?string $query = null)
    {
        $builder = $this->model->newQuery();
        if ($query) {
            $builder->where('name', 'like', "%{$query}%");
        }
        return $builder->paginate($perPage);
    }

    public function getGroups(): array
    {
        $type = DB::select("SHOW COLUMNS FROM exams WHERE Field = 'group'")[0]->Type;
        
        preg_match('/^enum\((.*)\)$/', $type, $matches);
        
        return array_map(function($value){
            return trim($value, "'");
        }, explode(',', $matches[1]));
    }
}