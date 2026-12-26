<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>طلبات التواصل - منصة مدى</title>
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
                <a href="{{ route('entity.students') }}" class="nav-item">
                    <i class="fas fa-user-graduate"></i>
                    <span>الطلاب المتاحون</span>
                </a>
                <a href="{{ route('entity.requests') }}" class="nav-item active">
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
                <h1>طلبات التواصل</h1>
                <p>تابعي طلبات التواصل المرسلة للطلاب وحالة كل طلب (قيد الانتظار، تمت الموافقة، مرفوض).</p>
            </div>
        </header>

        <div class="students-toolbar">
            <div class="search-box">
                <input type="text" id="requestSearch" class="search-input" placeholder="ابحثي باسم الطالب أو التخصص...">
            </div>

            <div class="filter-tabs">
                <button type="button" class="filter-tab active" data-status="all">الكل</button>
                <button type="button" class="filter-tab" data-status="pending">قيد الانتظار</button>
                <button type="button" class="filter-tab" data-status="approved">تمت الموافقة</button>
                <button type="button" class="filter-tab" data-status="rejected">مرفوض</button>
            </div>
        </div>

        <section class="requests-list">
            @forelse ($requests as $req)
                @php
                    $statusLabel = match ($req->status) {
                        'approved' => 'تمت الموافقة',
                        'rejected' => 'مرفوض',
                        default => 'قيد الانتظار',
                    };
                    $statusClass = match ($req->status) {
                        'approved' => 'status-approved',
                        'rejected' => 'status-rejected',
                        default => 'status-pending',
                    };
                    $student = $req->student;
                    $studentName = $student->name ?? 'طالب';
                    $studentMajor = $student->major ?? 'تخصص غير محدد';
                @endphp
                <article
                    class="request-card"
                    data-status="{{ $req->status }}"
                    data-search="{{ $studentName }} {{ $studentMajor }} {{ $req->opportunity_title }}"
                >
                    <div class="request-info">
                        <div class="request-top">
                            <h2 class="request-student-name">{{ $studentName }}</h2>
                            <span class="status-badge {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                        <p class="request-meta">
                            {{ $studentMajor }} • الفرصة: {{ $req->opportunity_title ?? 'تواصل عام' }} •
                            {{ $req->created_at?->diffForHumans() }}
                        </p>
                        <p class="request-note">{{ $req->message ?? 'لا توجد رسالة إضافية.' }}</p>

                        @if ($req->status === 'approved' && $student)
                            <div style="margin-top: 10px; padding: 10px 12px; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; font-size: 0.9rem; color: #166534; display: flex; flex-wrap: wrap; gap: 14px;">
                                @if (!empty($student->email))
                                    <a href="mailto:{{ $student->email }}" style="color: #166534; text-decoration: none;">
                                        <i class="far fa-envelope"></i> {{ $student->email }}
                                    </a>
                                @endif
                                @if (!empty($student->phone))
                                    <a href="tel:{{ $student->phone }}" style="color: #166534; text-decoration: none;">
                                        <i class="fas fa-phone"></i> {{ $student->phone }}
                                    </a>
                                @endif
                                @if (!empty($student->portfolio))
                                    <a href="{{ $student->portfolio }}" target="_blank" rel="noopener" style="color: #15803d; font-weight: 600; text-decoration: underline;">
                                        <i class="fas fa-external-link-alt"></i> معرض الأعمال
                                    </a>
                                @endif
                            </div>
                        @else
                            <p style="margin-top: 8px; font-size: 0.85rem; color: #64748b;">
                                <i class="fas fa-lock"></i> بيانات التواصل مخفية لحين موافقة الطالب على الطلب.
                            </p>
                        @endif
                    </div>
                </article>
            @empty
                <p style="color: #64748b; padding: 16px;">لا توجد طلبات تواصل مرسلة حتى الآن.</p>
            @endforelse
        </section>
    </main>
</div>

<script>
    const searchInput = document.getElementById('requestSearch');
    const filterTabs = document.querySelectorAll('.filter-tab');
    const cards = document.querySelectorAll('.request-card');
    let activeStatus = 'all';

    function filterRequests() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        cards.forEach(card => {
            const matchesStatus = activeStatus === 'all' || card.dataset.status === activeStatus;
            const matchesSearch = !query || (card.dataset.search || '').toLowerCase().includes(query);
            card.style.display = (matchesStatus && matchesSearch) ? 'flex' : 'none';
        });
    }

    filterTabs.forEach(tab => {
        tab.addEventListener('click', () => {
            filterTabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');
            activeStatus = tab.dataset.status;
            filterRequests();
        });
    });

    if (searchInput) {
        searchInput.addEventListener('input', filterRequests);
    }
</script>
</body>
</html>
