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
<<<<<<< HEAD
            <form action="{{ route('logout') }}" method="POST" class="logout-form">
                @csrf
                <button type="submit" class="nav-item logout-link" style="width: 100%; background: none; border: none; cursor: pointer; text-align: right; font-family: inherit; font-size: inherit;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </button>
            </form>

=======
>>>>>>> 5400a3e (Finalize student-entity contact request flow and privacy controls)
            <a href="{{ url('/') }}" class="nav-item">
                <i class="fas fa-home"></i>
                <span>العودة للرئيسية</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" style="margin-top: 6px;">
                @csrf
                <button type="submit" class="nav-item logout-link" style="width: 100%; background: none; border: none; cursor: pointer; text-align: right;">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>تسجيل الخروج</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- المحتوى الرئيسي -->
    <main class="main-content">
        <header class="dashboard-header" style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
            <h1>طلبات التواصل الواردة</h1>
            <span class="badge badge-soon" style="font-size: 0.9rem; padding: 0.35rem 0.9rem;">
                الإجمالي: {{ $incomingRequests->count() }}
            </span>
        </header>

        @if (session('status'))
            <div style="background: #e6f4ea; color: #137333; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-weight: 600;">
                {{ session('status') }}
            </div>
        @endif

        <!-- طلبات التواصل الواردة من الجهات -->
        <section id="incoming-requests" class="requests-list" style="display: flex; flex-direction: column; gap: 1rem;">
            @forelse ($incomingRequests as $req)
                @php
                    $entity = $req->entity;
                    $entityName = $entity->entity_name ?? $entity->name ?? 'جهة';
                    $websiteUrl = !empty($entity?->website)
                        ? (preg_match('#^https?://#i', $entity->website) ? $entity->website : 'https://' . $entity->website)
                        : null;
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
<<<<<<< HEAD
                                    {{ $req->created_at?->locale('ar')->diffForHumans() }} • بخصوص: {{ $req->opportunity_title ?? 'فرصة تواصل' }}
=======
                                    {{ $req->created_at?->diffForHumans() }} • بخصوص: {{ $req->opportunity_title ?? 'فرصة تواصل' }}
                                    @if (!empty($entity?->entity_type))
                                        • {{ $entity->entity_type }}
                                    @endif
>>>>>>> 5400a3e (Finalize student-entity contact request flow and privacy controls)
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
                            @if (!empty($entity->email))
<<<<<<< HEAD
                                <a href="mailto:{{ $entity->email }}"><i class="far fa-envelope"></i> {{ $entity->email }}</a>
=======
                                <span><i class="far fa-envelope"></i> {{ $entity->email }}</span>
>>>>>>> 5400a3e (Finalize student-entity contact request flow and privacy controls)
                            @endif
                            @if (!empty($entity->phone))
                                <span><i class="fas fa-phone-alt"></i> {{ $entity->phone }}</span>
                            @endif
<<<<<<< HEAD
                            @if ($websiteUrl)
                                <a href="{{ $websiteUrl }}" target="_blank" rel="noopener noreferrer">
                                    <i class="fas fa-globe"></i> {{ $entity->website }}
=======
                            @if (!empty($entity->location))
                                <span><i class="fas fa-map-marker-alt"></i> {{ $entity->location }}</span>
                            @endif
                            @if (!empty($entity->website))
                                <a href="{{ $entity->website }}" target="_blank" rel="noopener">
                                    <i class="fas fa-globe"></i> الموقع الرسمي
>>>>>>> 5400a3e (Finalize student-entity contact request flow and privacy controls)
                                </a>
                            @endif
                        </div>
                    @elseif ($req->status === 'rejected')
                        <p style="color: #64748b; font-size: 0.88rem; margin-top: 8px;">
                            تم رفض الطلب وبقيت بيانات تواصلك مخفية عن هذه الجهة.
                        </p>
                    @endif
                </div>
            @empty
                <div class="request-card">
                    <p style="color: #64748b; margin: 0;">لا توجد طلبات تواصل واردة من الجهات حالياً.</p>
                </div>
            @endforelse
        </section>
    </main>
</div>

</body>
</html>
