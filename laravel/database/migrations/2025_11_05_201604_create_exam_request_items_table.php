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
        Schema::create('exam_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams');
            $table->foreignId('exam_package_id')->nullable()->constrained('exam_packages')->nullOnDelete();
            $table->foreignId('exam_package_item_id')->nullable()->constrained('exam_package_items')->nullOnDelete();
            $table->string('name_snapshot');
            $table->enum('laterality', ['OD','OE','AO'])->nullable();
            $table->text('comment')->nullable();
            $table->enum('group', ['Individual','Grupo 1','Grupo 2','Grupo 3','Grupo 4','Grupo 5']);
            $table->string('package_name_snapshot')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('exam_request_items');
    }
};
