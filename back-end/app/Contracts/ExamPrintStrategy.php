<?php
namespace App\Contracts;

interface ExamPrintStrategy
{
    public function handle(array $payload): array;
}
