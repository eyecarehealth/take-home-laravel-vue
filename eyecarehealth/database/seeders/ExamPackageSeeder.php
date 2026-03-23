<?php

namespace Database\Seeders;

use App\Models\Exam;
use App\Models\Package;
use Illuminate\Database\Seeder;

class ExamPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $exames = [
            'Biometria', 'Campimetria', 'Retinografia', 'Paquimetria', 
            'Gonioscopia', 'Acuidade Visual'
        ];

        $examesCriados = [];

        foreach ($exames as $nome) {
            $examesCriados[$nome] = Exam::create([
                'name' => $nome,
                'laterality' => 'AO',
                'comment' => '',
                'group' => 'Grupo 1'
            ]);
        }

        $pacote1 = Package::create([
            'name' => 'Avaliação Basica',
            'observations' => 'Avaliação de rotina',

        ]);

        $pacote1->exams()->attach([
            $examesCriados['Biometria']->id,
            $examesCriados['Campimetria']->id,
            $examesCriados['Retinografia']->id,
        ]);

        $pacote2 = Package::create([
            'name' => 'Check-up Completo',
            'observations' => 'Avaliação completa para diagnóstico',
        ]);

        $pacote2->exams()->attach([
            $examesCriados['Biometria']->id,
            $examesCriados['Campimetria']->id,
            $examesCriados['Retinografia']->id,
            $examesCriados['Paquimetria']->id,
            $examesCriados['Gonioscopia']->id,
            $examesCriados['Acuidade Visual']->id,
        ]);
    }
}
