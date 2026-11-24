<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreApplicationRequest;
use App\Models\Department;
use App\Models\JobPosting;
use App\Services\ApplicationService;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    // عرض قائمة الوظائف المتاحة للزوار مع البحث والفلترة
    public function index(Request $request)
    {
        $departments = Department::all();

        $jobs = JobPosting::with('department')
            ->where('status', 'active')
            // فلترة بالكلمة المفتاحية في العنوان أو مقر العمل
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('location', 'like', "%{$search}%");
                });
            })
            // فلترة حسب القسم المختار
            ->when($request->department, function ($query, $deptId) {
                $query->where('department_id', $deptId);
            })
            ->latest()
            ->get();

        return view('careers.index', compact('jobs', 'departments'));
    }

    // عرض تفاصيل وظيفة محددة ونموذج التقديم
    public function show(JobPosting $job)
    {
        abort_if($job->status !== 'active', 404);

        return view('careers.show', compact('job'));
    }

    // استقبال طلب التوظيف وتمريره للـ Service
    public function apply(StoreApplicationRequest $request, JobPosting $job, ApplicationService $service)
    {
        abort_if($job->status !== 'active', 404);

        $service->submitApplication(
            $job,
            $request->validated(),
            $request->file('cv')
        );

        return back()->with('success', 'تم إرسال طلبك بنجاح! سنتواصل معك قريباً.');
    }
}