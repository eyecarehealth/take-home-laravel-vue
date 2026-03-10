<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Exam;


class ExamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Exam::insert([
            [
                'name' => 'Acuidade Visual',
                'laterality' => 'AO',
                'comment' => 'Avaliação da retina',
                'group' => 'Grupo 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Campimetria',
                'laterality' => 'AO',
                'comment' => 'Avaliação de campo visual',
                'group' => 'Grupo 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Tomografia de Coerência Óptica',
                'laterality' => 'AO',
                'comment' => 'Análise da retina',
                'group' => 'Grupo 2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Paquimetria',
                'laterality' => 'AO',
                'comment' => 'Espessura da córnea',
                'group' => 'Grupo 3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Hemograma',
                'laterality' => null,
                'comment' => 'Análise do sangue',
                'group' => 'Grupo 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Glicemia',
                'laterality' => null,
                'comment' => 'Nível de glicose no sangue',
                'group' => 'Grupo 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ureia',
                'laterality' => null,
                'comment' => 'Nível de ureia no sangue',
                'group' => 'Grupo 1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Creatinina',
                'laterality' => null,
                'comment' => 'Nível de ureia no sangue',
                'group' => 'Grupo 1',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
