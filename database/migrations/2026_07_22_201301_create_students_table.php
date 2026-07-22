<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('group_id')     // ID группы
                  ->constrained('groups')     // связь с таблицей groups
                  ->cascadeOnDelete();        // при удалении группы удалятся её студенты
            $table->string('surname');        // Фамилия студента
            $table->string('name');           // Имя студента
            $table->timestamps();             // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
