<?php

namespace App\Repositories;

use App\Models\Exam;
use App\Repositories\Contracts\IExamRepository;
use App\UnitOfWork\UnitOfWork;

/**
 * @extends BaseRepository<Exam>
 */
class ExamRepository extends BaseRepository implements IExamRepository
{
    public function __construct(Exam $model, UnitOfWork $uow)
    {
        parent::__construct($model, $uow);
    }
}
