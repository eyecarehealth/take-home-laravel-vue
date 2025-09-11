<?php

return [
    /*
    |--------------------------------------------------------------------------
    | API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration settings for the API endpoints
    |
    */

    'pagination' => [
        'default_per_page' => 20,
        'max_per_page' => 100,
    ],

    'limits' => [
        'exams_list_limit' => 100,
        'packages_list_limit' => 100,
    ],

    'validation' => [
        'exam' => [
            'name' => 'required|string|max:255',
            'laterality' => 'nullable|in:OD,OE,AO',
            'comment' => 'nullable|string',
            'group' => 'required|in:Individual,Grupo 1,Grupo 2,Grupo 3,Grupo 4,Grupo 5',
        ],
        'package' => [
            'name' => 'required|string|max:255',
            'observations' => 'nullable|string',
            'exams' => 'required|array',
            'exams.*.id' => 'required|exists:exams,id',
            'exams.*.name' => 'required|string',
            'exams.*.laterality' => 'nullable|string',
            'exams.*.comment' => 'nullable|string',
            'exams.*.group' => 'nullable|string'
        ],
        'pdf' => [
            'selectedExams' => 'array',
            'selectedPackages' => 'array',
            'patient_name' => 'string|nullable',
            'doctor_name' => 'string|nullable',
            'doctor_crm' => 'string|nullable',
        ]
    ],

    'timeouts' => [
        'standard' => 5000,
        'pdf_generation' => 30000,
    ],
];
