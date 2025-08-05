<?php

namespace App\Services;

use App\Models\Request;
use App\Models\RequestItem;
use Illuminate\Support\Facades\DB;

class RequestService
{
    public function createRequest(array $data): Request
    {
        return DB::transaction(function () use ($data) {
            $request = Request::create([
                'patient_id' => $data['patient_id'],
                'doctor_id' => $data['doctor_id'],
                'request_date' => $data['request_date'],
            ]);

            foreach ($data['items'] as $item) {
                RequestItem::create([
                    'request_id' => $request->id,
                    'exam_id' => $item['exam_id'] ?? null,
                    'package_id' => $item['package_id'] ?? null,
                    'laterality' => $item['laterality'] ?? 'AO',
                    'comment' => $item['comment'] ?? null,
                    'group' => $item['group'] ?? 'Grupo 1',
                ]);
            }

            return $request->load('items');
        });
    }
}