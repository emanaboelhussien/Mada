<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء حساب - منصة مدى</title>
    <!-- استدعاء خط تجوال -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;900&display=swap" rel="stylesheet">
    <!-- Font Awesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- ربط ملف الـ CSS الخاص بصفحة التسجيل -->
    <link rel="stylesheet" href="{{ asset('css/mada-register.css') }}">
</head>
<body class="register-body">

    <div class="register-card">
        <!-- زر العودة للرئيسية -->
        <div class="back-home">
            <a href="{{ url('/') }}">
                <i class="fas fa-arrow-right"></i> العودة للرئيسية
            </a>
        </div>

        <div class="brand-header">
            <h2>مدى</h2>
            <h3>إنشاء حساب جديد</h3>
        </div>

        <form action="{{ route('register.submit') }}" method="POST" id="registerForm">
            @csrf

            @if ($errors->any())
                <div class="alert-error" style="background: #fdecea; color: #b71c1c; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px;">
                    <ul style="margin: 0; padding-right: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- اختيار نوع الحساب (طالب أو خريج / جهة) -->
            <div class="input-group">
                <label class="input-label">نوع الحساب</label>
                <div class="role-selector">
                    <a href="{{ url('/register') }}" class="role-btn active">طالب أو خريج</a>
                    <a href="{{ url('/register-entity') }}" class="role-btn">جهة</a>
                </div>
            </div>

            <!-- الاسم الكامل -->
            <div class="input-group">
                <label class="input-label" for="name">الاسم الكامل</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" class="text-input" placeholder="اسمك الكامل" required>
            </div>

            <!-- البريد الإلكتروني -->
            <div class="input-group">
                <label class="input-label" for="email">البريد الإلكتروني</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" class="text-input" placeholder="name@example.com" required>
            </div>

            <!-- الجامعة -->
            <div class="input-group">
                <label class="input-label" for="universitySelect">الجامعة</label>
                <select id="universitySelect" class="text-input" required onchange="syncSelectToHidden('universitySelect', 'universityOther', 'universityValue')">
                    <option value="">-- اختاري الجامعة أو الكلية --</option>
                    <option value="جامعة الأقصى" {{ old('university') === 'جامعة الأقصى' ? 'selected' : '' }}>جامعة الأقصى</option>
                    <option value="جامعة الأزهر" {{ old('university') === 'جامعة الأزهر' ? 'selected' : '' }}>جامعة الأزهر</option>
                    <option value="الجامعة الإسلامية" {{ old('university') === 'الجامعة الإسلامية' ? 'selected' : '' }}>الجامعة الإسلامية</option>
                    <option value="الكلية الجامعية للعلوم التطبيقية" {{ old('university') === 'الكلية الجامعية للعلوم التطبيقية' ? 'selected' : '' }}>الكلية الجامعية للعلوم التطبيقية</option>
                    <option value="__other__">أخرى</option>
                </select>
                <div id="universityOtherWrap" style="display: none; margin-top: 8px;">
                    <input type="text" id="universityOther" class="text-input" placeholder="اكتبي اسم الجامعة أو الكلية" oninput="syncSelectToHidden('universitySelect', 'universityOther', 'universityValue')">
                </div>
                <input type="hidden" name="university" id="universityValue" value="{{ old('university') }}">
            </div>

            <!-- التخصص -->
            <div class="input-group">
                <label class="input-label" for="majorSelect">التخصص</label>
                <select id="majorSelect" class="text-input" required onchange="syncSelectToHidden('majorSelect', 'majorOther', 'majorValue')">
                    <option value="">-- اختاري التخصص --</option>
                    <option value="تكنولوجيا المعلومات" {{ old('major') === 'تكنولوجيا المعلومات' ? 'selected' : '' }}>تكنولوجيا المعلومات</option>
                    <option value="علوم الحاسوب" {{ old('major') === 'علوم الحاسوب' ? 'selected' : '' }}>علوم الحاسوب</option>
                    <option value="هندسة البرمجيات" {{ old('major') === 'هندسة البرمجيات' ? 'selected' : '' }}>هندسة البرمجيات</option>
                    <option value="الذكاء الاصطناعي وعلم البيانات" {{ old('major') === 'الذكاء الاصطناعي وعلم البيانات' ? 'selected' : '' }}>الذكاء الاصطناعي وعلم البيانات</option>
                    <option value="نظم المعلومات" {{ old('major') === 'نظم المعلومات' ? 'selected' : '' }}>نظم المعلومات</option>
                    <option value="__other__">أخرى</option>
                </select>
                <div id="majorOtherWrap" style="display: none; margin-top: 8px;">
                    <input type="text" id="majorOther" class="text-input" placeholder="اكتبي التخصص" oninput="syncSelectToHidden('majorSelect', 'majorOther', 'majorValue')">
                </div>
                <input type="hidden" name="major" id="majorValue" value="{{ old('major') }}">
            </div>

            <!-- المستوى الدراسي -->
            <div class="input-group">
                <label class="input-label" for="level">المستوى الدراسي</label>
                <select id="level" name="level" class="text-input" required>
                    <option value="">-- اختاري المستوى --</option>
                    <option value="المستوى الأول" {{ old('level') === 'المستوى الأول' ? 'selected' : '' }}>المستوى الأول</option>
                    <option value="المستوى الثاني" {{ old('level') === 'المستوى الثاني' ? 'selected' : '' }}>المستوى الثاني</option>
                    <option value="المستوى الثالث" {{ old('level') === 'المستوى الثالث' ? 'selected' : '' }}>المستوى الثالث</option>
                    <option value="المستوى الرابع" {{ old('level') === 'المستوى الرابع' ? 'selected' : '' }}>المستوى الرابع</option>
                    <option value="خريج" {{ old('level') === 'خريج' ? 'selected' : '' }}>خريج</option>
                </select>
            </div>

            <!-- كلمة المرور -->
            <div class="input-group">
                <label class="input-label" for="password">كلمة المرور</label>
                <input type="password" id="password" name="password" class="text-input" required>
            </div>

            <!-- تأكيد كلمة المرور -->
            <div class="input-group">
                <label class="input-label" for="password_confirmation">تأكيد كلمة المرور</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="text-input" required>
                <span class="input-hint">ملفك لا يظهر للجهات حتى تفعيل ذاتك بنفسك.</span>
            </div>

            <!-- زر إنشاء الحساب -->
            <button type="submit" class="submit-btn">إنشاء الحساب</button>

            <!-- رابط الانتقال لتسجيل الدخول -->
            <div class="login-redirect">
                لديك حساب؟ <a href="{{ route('login') }}">سجل دخولك</a>
            </div>
        </form>
    </div>

    <script>
        function syncSelectToHidden(selectId, otherInputId, hiddenId) {
            const select = document.getElementById(selectId);
            const otherInput = document.getElementById(otherInputId);
            const hidden = document.getElementById(hiddenId);
            const wrap = document.getElementById(otherInputId + 'Wrap');

            if (!select || !hidden) return;

            if (select.value === '__other__') {
                if (wrap) wrap.style.display = 'block';
                if (otherInput) otherInput.required = true;
                hidden.value = otherInput ? otherInput.value.trim() : '';
            } else {
                if (wrap) wrap.style.display = 'none';
                if (otherInput) {
                    otherInput.required = false;
                    otherInput.value = '';
                }
                hidden.value = select.value;
            }
        }

        function initDropdownFromOld(selectId, otherInputId, hiddenId) {
            const select = document.getElementById(selectId);
            const otherInput = document.getElementById(otherInputId);
            const hidden = document.getElementById(hiddenId);
            if (!select || !hidden || !hidden.value) return;

            const options = Array.from(select.options).map(o => o.value);
            if (options.includes(hidden.value)) {
                select.value = hidden.value;
            } else {
                select.value = '__other__';
                if (otherInput) otherInput.value = hidden.value;
            }
            syncSelectToHidden(selectId, otherInputId, hiddenId);
        }

        document.addEventListener('DOMContentLoaded', () => {
            initDropdownFromOld('universitySelect', 'universityOther', 'universityValue');
            initDropdownFromOld('majorSelect', 'majorOther', 'majorValue');
        });
    </script>

</body>
</html>