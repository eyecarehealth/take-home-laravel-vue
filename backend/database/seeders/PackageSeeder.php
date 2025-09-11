<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Package;
use App\Models\Exam;

class PackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Pacote básico de glaucoma
        $glaucomaPackage = Package::create([
            'name' => 'Pacote Glaucoma',
            'observations' => 'Conjunto de exames para diagnóstico e acompanhamento de glaucoma'
        ]);
        
        $glaucomaExams = Exam::whereIn('name', ['Tonometria', 'Campo Visual'])->get();
        $glaucomaPackage->exams()->attach($glaucomaExams);

        // Pacote de retina
        $retinaPackage = Package::create([
            'name' => 'Pacote Retina',
            'observations' => 'Avaliação completa da retina'
        ]);
        
        $retinaExams = Exam::whereIn('name', ['Fundoscopia', 'Retinografia', 'OCT'])->get();
        $retinaPackage->exams()->attach($retinaExams);

        // Pacote consulta completa
        $completePackage = Package::create([
            'name' => 'Consulta Completa',
            'observations' => 'Avaliação oftalmológica completa'
        ]);
        
        $completeExams = Exam::whereIn('name', ['Refração', 'Biomicroscopia', 'Fundoscopia', 'Tonometria'])->get();
        $completePackage->exams()->attach($completeExams);
    }
}
