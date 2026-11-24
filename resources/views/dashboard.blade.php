<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - إدارة التوظيف</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <div style="display: flex; align-items: center; gap: 16px;">
                <span class="brand">إدارة التوظيف</span>
                <a href="/" target="_blank" class="btn btn-outline btn-sm">معاينة الموقع العام ↗</a>
            </div>
            <div style="display: flex; align-items: center; gap: 14px;">
                <span style="font-size: 0.9rem; font-weight: 700;">مرحباً، {{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">تسجيل خروج</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container" style="padding-top: 35px; padding-bottom: 60px;">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- إضافة قسم جديد -->
        <div class="card">
            <h2 style="font-size: 1.15rem; margin-bottom: 14px;">+ إضافة قسم جديد</h2>
            <form action="{{ route('admin.departments.store') }}" method="POST" style="display: flex; gap: 12px; flex-wrap: wrap;">
                @csrf
                <input type="text" name="name" placeholder="اسم القسم (مثال: الموارد البشرية، المحاسبة)" required class="form-control" style="flex: 1; min-width: 240px;">
                <button type="submit" class="btn btn-dark">إضافة القسم</button>
            </form>
        </div>

        <!-- نشر إعلان وظيفة جديد -->
        <div class="card">
            <h2 style="font-size: 1.15rem; margin-bottom: 18px;">+ نشر إعلان وظيفة جديد</h2>
            <form action="{{ route('admin.jobs.store') }}" method="POST">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">المسمى الوظيفي</label>
                        <input type="text" name="title" placeholder="مثال: مصمم واجهات UI/UX" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">القسم</label>
                        <select name="department_id" class="form-control">
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">مقر العمل</label>
                        <input type="text" name="location" placeholder="مثال: سرت / عن بُعد" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">نوع الدوام</label>
                        <select name="type" class="form-control">
                            <option value="full-time">دوام كامل (Full-time)</option>
                            <option value="part-time">دوام جزئي (Part-time)</option>
                            <option value="remote">عن بُعد (Remote)</option>
                            <option value="contract">عقد مؤقت (Contract)</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">وصف الوظيفة</label>
                    <textarea name="description" rows="2" required class="form-control"></textarea>
                </div>

                <div class="form-group">
                    <label class="form-label">المتطلبات والمؤهلات</label>
                    <textarea name="requirements" rows="2" required class="form-control"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">نشر الوظيفة الآن</button>
            </form>
        </div>

        <!-- الوظائف المنشورة والمتقدمون -->
        <h2 style="font-size: 1.3rem; margin: 30px 0 18px;">الوظائف المنشورة وطلبات المتقدمين</h2>

        @foreach($jobs as $job)
            <div class="card">
                <div class="job-card-flex" style="padding-bottom: 16px; border-bottom: 1px solid var(--border); margin-bottom: 16px;">
                    <div>
                        <h3 style="font-size: 1.15rem;">{{ $job->title }}</h3>
                        <span class="brand-sub">{{ $job->department->name }} • {{ $job->location }}</span>
                    </div>

                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <span class="badge badge-blue">المتقدمون: {{ $job->applications->count() }}</span>
                        <span class="badge {{ $job->status === 'active' ? 'badge-green' : 'badge-red' }}">
                            {{ $job->status === 'active' ? 'مفتوحة' : 'مغلقة' }}
                        </span>

                        <form action="{{ route('admin.jobs.toggle', $job) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline btn-sm">
                                {{ $job->status === 'active' ? 'إغلاق التقديم' : 'إعادة فتح' }}
                            </button>
                        </form>

                        <form action="{{ route('admin.jobs.destroy', $job) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذه الوظيفة؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                        </form>
                    </div>
                </div>

                @if($job->applications->isEmpty())
                    <p class="brand-sub">لا يوجد متقدمون لهذه الوظيفة حتى الآن.</p>
                @else
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>اسم المتقدم</th>
                                    <th>البريد والهاتف</th>
                                    <th>تاريخ التقديم</th>
                                    <th>حالة الطلب</th>
                                    <th>السيرة الذاتية</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($job->applications as $app)
                                    <tr>
                                        <td style="font-weight: 700;">{{ $app->full_name }}</td>
                                        <td>
                                            <div>{{ $app->email }}</div>
                                            <div class="brand-sub">{{ $app->phone }}</div>
                                        </td>
                                        <td>{{ $app->created_at->format('Y-m-d') }}</td>
                                        <td>
                                            <form action="{{ route('admin.applications.status', $app) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()" class="form-control" style="padding: 5px 10px; font-size: 0.85rem; width: auto;">
                                                    <option value="new" @selected($app->status === 'new')>جديد</option>
                                                    <option value="reviewing" @selected($app->status === 'reviewing')>قيد المراجعة</option>
                                                    <option value="interview" @selected($app->status === 'interview')>مقابلة</option>
                                                    <option value="accepted" @selected($app->status === 'accepted')>مقبول</option>
                                                    <option value="rejected" @selected($app->status === 'rejected')>مرفوض</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <a href="{{ route('admin.cv.download', $app) }}" class="btn btn-dark btn-sm">
                                                تحميل CV (PDF)
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endforeach

    </main>

</body>
</html>