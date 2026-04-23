<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->increments('pid'); // Primary key (int, auto-increment)

            $table->integer('uid')->unsigned(); // Foreign key to users.uid

            $table->string('title');
            $table->string('short_description');
            $table->text('full_description')->nullable();

            $table->enum('phase', [
                'design',
                'development',
                'testing',
                'deployment',
                'complete',
            ]);

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Foreign key constraint
            $table->foreign('uid')
                  ->references('uid')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};


