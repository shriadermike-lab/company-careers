<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل دخول الإدارة</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="login-wrapper">
        <div class="card login-box">
            <div style="text-align: center; margin-bottom: 24px;">
                <h1 class="brand" style="font-size: 1.6rem;">لوحة تحكم الشركة</h1>
                <p class="brand-sub" style="margin-top: 4px;">سجل الدخول لإدارة الوظائف وطلبات التوظيف</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" value="admin@company.com" required class="form-control">
                </div>

                <div class="form-group">
                    <label class="form-label">كلمة المرور</label>
                    <input type="password" name="password" value="password" required class="form-control">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
                    دخول إلى لوحة التحكم
                </button>
            </form>

            <div style="text-align: center; margin-top: 20px;">
                <a href="/" class="brand-sub">&rarr; العودة للموقع العام</a>
            </div>
        </div>
    </div>

</body>
</html>