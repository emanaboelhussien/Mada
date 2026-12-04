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
                    $studentName = $req->student->name ?? 'طالب';
                    $studentMajor = $req->student->major ?? 'تخصص غير محدد';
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
                    </div>
                    <div class="request-actions">
                        <button
                            type="button"
                            class="btn-outline"
                            onclick="openRequestModal(@js($studentName), @js($statusLabel), @js($req->message ?? ''))"
                        >
                            عرض التفاصيل
                        </button>
                    </div>
                </article>
            @empty
                <p style="color: #64748b; padding: 16px;">لا توجد طلبات تواصل مرسلة حتى الآن.</p>
            @endforelse
        </section>
    </main>
</div>

<!-- نافذة تفاصيل الطلب -->
<div class="modal-overlay" id="requestModal">
    <div class="modal-box">
        <h2 class="modal-title" id="requestModalTitle">تفاصيل طلب التواصل</h2>
        <p class="modal-desc" id="requestModalDesc"></p>
        <div class="modal-actions">
            <button type="button" class="btn-modal-cancel" onclick="closeRequestModal()">إغلاق</button>
        </div>
    </div>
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

    const requestModal = document.getElementById('requestModal');
    const requestModalTitle = document.getElementById('requestModalTitle');
    const requestModalDesc = document.getElementById('requestModalDesc');

    function openRequestModal(name, status, note) {
        requestModalTitle.textContent = 'طلب تواصل: ' + name;
        requestModalDesc.textContent = 'الحالة الحالية: ' + status + (note ? ' — ' + note : '');
        requestModal.style.display = 'flex';
    }

    function closeRequestModal() {
        requestModal.style.display = 'none';
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeRequestModal();
    });

    if (requestModal) {
        requestModal.addEventListener('click', (e) => {
            if (e.target === requestModal) closeRequestModal();
        });
    }
</script>
</body>
</html>