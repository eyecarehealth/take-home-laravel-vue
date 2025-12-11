<?php

namespace App\Services;

use App\Repositories\Contracts\IExamRepository;
use App\UnitOfWork\UnitOfWork;

class ExamService
{
    public function __construct(
        private IExamRepository $repo,
        private UnitOfWork $uow
    ) {}

    public function getAll()
    {
        return $this->repo->all();
    }

    public function create(array $data)
    {
        $exam = $this->repo->create($data);
        $this->uow->commit();
        return $exam;
    }

    public function update(int $id, array $data)
    {
        $exam = $this->repo->find($id);
        $updated = $this->repo->update($exam, $data);
        $this->uow->commit();
        return $updated;
    }

    public function delete(int $id)
    {
        $exam = $this->repo->find($id);
        $this->repo->delete($exam);
        $this->uow->commit();
    }
}
