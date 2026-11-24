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
    //     Schema::create('applications', function (Blueprint $table) {
    //         $table->id();
    //         $table->timestamps();
    //     });
    // }


    public function up(): void
{
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('job_posting_id')->constrained()->cascadeOnDelete();
        $table->string('full_name'); // اسم المتقدم
        $table->string('email'); // البريد الإلكتروني
        $table->string('phone'); // رقم الهاتف
        $table->string('cv_path'); // مسار السيرة الذاتية
        $table->text('cover_letter')->nullable(); // رسالة تعريفية
        $table->enum('status', ['new', 'reviewing', 'interview', 'accepted', 'rejected'])->default('new');
        $table->text('hr_notes')->nullable(); // ملاحظات الإدارة
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
