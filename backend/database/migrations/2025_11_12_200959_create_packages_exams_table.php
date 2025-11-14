<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('packages_exams', function (Blueprint $table) {
            $table->foreignId('package_id')
                ->constrained('packages');
            $table->foreignId('exam_id')
                ->constrained('exams');
            $table->enum('laterality', ['OD', 'OE', 'OA'])
                ->comment('Lateralidade do exame: OD - Olho direito, OE - Olho esquerdo, AO - Ambos os olhos')
                ->nullable();
            $table->string('comment')
                ->comment('Comentário ou observação para o exame');
            $table->enum('group', ['Individual', 'Grupo 1', 'Grupo 2', 'Grupo 3', 'Grupo 4', 'Grupo 5'])
                ->comment('Definição de impressão, se refere a em qual página esse exame deve ser impresso')
                ->nullable();
            $table->primary(['package_id', 'exam_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('package_exam');
    }
};
