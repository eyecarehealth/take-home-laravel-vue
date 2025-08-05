<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
     public function up()
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('observations')->nullable();
            $table->timestamps();
        });

        Schema::create('package_exam', function (Blueprint $table) {
            $table->foreignId('package_id')->constrained();
            $table->foreignId('exam_id')->constrained();
            $table->primary(['package_id', 'exam_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('package_exam');
        Schema::dropIfExists('packages');
    }
};
