<?php

namespace Database\Seeders;

use App\Enums\GroupEnum;
use App\Enums\LateralityEnum;
use App\Models\Exam;
use App\Models\Package;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $mapeamento = Exam::create([
            'name' => 'Mapeamento de Retina',
            'laterality' => LateralityEnum::AO,
            'comment' => 'Dilatar pupila 30 minutos antes',
            'group' => GroupEnum::GRUPO_1,
        ]);

        $tonometria = Exam::create([
            'name' => 'Tonometria',
            'laterality' => LateralityEnum::AO,
            'comment' => 'Medição da pressão intraocular',
            'group' => GroupEnum::GRUPO_1,
        ]);

        $pacoteOftalmo = Package::create([
            'name' => 'Checkup Oftalmológico Básico',
            'observations' => 'Paciente deve vir acompanhado devido à dilatação da pupila.',
        ]);

        $pacoteOftalmo->exams()->attach([
            $mapeamento->id,
            $tonometria->id
        ]);
    }
}
