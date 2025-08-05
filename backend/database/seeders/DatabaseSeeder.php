<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\Exam;
use App\Models\Package;
use App\Models\Patient;
use App\Models\Request;
use App\Models\RequestItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Criar pacientes
        $patient1 = Patient::create([
            'name' => 'Maria Silva Santos',
            'email' => 'maria@example.com',
            'phone' => '(11) 98765-4321',
            'birth_date' => '1980-01-01',
            'gender' => 'F',
            'cpf' => '123.456.789-01'
        ]);

        $patient2 = Patient::create([
            'name' => 'João Oliveira',
            'email' => 'joao@example.com',
            'phone' => '(11) 91234-5678',
            'birth_date' => '1975-05-15',
            'gender' => 'M',
            'cpf' => '987.654.321-09'
        ]);

        // Criar médicos
        $doctor1 = Doctor::create([
            'name' => 'Dr. Carlos Mendes',
            'email' => 'carlos@example.com',
            'phone' => '(11) 99876-5432',
            'birth_date' => '1970-03-20',
            'specialization' => 'Oftalmologia',
            'license_number' => 'CRM/SP 123456'
        ]);

        $doctor2 = Doctor::create([
            'name' => 'Dra. Ana Paula Rodrigues',
            'email' => 'ana@example.com',
            'phone' => '(11) 98765-1234',
            'birth_date' => '1985-07-12',
            'specialization' => 'Oftalmologia Pediátrica',
            'license_number' => 'CRM/SP 654321'
        ]);

        // Criar exames
        $examsData = [
            ['name' => 'A-OCT', 'code' => 'A-OCT001', 'description' => 'Tomografia de coerência óptica anterior'],
            ['name' => 'Aberrometria', 'code' => 'ABER002', 'description' => 'Análise de aberrações oculares'],
            ['name' => 'Angiofluoresceinografia', 'code' => 'ANGIO003', 'description' => 'Estudo de vasos retinianos'],
            ['name' => 'Angiografia com Indocianina Verde', 'code' => 'ICG004', 'description' => 'Estudo de coróide'],
            ['name' => 'Avaliação Orbito-Palpebral-Exoftalmia', 'code' => 'ORBIT005', 'description' => 'Avaliação da órbita ocular'],
            ['name' => 'Biometria', 'code' => 'BIOM006', 'description' => 'Medição do comprimento axial do olho'],
            ['name' => 'Campimetria', 'code' => 'CAMP007', 'description' => 'Teste de campo visual'],
            ['name' => 'Retinografia', 'code' => 'RET008', 'description' => 'Fotografia da retina'],
            ['name' => 'Paquimetria', 'code' => 'PAQ009', 'description' => 'Medição da espessura corneana'],
            ['name' => 'Gonioscopia', 'code' => 'GON010', 'description' => 'Exame do ângulo camerular'],
            ['name' => 'Tomografia de coerência óptica', 'code' => 'OCT011', 'description' => 'Imagem de cortes da retina'],
            ['name' => 'Mapeamento de retina', 'code' => 'MAP012', 'description' => 'Avaliação detalhada da retina'],
            ['name' => 'Curva tensional', 'code' => 'CURV013', 'description' => 'Monitoramento da pressão intraocular'],
        ];

        $exams = [];
        foreach ($examsData as $exam) {
            $exams[] = Exam::create($exam);
        }

        // Criar pacotes
        $package1 = Package::create([
            'name' => 'Avaliação Básica Funcional',
            'observations' => 'Indicado para avaliação visual básica com foco em acuidade, pressão ocular, retina e curvatura da córnea.'
        ]);

        $package1->exams()->attach([
            $exams[0]->id,  // A-OCT
            $exams[6]->id,  // Campimetria
            $exams[11]->id, // Mapeamento de retina
            $exams[5]->id   // Biometria
        ]);

        $package2 = Package::create([
            'name' => 'Check-up Visual Completo',
            'observations' => 'Pacote completo para check-up oftalmológico, incluindo exames de refração e avaliação estrutural.'
        ]);

        $package2->exams()->attach([
            $exams[7]->id,  // Retinografia
            $exams[10]->id, // Tomografia
            $exams[8]->id,  // Paquimetria
            $exams[12]->id  // Curva tensional
        ]);

        $package3 = Package::create([
            'name' => 'Pré-operatório de Catarata',
            'observations' => 'Exames essenciais para avaliação pré-operatória de cirurgia de catarata.'
        ]);

        $package3->exams()->attach([
            $exams[5]->id,  // Biometria
            $exams[9]->id,  // Gonioscopia
            $exams[8]->id   // Paquimetria
        ]);

        // Criar solicitação de exemplo
        $request = Request::create([
            'patient_id' => $patient1->id,
            'doctor_id' => $doctor1->id,
            'request_date' => Carbon::now()->subDays(2)
        ]);

        // Itens da solicitação - Exames avulsos
        RequestItem::create([
            'request_id' => $request->id,
            'exam_id' => $exams[0]->id, // A-OCT
            'laterality' => 'AO',
            'comment' => 'Avaliar camadas retinianas',
            'group' => 'Grupo 1'
        ]);

        RequestItem::create([
            'request_id' => $request->id,
            'exam_id' => $exams[4]->id, // Avaliação Orbito-Palpebral
            'laterality' => 'OD',
            'comment' => 'Avaliar exoftalmia no olho direito',
            'group' => 'Grupo 2'
        ]);

        // Itens da solicitação - Pacote
        RequestItem::create([
            'request_id' => $request->id,
            'exam_id' => $exams[7]->id, // Retinografia
            'package_id' => $package2->id,
            'laterality' => 'AO',
            'comment' => 'Pacote completo',
            'group' => 'Grupo 1'
        ]);

        RequestItem::create([
            'request_id' => $request->id,
            'exam_id' => $exams[10]->id, // Tomografia
            'package_id' => $package2->id,
            'laterality' => 'AO',
            'comment' => 'Pacote completo',
            'group' => 'Grupo 1'
        ]);
    }
}