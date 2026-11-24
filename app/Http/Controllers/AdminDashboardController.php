<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Department;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminDashboardController extends Controller
{
    // عرض لوحة التحكم بالوظائف والمتقدمين
    public function index()
    {
        $jobs = JobPosting::with(['department', 'applications'])->latest()->get();
        $departments = Department::all();

        return view('dashboard', compact('jobs', 'departments'));
    }

    // إضافة وظيفة جديدة
    public function storeJob(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'title'         => ['required', 'string', 'max:255'],
            'location'      => ['required', 'string', 'max:255'],
            'type'          => ['required', 'in:full-time,part-time,remote,contract'],
            'description'   => ['required', 'string'],
            'requirements'  => ['required', 'string'],
        ]);

        $data['slug'] = Str::slug($data['title']) . '-' . rand(100, 999);
        $data['status'] = 'active';

        JobPosting::create($data);

        return back()->with('success', 'تم نشر الوظيفة الجديدة بنجاح!');
    }

    // التحميل الآمن للسيرة الذاتية (متاح للمدير المسجل فقط)
    public function downloadCv(Application $application)
    {
        abort_unless(Storage::disk('local')->exists($application->cv_path), 404, 'الملف غير موجود');

        $cleanName = 'CV_' . Str::slug($application->full_name) . '.pdf';

        return Storage::disk('local')->download($application->cv_path, $cleanName);
    }

    // تحديث حالة المتقدم (قيد المراجعة، مقابلة، مقبول، مرفوض)
    public function updateStatus(Request $request, Application $application)
    {
        $request->validate([
            'status' => ['required', 'in:new,reviewing,interview,accepted,rejected'],
        ]);

        $application->update(['status' => $request->status]);

        return back()->with('success', 'تم تحديث حالة المتقدم بنجاح.');
    }


    // 1. إضافة قسم جديد للشركة
public function storeDepartment(Request $request)
{
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255', 'unique:departments,name'],
    ]);

    Department::create([
        'name' => $data['name'],
        'slug' => Str::slug($data['name']) . '-' . rand(10, 99),
    ]);

    return back()->with('success', 'تم إضافة القسم الجديد بنجاح!');
}

// 2. إغلاق أو إعادة فتح الوظيفة بضغطة زر (Toggle Status)
public function toggleJobStatus(JobPosting $job)
{
    $job->update([
        'status' => $job->status === 'active' ? 'closed' : 'active',
    ]);

    return back()->with('success', 'تم تحديث حالة الوظيفة بنجاح.');
}

// 3. حذف الوظيفة نهائياً
public function destroyJob(JobPosting $job)
{
    $job->delete();

    return back()->with('success', 'تم حذف الوظيفة.');
}
}