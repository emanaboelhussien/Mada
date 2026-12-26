<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>التدريب و المنح - منصة مدى</title>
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
            <a href="{{ route('student.profile') }}" class="nav-item">
                <i class="far fa-user"></i>
                <span>ملفي الشخصي</span>
            </a>
            <a href="{{ route('student.exam') }}" class="nav-item">
                <i class="far fa-check-square"></i>
                <span>الاختبار</span>
            </a>
            <a href="{{ route('student.opportunities') }}" class="nav-item active">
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
            <h1>التدريب و المنح</h1>
        </header>

        <!-- قسم البحث والتصفية (Filters) -->
        <div class="filter-section">
            <div class="search-box">
                <input type="text" id="oppSearchInput" class="search-input" placeholder="ابحث عن فرصة" oninput="applyOppFilters()">
            </div>

            <div class="filter-controls">
                <div class="filter-tabs">
                    <button type="button" class="filter-tab active" onclick="setTypeFilter('all', this)">الكل</button>
                    <button type="button" class="filter-tab" onclick="setTypeFilter('تدريب ميداني', this)">تدريب ميداني</button>
                    <button type="button" class="filter-tab" onclick="setTypeFilter('منح', this)">منح</button>
                </div>

                <div class="filter-select-group">
                    <select id="oppFieldSelect" class="filter-select" onchange="applyOppFilters()">
                        <option value="">المجال، الحالة: مفتوحة/مغلقة</option>
                        <option value="open">مفتوحة</option>
                        <option value="closed">مغلقة</option>
                        <option value="field:تطوير الويب">تطوير الويب - مفتوحة</option>
                        <option value="field:الذكاء الاصطناعي">الذكاء الاصطناعي - مفتوحة</option>
                    </select>
                    <button type="button" class="btn-apply-filter" onclick="applyOppFilters()">تطبيق</button>
                </div>
            </div>
        </div>

        <!-- شبكة بطاقات الفرص -->
        <div class="opportunities-grid" id="opportunitiesGrid">
            @forelse ($opportunities ?? [] as $opportunity)
                @php
                    $statusRaw = trim((string) ($opportunity->status ?? 'مفتوحة'));
                    $isOpen = in_array(mb_strtolower($statusRaw), ['مفتوحة', 'open', 'active', '1'], true);
                    $deadlineText = optional($opportunity->deadline)->format('d/m/Y') ?? 'غير محدد';
                    $verifiedText = optional($opportunity->last_verified_at)->format('d/m/Y') ?? optional($opportunity->created_at)->format('d/m/Y');
                    $searchableText = mb_strtolower(
                        ($opportunity->title ?? '') . ' ' .
                        ($opportunity->organization_name ?? '') . ' ' .
                        ($opportunity->field ?? '') . ' ' .
                        ($opportunity->type ?? '')
                    );
                @endphp
                <div class="opp-card"
                     data-search="{{ $searchableText }}"
                     data-type="{{ trim((string) ($opportunity->type ?? '')) }}"
                     data-field="{{ trim((string) ($opportunity->field ?? '')) }}"
                     data-status="{{ $isOpen ? 'open' : 'closed' }}">
                    <div class="opp-badges">
                        <span class="badge badge-type">{{ $opportunity->type }}</span>
                        <span class="badge {{ $isOpen ? 'badge-open' : 'badge-closed' }}">
                            {{ $isOpen ? 'مفتوحة' : 'مغلقة' }}
                        </span>
                    </div>
                    <h3 class="opp-title">{{ $opportunity->title }}</h3>
                    <div class="opp-meta">
                        <p>
                            الجهة: {{ $opportunity->organization_name }}
                            @if (!empty($opportunity->field))
                                ، المجال: {{ $opportunity->field }}
                            @endif
                        </p>
                        <p>آخر موعد للتقديم: {{ $deadlineText }}</p>
                        <p>آخر تحقق: {{ $verifiedText }}</p>
                    </div>
                    <div class="opp-footer">
                        <button type="button"
                                class="btn-details"
                                onclick="openOppDetails(this)"
                                data-opp-title='@json($opportunity->title ?? "")'
                                data-opp-type='@json($opportunity->type ?? "")'
                                data-opp-status='@json($isOpen ? "مفتوحة" : "مغلقة")'
                                data-opp-is-open="{{ $isOpen ? '1' : '0' }}"
                                data-opp-org='@json($opportunity->organization_name ?? "")'
                                data-opp-field='@json($opportunity->field ?? "عام")'
                                data-opp-deadline='@json($deadlineText)'
                                data-opp-verified='@json($verifiedText)'
                                data-opp-description='@json($opportunity->description ?? "لا يوجد وصف إضافي متاح لهذه الفرصة حالياً.")'
                                data-opp-requirements='@json($opportunity->requirements ?? "")'
                                data-opp-link='@json($opportunity->apply_url ?? $opportunity->link ?? $opportunity->url ?? "")'>
                            التفاصيل
                        </button>
                    </div>
                </div>
            @empty
                <p class="empty-opportunities-msg">
                    لا توجد فرص تدريب أو منح متاحة حالياً.
                </p>
            @endforelse
        </div>
    </main>
</div>

<!-- النافذة المنبثقة لتفاصيل الفرصة / المنحة -->
<div class="opp-modal-overlay" id="oppDetailsModal" onclick="closeOppDetailsOnOverlay(event)">
    <div class="opp-modal-box">
        <button type="button" class="opp-modal-close" onclick="closeOppDetails()" title="إغلاق">
            <i class="fas fa-times"></i>
        </button>

        <div class="opp-modal-badges">
            <span class="badge badge-type" id="modalOppType"></span>
            <span class="badge" id="modalOppStatus"></span>
        </div>

        <h3 class="opp-modal-title" id="modalOppTitle"></h3>

        <div class="opp-modal-info-grid">
            <div><strong>الجهة المعلنة:</strong> <span id="modalOppOrg"></span></div>
            <div><strong>المجال:</strong> <span id="modalOppField"></span></div>
            <div><strong>آخر موعد للتقديم:</strong> <span id="modalOppDeadline"></span></div>
            <div><strong>تاريخ التحقق:</strong> <span id="modalOppVerified"></span></div>
        </div>

        <div class="opp-modal-section">
            <h4>تفاصيل الفرصة</h4>
            <p id="modalOppDescription"></p>
        </div>

        <div class="opp-modal-section opp-modal-hidden" id="modalRequirementsWrapper">
            <h4>الشروط والمتطلبات</h4>
            <p id="modalOppRequirements"></p>
        </div>

        <div class="opp-modal-actions">
            <a href="#" target="_blank" rel="noopener noreferrer" class="btn-modal-apply opp-modal-hidden" id="modalOppApplyBtn">
                <span>التقديم عبر الموقع الرسمي</span>
                <i class="fas fa-external-link-alt"></i>
            </a>
            <button type="button" class="btn-modal-close-secondary" onclick="closeOppDetails()">إغلاق</button>
        </div>
    </div>
</div>

<script>
    let selectedOppType = 'all';

    function safeParseData(val, fallback = '') {
        if (!val) return fallback;
        try {
            return JSON.parse(val);
        } catch (e) {
            return val;
        }
    }

    function isSafeExternalUrl(url) {
        const trimmed = (url || '').trim();
        if (!trimmed) return false;
        try {
            const parsed = new URL(trimmed, window.location.origin);
            return parsed.protocol === 'https:' || parsed.protocol === 'http:';
        } catch (e) {
            return false;
        }
    }

    function setTypeFilter(type, btn) {
        selectedOppType = type;
        document.querySelectorAll('.filter-tabs .filter-tab').forEach(tab => tab.classList.remove('active'));
        if (btn) btn.classList.add('active');
        applyOppFilters();
    }

    function applyOppFilters() {
        const searchInput = document.getElementById('oppSearchInput');
        const selectEl = document.getElementById('oppFieldSelect');

        const searchTerm = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const selectVal = selectEl ? selectEl.value : '';

        document.querySelectorAll('#opportunitiesGrid .opp-card').forEach(card => {
            const searchText = (card.dataset.search || '').toLowerCase();
            const cardType = (card.dataset.type || '').trim();
            const cardField = (card.dataset.field || '').trim();
            const cardStatus = (card.dataset.status || '').trim();

            const matchesSearch = !searchTerm || searchText.includes(searchTerm);

            let matchesType = true;
            if (selectedOppType === 'تدريب ميداني') {
                matchesType = cardType.includes('تدريب');
            } else if (selectedOppType === 'منح') {
                matchesType = cardType.includes('منح') || cardType.includes('منحة');
            }

            let matchesSelect = true;
            if (selectVal === 'open') {
                matchesSelect = (cardStatus === 'open');
            } else if (selectVal === 'closed') {
                matchesSelect = (cardStatus === 'closed');
            } else if (selectVal.startsWith('field:')) {
                const chosenField = selectVal.replace('field:', '').trim();
                matchesSelect = (cardField === chosenField && cardStatus === 'open');
            }

            card.style.display = (matchesSearch && matchesType && matchesSelect) ? '' : 'none';
        });
    }

    function openOppDetails(btn) {
        const title = safeParseData(btn.dataset.oppTitle, '');
        const type = safeParseData(btn.dataset.oppType, '');
        const status = safeParseData(btn.dataset.oppStatus, '');
        const isOpen = btn.dataset.oppIsOpen === '1';
        const org = safeParseData(btn.dataset.oppOrg, '');
        const field = safeParseData(btn.dataset.oppField, 'عام');
        const deadline = safeParseData(btn.dataset.oppDeadline, 'غير محدد');
        const verified = safeParseData(btn.dataset.oppVerified, '-');
        const description = safeParseData(btn.dataset.oppDescription, 'لا يوجد وصف إضافي.');
        const requirements = safeParseData(btn.dataset.oppRequirements, '');
        const link = safeParseData(btn.dataset.oppLink, '');

        document.getElementById('modalOppTitle').textContent = title;
        document.getElementById('modalOppType').textContent = type;

        const statusBadge = document.getElementById('modalOppStatus');
        statusBadge.textContent = status;
        statusBadge.className = 'badge ' + (isOpen ? 'badge-open' : 'badge-closed');

        document.getElementById('modalOppOrg').textContent = org;
        document.getElementById('modalOppField').textContent = field || 'عام';
        document.getElementById('modalOppDeadline').textContent = deadline || 'غير محدد';
        document.getElementById('modalOppVerified').textContent = verified || '-';
        document.getElementById('modalOppDescription').textContent = description || 'لا يوجد وصف إضافي.';

        const reqWrapper = document.getElementById('modalRequirementsWrapper');
        const reqText = (requirements || '').trim();
        if (reqText) {
            document.getElementById('modalOppRequirements').textContent = reqText;
            reqWrapper.classList.remove('opp-modal-hidden');
        } else {
            reqWrapper.classList.add('opp-modal-hidden');
        }

        const applyBtn = document.getElementById('modalOppApplyBtn');
        const applyLink = (link || '').trim();
        if (isOpen && isSafeExternalUrl(applyLink)) {
            applyBtn.href = applyLink;
            applyBtn.classList.remove('opp-modal-hidden');
            applyBtn.style.display = 'inline-flex';
        } else {
            applyBtn.removeAttribute('href');
            applyBtn.classList.add('opp-modal-hidden');
            applyBtn.style.display = 'none';
        }

        document.getElementById('oppDetailsModal').classList.add('active');
    }

    function closeOppDetails() {
        document.getElementById('oppDetailsModal').classList.remove('active');
    }

    function closeOppDetailsOnOverlay(event) {
        if (event.target.id === 'oppDetailsModal') {
            closeOppDetails();
        }
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeOppDetails();
        }
    });
</script>

</body>
</html>