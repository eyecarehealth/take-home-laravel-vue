<?php

namespace App\Services\Exam;

use App\Models\Exam;

class ExamService
{
    public function all(int $pag = 10)
    {
        return Exam::query()->orderBy('id', 'desc')->paginate($pag);
    }

    public function create(array $data)
    {
        return Exam::create($data);
    }

    public function update(Exam $exam, array $data)
    {
        $exam->update($data);
        return $exam;
    }

    public function delete(Exam $exam)
    {
        $exam->delete();
    }
}