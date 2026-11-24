<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة التوظيف - انضم إلى فريقنا</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="container">
            <div>
                <a href="/" class="brand">بوابة التوظيف</a>
                <div class="brand-sub">فرصتك لبناء مسيرة مهنية مميزة</div>
            </div>
            <a href="{{ route('login') }}" class="btn btn-outline btn-sm">دخول الإدارة</a>
        </div>
    </nav>

    <section class="hero">
        <div class="container">
            <h1>اكتشف وظيفتك القادمة معنا</h1>
            <p>نبحث دائماً عن المبدعين والشغوفين للانضمام إلى فريق عملنا</p>
        </div>
    </section>

    <main class="container" style="padding-bottom: 60px;">
        <!-- شريط البحث والفلترة -->
        <form action="{{ route('careers.index') }}" method="GET" class="search-bar">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="ابحث بالمسمى الوظيفي أو المدينة..." class="form-control">
            
            <select name="department" class="form-control">
                <option value="">جميع الأقسام</option>
                @foreach($departments as $dept)
                    <option value="{{ $dept->id }}" @selected(request('department') == $dept->id)>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">بحث</button>
            @if(request()->hasAny(['search', 'department']))
                <a href="{{ route('careers.index') }}" class="btn btn-outline">إلغاء</a>
            @endif
        </form>

        <h2 style="margin-bottom: 20px; font-size: 1.3rem;">الوظائف المتاحة ({{ $jobs->count() }})</h2>

        @forelse($jobs as $job)
            <div class="card job-card">
                <div class="job-card-flex">
                    <div>
                        <span class="badge badge-blue">{{ $job->department->name }}</span>
                        <h3 style="margin: 10px 0 6px; font-size: 1.25rem;">{{ $job->title }}</h3>
                        <div style="color: var(--text-muted); font-size: 0.9rem; display: flex; gap: 16px; flex-wrap: wrap;">
                            <span>📍 {{ $job->location }}</span>
                            <span>💼 {{ $job->type }}</span>
                            <span>🕒 {{ $job->created_at->diffForHumans() }}</span>
                        </div>
                    </div>
                    <a href="{{ route('careers.show', $job->slug) }}" class="btn btn-primary">
                        التفاصيل والتقديم &larr;
                    </a>
                </div>
            </div>
        @empty
            <div class="card" style="text-align: center; padding: 50px; color: var(--text-muted);">
                لا توجد وظائف مطابقة لبحثك حالياً.
            </div>
        @endforelse
    </main>

</body>
</html>