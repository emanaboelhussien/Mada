<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلاب المتاحون - منصة مدى</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/entity-dashboard.css') }}">
</head>
<body>

<div class="dashboard-wrapper">
    <aside class="sidebar">
        <div>
            <div class="sidebar-logo">
                <h2>مدى</h2>
                <span class="entity-role-badge">حساب جهة</span>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('entity.dashboard') }}" class="nav-item">
                    <i class="fas fa-th-large"></i>
                    <span>لوحة الجهة</span>
                </a>
                <a href="{{ route('entity.students') }}" class="nav-item active">
                    <i class="fas fa-user-graduate"></i>
                    <span>الطلاب المتاحون</span>
                </a>
                <a href="{{ route('entity.requests') }}" class="nav-item">
                    <i class="far fa-paper-plane"></i>
                    <span>طلبات التواصل</span>
                </a>
                <a href="{{ route('entity.profile') }}" class="nav-item">
                    <i class="far fa-building"></i>
                    <span>ملف الجهة</span>
                </a>
            </nav>
        </div>

        <div class="sidebar-footer">
            <a href="{{ url('/') }}" class="nav-item">
                <i class="fas fa-home"></i>
                <span>العودة للرئيسية</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 6px;">
                @csrf
                <button type="submit" class="nav-item" style="width: 100%; background: none; border: none; cursor: pointer; text-align: right;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        <header class="dashboard-header">
            <div>
                <h1>الطلاب المتاحون</h1>
                <p>تصفّحي ملفات الطلاب المفعّلة للظهور للجهات وقيميهم حسب التخصص ونتيجة الاختبار.</p>
            </div>
        </header>

        @if (session('success'))
            <div style="background: #e6f4ea; color: #137333; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background: #fce8e6; color: #c5221f; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                {{ session('error') }}
            </div>
        @endif

        <div class="students-toolbar">
            <div class="search-box">
                <input type="text" id="studentSearch" class="search-input" placeholder="ابحثي بالاسم أو التخصص أو الجامعة أو المسار...">
            </div>

            <div class="filter-tabs">
                <button type="button" class="filter-tab active" data-filter="all">الكل</button>
                <button type="button" class="filter-tab" data-filter="exam-passed">مجتازو الاختبار</button>
            </div>
        </div>

        <section class="students-grid">
            @forelse ($students as $student)
                @php
                    $requestStatus = $sentRequests[$student->id] ?? null;
                    $examCompleted = (bool) ($student->exam_completed ?? false);
                    $trackLabel = match ($student->exam_track ?? null) {
                        'web' => 'تطوير الويب',
                        'ai' => 'الذكاء الاصطناعي',
                        default => null,
                    };
                @endphp
                <article
                    class="student-card"
                    data-search="{{ $student->name }} {{ $student->major }} {{ $student->university }} {{ $trackLabel }} {{ $student->exam_level }}"
                    data-exam="{{ $examCompleted ? '1' : '0' }}"
                >
                    <div>
                        <div class="student-card-top">
                            <div>
                                <h2 class="student-name">{{ $student->name }}</h2>
                                <p class="student-sub">
                                    {{ $student->university ?? 'جامعة غير محددة' }} -
                                    {{ $student->major ?? 'تخصص غير محدد' }}
                                    @if ($student->level)
                                        - {{ $student->level }}
                                    @endif
                                </p>
                            </div>
                            <span class="badge-level">
                                @if ($examCompleted)
                                    {{ $student->exam_level ?? 'مجتاز' }}
                                @else
                                    متاح للجهات
                                @endif
                            </span>
                        </div>

                        @if ($examCompleted)
                            <div style="margin: 8px 0; font-size: 0.85rem; color: #334155;">
                                <strong>اختبار المستوى:</strong>
                                {{ $trackLabel ?? 'عام' }}
                                @if (!is_null($student->exam_score))
                                    ({{ $student->exam_score }}/20)
                                @endif
                            </div>
                        @endif

                        <p class="student-bio">
                            {{ $student->bio ?? 'طالب مسجل في منصة مدى ومفعّل للظهور أمام الجهات.' }}
                        </p>
                    </div>

                    <div class="student-card-footer">
                        <span class="student-sub">
                            @if (!empty($student->portfolio))
                                <a href="{{ $student->portfolio }}" target="_blank" rel="noopener" class="panel-link">
                                    <i class="fas fa-external-link-alt"></i> معرض الأعمال
                                </a>
                            @else
                                ملف تعريفي مفعّل
                            @endif
                        </span>

                        @if ($requestStatus === 'approved')
                            <button type="button" class="btn-outline" disabled style="opacity: 0.7; cursor: not-allowed;">
                                تمت الموافقة
                            </button>
                        @elseif ($requestStatus === 'pending')
                            <button type="button" class="btn-outline" disabled style="opacity: 0.7; cursor: not-allowed;">
                                بانتظار الرد
                            </button>
                        @else
                            <button
                                type="button"
                                class="btn-outline"
                                onclick="openContactModal({{ $student->id }}, @js($student->name))"
                            >
                                طلب تواصل
                            </button>
                        @endif
                    </div>
                </article>
            @empty
                <p style="color: #64748b; padding: 16px;">لا يوجد طلاب متاحون للظهور حالياً.</p>
            @endforelse
        </section>
    </main>
</div>

<!-- نافذة تأكيد طلب التواصل -->
<div class="modal-overlay" id="contactModal">
    <div class="modal-box">
        <h2 class="modal-title">إرسال طلب تواصل</h2>
        <p class="modal-desc" id="contactModalDesc">هل ترغبين بإرسال طلب تواصل للطالب؟</p>

        <form action="{{ route('entity.requests.store') }}" method="POST" id="contactRequestForm">
            @csrf
            <input type="hidden" name="student_id" id="modalStudentId">

            <div class="form-group" style="margin-bottom: 12px; text-align: right;">
                <label class="form-label" for="opportunityTypeSelect">نوع الفرصة</label>
                <select id="opportunityTypeSelect" name="opportunity_type" class="form-control">
                    <option value="تدريب ميداني">تدريب ميداني</option>
                    <option value="منحة">منحة</option>
                    <option value="مشروع بحثي">مشروع بحثي</option>
                    <option value="عمل حر">عمل حر</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 12px; text-align: right;">
                <label class="form-label" for="opportunityTitleInput">عنوان الفرصة / السبب</label>
                <input type="text" id="opportunityTitleInput" name="opportunity_title" class="form-control" placeholder="مثال: تطوير واجهات Laravel">
            </div>

            <div class="form-group" style="margin-bottom: 16px; text-align: right;">
                <label class="form-label" for="requestMessageInput">رسالة مبدئية (سبب الاختيار)</label>
                <textarea id="requestMessageInput" name="message" class="form-control" rows="3" placeholder="اكتبي رسالة مختصرة توضح سبب اختيار الطالب..."></textarea>
            </div>

            <div class="modal-actions">
                <button type="submit" class="btn-modal-confirm">تأكيد الطلب</button>
                <button type="button" class="btn-modal-cancel" onclick="closeContactModal()">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
    const searchInput = document.getElementById('studentSearch');
    const filterTabs = document.querySelectorAll('.filter-tab');
    const cards = document.querySelectorAll('.student-card');
    let activeFilter = 'all';

    function applyFilters() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();

        cards.forEach(card => {
            const searchText = (card.dataset.search || '').toLowerCase();
            const examPassed = card.dataset.exam === '1';

            const matchesQuery = !query || searchText.includes(query);
            const matchesTab = activeFilter === 'all' || (activeFilter === 'exam-passed' && examPassed);

            card.style.display = (matchesQuery && matchesTab) ? 'flex' : 'none';
        });
    }

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            activeFilter = tab.dataset.filter;
            applyFilters();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    const contactModal = document.getElementById('contactModal');
    const contactModalDesc = document.getElementById('contactModalDesc');
    const modalStudentId = document.getElementById('modalStudentId');

    function openContactModal(studentId, studentName) {
        modalStudentId.value = studentId;
        contactModalDesc.textContent = 'إرسال طلب تواصل إلى: ' + studentName;
        contactModal.style.display = 'flex';
    }

    function closeContactModal() {
        contactModal.style.display = 'none';
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeContactModal();
        }
    });

    if (contactModal) {
        contactModal.addEventListener('click', (event) => {
            if (event.target === contactModal) {
                closeContactModal();
            }
        });
    }
</script>

</body>
</html>
