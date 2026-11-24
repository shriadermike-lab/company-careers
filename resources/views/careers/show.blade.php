<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->title }} - التقديم للوظيفة</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <a href="/" class="brand">بوابة التوظيف</a>
            <a href="{{ route('careers.index') }}" class="btn btn-outline btn-sm">&rarr; جميع الوظائف</a>
        </div>
    </nav>

    <main class="container" style="padding-top: 35px; padding-bottom: 60px; max-width: 850px;">

        <!-- بطاقة تفاصيل الوظيفة -->
        <div class="card">
            <span class="badge badge-blue">{{ $job->department->name }}</span>
            <h1 style="margin: 12px 0 8px; font-size: 1.6rem;">{{ $job->title }}</h1>
            <div style="color: var(--text-muted); font-size: 0.92rem; padding-bottom: 18px; border-bottom: 1px solid var(--border); display: flex; gap: 20px;">
                <span>📍 {{ $job->location }}</span>
                <span>💼 {{ $job->type }}</span>
                <span>🕒 نُشرت {{ $job->created_at->diffForHumans() }}</span>
            </div>

            <div style="margin-top: 22px;">
                <h3 style="font-size: 1.1rem; margin-bottom: 8px;">وصف الوظيفة:</h3>
                <p style="color: #334155; white-space: pre-line; margin-bottom: 22px;">{{ $job->description }}</p>

                <h3 style="font-size: 1.1rem; margin-bottom: 8px;">المتطلبات والمؤهلات:</h3>
                <p style="color: #334155; white-space: pre-line;">{{ $job->requirements }}</p>
            </div>
        </div>

        <!-- بطاقة نموذج التقديم -->
        <div class="card">
            <h2 style="font-size: 1.3rem; margin-bottom: 20px;">قدم طلبك لهذه الوظيفة</h2>

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul style="padding-right: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('careers.apply', $job->slug) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="form-label">الاسم الكامل *</label>
                    <input type="text" name="full_name" value="{{ old('full_name') }}" required class="form-control">
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">البريد الإلكتروني *</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">رقم الهاتف *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">السيرة الذاتية (PDF فقط - بحد أقصى 5 ميجا) *</label>
                    <input type="file" name="cv" accept=".pdf" required class="form-control" style="background: var(--gray-bg);">
                </div>

                <div class="form-group">
                    <label class="form-label">رسالة تعريفية (اختياري)</label>
                    <textarea name="cover_letter" rows="4" class="form-control">{{ old('cover_letter') }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 13px;">
                    إرسال طلب التوظيف
                </button>
            </form>
        </div>

    </main>

</body>
</html>