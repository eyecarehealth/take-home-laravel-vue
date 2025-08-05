<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequestRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules() : array
    {
        return [
            'patient_id' => 'required|integer|exists:patients,id',
            'doctor_id' => 'required|integer|exists:doctors,id',
            'request_date' => 'required|date',
            'items' => 'required|array',
            'items.*.exam_id' => 'required_without:items.*.package_id|exists:exams,id',
            'items.*.package_id' => 'required_without:items.*.exam_id|exists:packages,id',
            'items.*.laterality' => 'nullable|in:AO,OD,OE',
            'items.*.comment' => 'nullable|string',
            'items.*.group' => 'nullable|in:Individual,Grupo 1,Grupo 2,Grupo 3,Grupo 4,Grupo 5',
        ];
    }
}
