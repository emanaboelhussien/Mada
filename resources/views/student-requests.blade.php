<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الطلبات - منصة مدى</title>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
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
            <a href="{{ route('student.opportunities') }}" class="nav-item">
                <i class="fas fa-graduation-cap"></i>
                <span>التدريب والمنح</span>
            </a>
            <a href="{{ route('student.requests') }}" class="nav-item active">
                <i class="far fa-envelope"></i>
                <span>الطلبات</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="{{ url('/') }}" class="nav-item logout-link">
                <i class="fas fa-sign-out-alt"></i>
                <span>العودة للرئيسية</span>
            </a>
        </div>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <header class="dashboard-header">
            <h1>الطلبات</h1>
        </header>

        @if (session('status'))
            <div style="background: #e6f4ea; color: #137333; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                {{ session('status') }}
            </div>
        @endif

        <!-- أزرار التبويب (Tabs) -->
        <div class="requests-tabs">
            <button type="button" class="req-tab active" onclick="switchRequestTab('incoming', this)">
                طلبات التواصل الواردة <span class="tab-count">{{ $incomingRequests->count() }}</span>
            </button>
            <button type="button" class="req-tab" onclick="switchRequestTab('submitted', this)">
                طلباتي المقدمة <span class="tab-count">0</span>
            </button>
        </div>

        <!-- القسم الأول: طلبات التواصل الواردة من الجهات -->
        <section id="incoming-requests" class="requests-list">
            @forelse ($incomingRequests as $req)
                @php
                    $entity = $req->entity;
                    $entityName = $entity->entity_name ?? $entity->name ?? 'جهة';
                @endphp
                <div class="request-card">
                    <div class="request-header">
                        <div class="entity-info">
                            <div class="entity-avatar">
                                <i class="far fa-building"></i>
                            </div>
                            <div>
                                <h3 class="entity-name">
                                    {{ $entityName }}
                                    @if ($entity?->is_approved)
                                        <span class="verified-badge"><i class="fas fa-check-circle"></i> جهة موثقة</span>
                                    @endif
                                </h3>
                                <span class="request-date">
                                    {{ $req->created_at?->diffForHumans() }} • بخصوص: {{ $req->opportunity_title ?? 'فرصة تواصل' }}
                                </span>
                            </div>
                        </div>

                        @if ($req->status === 'approved')
                            <span class="badge badge-open">تم القبول</span>
                        @elseif ($req->status === 'rejected')
                            <span class="badge badge-closed">مرفوض</span>
                        @else
                            <span class="badge badge-soon">بانتظار ردك</span>
                        @endif
                    </div>

                    @if (!empty($req->message))
                        <p class="request-message">{{ $req->message }}</p>
                    @endif

                    @if ($req->status === 'pending')
                        <div class="request-actions">
                            <form action="{{ route('student.requests.respond', $req) }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" class="btn-accept">قبول طلب التواصل</button>
                            </form>
                            <form action="{{ route('student.requests.respond', $req) }}" method="POST" style="display: inline;">
                                @csrf
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" class="btn-reject">رفض</button>
                            </form>
                        </div>
                    @elseif ($req->status === 'approved' && $entity)
                        <div class="contact-revealed-box">
                            <span><i class="far fa-envelope"></i> {{ $entity->email }}</span>
                            @if (!empty($entity->phone))
                                <span><i class="fas fa-phone-alt"></i> {{ $entity->phone }}</span>
                            @endif
                            @if (!empty($entity->website))
                                <span><i class="fas fa-globe"></i> {{ $entity->website }}</span>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <div class="request-card">
                    <p style="color: #64748b; margin: 0;">لا توجد طلبات تواصل واردة من الجهات حالياً.</p>
                </div>
            @endforelse
        </section>

        <!-- القسم الثاني: طلباتي المقدمة على الفرص (مخفي مبدئياً) -->
        <section id="submitted-requests" class="requests-list" style="display: none;">
            <div class="request-card">
                <p style="color: #64748b; margin: 0;">لا توجد طلبات مقدمة على الفرص حالياً.</p>
            </div>
        </section>
    </main>
</div>

<script>
    function switchRequestTab(tabName, btn) {
        document.querySelectorAll('.req-tab').forEach(t => t.classList.remove('active'));
        btn.classList.add('active');

        if (tabName === 'incoming') {
            document.getElementById('incoming-requests').style.display = 'flex';
            document.getElementById('submitted-requests').style.display = 'none';
        } else {
            document.getElementById('incoming-requests').style.display = 'none';
            document.getElementById('submitted-requests').style.display = 'flex';
        }
    }
</script>

</body>
</html>