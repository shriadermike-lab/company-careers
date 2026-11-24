<?php

namespace App\Services;

use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Http\UploadedFile;

class ApplicationService
{
    public function submitApplication(JobPosting $job, array $data, UploadedFile $cvFile): Application
    {
        // حفظ ملف السيرة الذاتية في مجلد خاص وآمن (storage/app/private)
        $cvPath = $cvFile->store('cvs/' . $job->id, 'local');

        // إنشاء سجل الطلب وربطه بالوظيفة
        return $job->applications()->create([
            'full_name'    => $data['full_name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'],
            'cv_path'      => $cvPath,
            'cover_letter' => $data['cover_letter'] ?? null,
        ]);
    }
}