<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // public function up(): void
    // {
    //     Schema::create('job_postings', function (Blueprint $table) {
    //         $table->id();
    //         $table->timestamps();
    //     });
    // }


    public function up(): void
{
    Schema::create('job_postings', function (Blueprint $table) {
        $table->id();
        $table->foreignId('department_id')->constrained()->cascadeOnDelete();
        $table->string('title'); // المسمى الوظيفي
        $table->string('slug')->unique(); // رابط الوظيفة
        $table->text('description'); // وصف الوظيفة
        $table->text('requirements'); // المتطلبات
        $table->string('location'); // مقر العمل
        $table->enum('type', ['full-time', 'part-time', 'remote', 'contract']); // نوع الدوام
        $table->enum('status', ['draft', 'active', 'closed'])->default('active'); // حالة الإعلان
        $table->date('deadline')->nullable(); // آخر موعد للتقديم
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
