<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ملفي الشخصي - منصة مدى</title>
    <!-- استدعاء خط تجوال -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome للأيقونات -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- ملف التنسيق المشترك للوحة التحكم -->
    <link rel="stylesheet" href="{{ asset('css/mada-dashboard.css') }}">
</head>
<body>

<div class="dashboard-wrapper">
    <!-- القائمة الجانبية (Sidebar) -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <h2>مدى</h2>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('student.dashboard') }}" class="nav-item">
                <i class="fas fa-th-large"></i>
                <span>لوحتي</span>
            </a>
            <a href="{{ route('student.profile') }}" class="nav-item active">
                <i class="far fa-user"></i>
                <span>ملفي الشخصي</span>
            </a>
            <a href="{{ route('student.exam') }}" class="nav-item">
                <i class="far fa-check-square"></i>
                <span>الاختبار</span>
            </a>
            <a href="{{ route('student.opportunities') }}" class="nav-item">
                <i class="fas fa-graduation-cap"></i>
                <span>التدريب والمنح</span>
            </a>
            <a href="{{ route('student.requests') }}" class="nav-item">
                <i class="far fa-envelope"></i>
                <span>الطلبات</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="nav-item logout-link">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </button>
            </form>

            <a href="{{ url('/') }}" class="nav-item">
                <i class="fas fa-home"></i>
                <span>العودة للرئيسية</span>
            </a>
        </div>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <header class="dashboard-header">
            <h1>ملفي الشخصي</h1>
        </header>

        <!-- بطاقة نموذج الملف الشخصي -->
        <div class="profile-card">
            @if (session('status'))
                <div class="alert-success" style="background: #e8f5e9; color: #1b5e20; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; font-weight: 700;">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert-error" style="background: #fdecea; color: #b71c1c; padding: 10px 14px; border-radius: 8px; margin-bottom: 16px; font-size: 14px;">
                    <ul style="margin: 0; padding-right: 18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('student.profile.update') }}" method="POST" id="profileForm">
                @csrf

                <div class="form-group">
                    <label for="name">الاسم الكامل</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="universitySelect">الجامعة</label>
                    <select id="universitySelect" class="form-control" onchange="syncProfileSelect('universitySelect', 'universityOther', 'universityValue')">
                        <option value="">-- اختاري الجامعة أو الكلية --</option>
                        <option value="جامعة الأقصى">جامعة الأقصى</option>
                        <option value="جامعة الأزهر">جامعة الأزهر</option>
                        <option value="الجامعة الإسلامية">الجامعة الإسلامية</option>
                        <option value="الكلية الجامعية للعلوم التطبيقية">الكلية الجامعية للعلوم التطبيقية</option>
                        <option value="__other__">أخرى</option>
                    </select>
                    <div id="universityOtherWrap" style="display: none; margin-top: 8px;">
                        <input type="text" id="universityOther" class="form-control" placeholder="اكتبي اسم الجامعة أو الكلية" oninput="syncProfileSelect('universitySelect', 'universityOther', 'universityValue')">
                    </div>
                    <input type="hidden" name="university" id="universityValue" value="{{ old('university', $user->university) }}">
                </div>

                <div class="form-group">
                    <label for="majorSelect">التخصص</label>
                    <select id="majorSelect" class="form-control" onchange="syncProfileSelect('majorSelect', 'majorOther', 'majorValue')">
                        <option value="">-- اختاري التخصص --</option>
                        <option value="تكنولوجيا المعلومات">تكنولوجيا المعلومات</option>
                        <option value="علوم الحاسوب">علوم الحاسوب</option>
                        <option value="هندسة البرمجيات">هندسة البرمجيات</option>
                        <option value="الذكاء الاصطناعي وعلم البيانات">الذكاء الاصطناعي وعلم البيانات</option>
                        <option value="نظم المعلومات">نظم المعلومات</option>
                        <option value="__other__">أخرى</option>
                    </select>
                    <div id="majorOtherWrap" style="display: none; margin-top: 8px;">
                        <input type="text" id="majorOther" class="form-control" placeholder="اكتبي التخصص" oninput="syncProfileSelect('majorSelect', 'majorOther', 'majorValue')">
                    </div>
                    <input type="hidden" name="major" id="majorValue" value="{{ old('major', $user->major) }}">
                </div>

                @php $currentLevel = old('level', $user->level); @endphp
                <div class="form-group">
                    <label for="level">المستوى الدراسي</label>
                    <select id="level" name="level" class="form-control">
                        <option value="">-- اختاري المستوى --</option>
                        <option value="المستوى الأول" {{ $currentLevel === 'المستوى الأول' ? 'selected' : '' }}>المستوى الأول</option>
                        <option value="المستوى الثاني" {{ $currentLevel === 'المستوى الثاني' ? 'selected' : '' }}>المستوى الثاني</option>
                        <option value="المستوى الثالث" {{ $currentLevel === 'المستوى الثالث' ? 'selected' : '' }}>المستوى الثالث</option>
                        <option value="المستوى الرابع" {{ $currentLevel === 'المستوى الرابع' ? 'selected' : '' }}>المستوى الرابع</option>
                        <option value="خريج" {{ $currentLevel === 'خريج' ? 'selected' : '' }}>خريج</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bio">نبذة عنك</label>
                    <input type="text" id="bio" name="bio" value="{{ old('bio', $user->bio) }}" class="form-control" placeholder="عرّف بنفسك في جملتين">
                </div>

                <div class="form-group">
                    <label for="portfolio">رابط أعمالك أو سيرتك الذاتية</label>
                    <input type="url" id="portfolio" name="portfolio" value="{{ old('portfolio', $user->portfolio) }}" class="form-control ltr-input" placeholder="https://github.com/">
                </div>

                <div class="form-group">
                    <label for="email">البريد الإلكتروني</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
                </div>

                <div class="form-group">
                    <label for="phone">رقم الهاتف (اختياري)</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control">
                </div>

                <!-- قسم مهاراتي -->
                <div class="form-group skills-section">
                    <label>مهاراتي</label>
                    @if (!empty($user->exam_completed))
                        @php
                            $trackLabel = match ($user->exam_track ?? null) {
                                'web' => 'تطوير الويب',
                                'ai' => 'الذكاء الاصطناعي',
                                default => 'تحديد المستوى',
                            };
                        @endphp
                        <p class="helper-text" style="color: #117A76; font-weight: 700;">
                            {{ $trackLabel }} — النتيجة: {{ $user->exam_score ?? 0 }} / 20 ({{ $user->exam_level ?? 'غير محدد' }})
                        </p>
                    @else
                        <p class="helper-text">تظهر هنا مستوياتك بعد أداء الاختبار</p>
                    @endif
                </div>

                <!-- صندوق إظهار ملفي للجهات -->
                <div class="visibility-box">
                    <div class="visibility-info">
                        <h4>إظهار ملفي للجهات</h4>
                        <p>عند التفعيل تستطيع الجهات الموثقة رؤية ملفك ونتيجة اختبارك وإرسال طلب تواصل. لا تظهر بيانات التواصل إلا بعد موافقتك.</p>
                    </div>
                    <label class="toggle-switch">
                        <input type="checkbox" name="is_visible" value="1" {{ old('is_visible', $user->is_visible) ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                </div>

                <!-- أزرار الحفظ والإلغاء -->
                <div class="form-actions">
                    <button type="submit" class="btn-save">حفظ التغييرات</button>
                    <a href="{{ route('student.dashboard') }}" class="btn-cancel">إلغاء</a>
                </div>
            </form>
        </div>
    </main>
</div>

<script>
    function syncProfileSelect(selectId, otherInputId, hiddenId) {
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

    function initProfileDropdown(selectId, otherInputId, hiddenId) {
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
        syncProfileSelect(selectId, otherInputId, hiddenId);
    }

    document.addEventListener('DOMContentLoaded', () => {
        initProfileDropdown('universitySelect', 'universityOther', 'universityValue');
        initProfileDropdown('majorSelect', 'majorOther', 'majorValue');
    });
</script>

</body>
</html>