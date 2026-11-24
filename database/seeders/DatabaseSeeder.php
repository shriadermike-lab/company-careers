<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\JobPosting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء حساب مدير النظام للدخول للوحة التحكم
        User::factory()->create([
            'name' => 'Yasser Admin',
            'email' => 'admin@company.com',
            'password' => bcrypt('password'), // كلمة المرور: password
        ]);

        // 2. إنشاء قسم تجريبي
        $itDept = Department::create([
            'name' => 'تكنولوجيا المعلومات والبرمجة',
            'slug' => 'it-software',
        ]);

        // 3. إنشاء وظيفة تجريبية داخل هذا القسم
        JobPosting::create([
            'department_id' => $itDept->id,
            'title' => 'مطور تطبيقات ويب (Laravel)',
            'slug' => 'laravel-web-developer',
            'description' => 'نبحث عن مطور Laravel شغوف لبناء وتطوير أنظمة الشركة الداخلية.',
            'requirements' => 'خبرة في PHP و Laravel وفهم قواعد البيانات العلائقية.',
            'location' => 'طرابلس / عن بُعد',
            'type' => 'full-time',
            'status' => 'active',
        ]);
    }
}