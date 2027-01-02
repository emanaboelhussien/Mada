<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EntityController;
use App\Http\Controllers\EntityRegisterController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProfileController;
use App\Models\ContactRequest;
use App\Models\Opportunity;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

if (!function_exists('mada_normalize_external_url')) {
    function mada_normalize_external_url(?string $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '') {
            return null;
        }

        if (!preg_match('#^https?://#i', $url)) {
            $url = 'https://' . $url;
        }

        return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
    }
}

if (!function_exists('mada_ensure_approved_entity')) {
    function mada_ensure_approved_entity(): void
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'entity' && (bool) ($user->is_approved ?? false), 403);
    }
}

Route::get('/', function () {
    return view('welcome');
});

// صفحة تسجيل الدخول
Route::get('/login', function () {
    return view('login');
})->name('login');

// مسار استقبال بيانات الفورم والتحقق منها
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// تسجيل الخروج
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// صفحة إنشاء الحساب
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// صفحة تسجيل جهة جديدة
Route::view('/register-entity', 'register-entity')->name('register.entity');
Route::post('/register-entity', [EntityRegisterController::class, 'store'])->name('entity.register.store');

// مسارات الطالب المحمية (تتطلب تسجيل دخول)
Route::middleware('auth')->group(function () {
    // صفحة لوحة تحكم الطالب (بيانات ديناميكية حسب حساب الطالب)
    Route::get('/student/dashboard', function () {
        $user = Auth::user();
        abort_unless($user && $user->role === 'student', 403);

        $examCompleted = (bool) ($user->exam_completed ?? false);
        $examTrack = $user->exam_track;
        $examScore = $user->exam_score;
        $examLevel = $user->exam_level;
        $examTrackName = match ($examTrack) {
            'web' => 'تطوير الويب',
            'ai' => 'الذكاء الاصطناعي',
            default => 'تحديد المستوى',
        };

        $isVisible = (bool) ($user->is_visible ?? false);

        // طلبات التواصل المقبولة فقط (0 بالبداية، ويصير 1 عند قبول طلب)
        $requestsCount = ContactRequest::where('student_id', $user->id)
            ->where('status', 'approved')
            ->count();

        // عدد الطلبات المعلّقة (لو حابة تعرضي تنبيه بجانب رابط الطلبات)
        $pendingRequestsCount = ContactRequest::where('student_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $hasBio = !empty($user->bio);
        $hasPortfolio = !empty($user->portfolio);

        $completedSteps = ($examCompleted ? 1 : 0) + ($hasBio ? 1 : 0) + ($hasPortfolio ? 1 : 0);
        $completionPercent = round(($completedSteps / 3) * 100);

        $activities = collect();
        if ($examCompleted) {
            $activities->push((object) [
                'title' => "أنهيت اختبار تحديد المستوى في {$examTrackName} ({$examScore}/20 - {$examLevel})",
                'created_at' => $user->exam_completed_at,
            ]);
        }

        return view('student-dashboard', compact(
            'user',
            'examCompleted',
            'examTrack',
            'examScore',
            'examLevel',
            'examTrackName',
            'isVisible',
            'requestsCount',
            'pendingRequestsCount',
            'hasBio',
            'hasPortfolio',
            'completionPercent',
            'activities'
        ));
    })->name('student.dashboard');

    // صفحة ملفي الشخصي (عرض وتحديث)
    Route::get('/student/profile', [ProfileController::class, 'edit'])->name('student.profile');
    Route::post('/student/profile', [ProfileController::class, 'update'])->name('student.profile.update');

    // صفحة التدريب والمنح (جلب المفتوحة والمغلقة لعمل الفلاتر)
    Route::get('/student/opportunities', function () {
        abort_unless(Auth::user()?->role === 'student', 403);

        $opportunities = Opportunity::latest()->get();

        return view('student-opportunities', compact('opportunities'));
    })->name('student.opportunities');

    // صفحة الطلبات (عرض الطلبات الواردة من الجهات)
    Route::get('/student/requests', function () {
        abort_unless(Auth::user()?->role === 'student', 403);

        $incomingRequests = ContactRequest::with('entity')
            ->where('student_id', Auth::id())
            ->latest()
            ->get();

        return view('student-requests', compact('incomingRequests'));
    })->name('student.requests');

    // قبول أو رفض طلب تواصل من جهة
    Route::post('/student/requests/{contactRequest}/respond', function (Request $request, ContactRequest $contactRequest) {
        abort_unless((int) $contactRequest->student_id === (int) Auth::id(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $contactRequest->update(['status' => $validated['status']]);

        return redirect()->route('student.requests')
            ->with(
                'status',
                $validated['status'] === 'approved'
                    ? 'تم قبول طلب التواصل، وأصبحت بيانات تواصلك متاحة للجهة.'
                    : 'تم رفض طلب التواصل وبقيت بيانات تواصلك مخفية.'
            );
    })->name('student.requests.respond');

    // صفحة الاختبار (تحديد المستوى من 20 سؤالاً: تطوير ويب / ذكاء اصطناعي)
    Route::get('/student/exam', [ExamController::class, 'show'])->name('student.exam');
    Route::post('/student/exam', [ExamController::class, 'submit'])->name('student.exam.submit');
});

// مسارات الأدمن المحمية (تتطلب تسجيل دخول + دور admin)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', function () {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $pendingEntitiesCount = User::where('role', 'entity')
            ->where('is_approved', false)
            ->count();

        $openOpportunitiesCount = Opportunity::where('status', 'مفتوحة')->count();
        $studentsCount = User::where('role', 'student')->count();
        $questionsCount = Question::count();

        $entities = User::where('role', 'entity')
            ->latest()
            ->get();

        $opportunities = Opportunity::latest()->get();
        $questions = Question::latest()->get();

        return view('admin.dashboard', compact(
            'pendingEntitiesCount',
            'openOpportunitiesCount',
            'studentsCount',
            'questionsCount',
            'entities',
            'opportunities',
            'questions'
        ));
    })->name('admin.dashboard');

    Route::post('/admin/entities/{user}/approve', function (User $user) {
        abort_unless(Auth::user()?->role === 'admin', 403);

        if ($user->role === 'entity') {
            $user->update(['is_approved' => true]);
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'تمت الموافقة على الجهة وتفعيل حسابها بنجاح.');
    })->name('admin.entities.approve');

    Route::delete('/admin/entities/{user}/reject', function (User $user) {
        abort_unless(Auth::user()?->role === 'admin', 403);

        if ($user->role === 'entity' && !$user->is_approved) {
            $user->delete();
        }

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'تم رفض طلب الجهة وحذفه بنجاح.');
    })->name('admin.entities.reject');

    Route::post('/admin/opportunities', function (Request $request) {
        abort_unless(Auth::user()?->role === 'admin', 403);

        if ($request->filled('apply_url')) {
            $request->merge([
                'apply_url' => mada_normalize_external_url($request->input('apply_url')),
            ]);
        }

        $validated = $request->validate([
            'type' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'organization_name' => ['required', 'string', 'max:255'],
            'field' => ['nullable', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'apply_url' => ['nullable', 'url', 'max:500'],
        ]);

        Opportunity::create([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'organization_name' => $validated['organization_name'],
            'field' => $validated['field'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'last_verified_at' => now(),
            'status' => $validated['status'] ?? 'مفتوحة',
            'description' => $validated['description'] ?? null,
            'requirements' => $validated['requirements'] ?? null,
            'apply_url' => $validated['apply_url'] ?? null,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'تمت إضافة الفرصة بنجاح.');
    })->name('admin.opportunities.store');

    Route::patch('/admin/opportunities/{opportunity}', function (Request $request, Opportunity $opportunity) {
        abort_unless(Auth::user()?->role === 'admin', 403);

        if ($request->has('apply_url')) {
            $request->merge([
                'apply_url' => mada_normalize_external_url($request->input('apply_url')),
            ]);
        }

        $validated = $request->validate([
            'type' => ['required', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'organization_name' => ['required', 'string', 'max:255'],
            'field' => ['nullable', 'string', 'max:255'],
            'deadline' => ['nullable', 'date'],
            'status' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'apply_url' => ['nullable', 'url', 'max:500'],
        ]);

        $opportunity->update([
            'type' => $validated['type'],
            'title' => $validated['title'],
            'organization_name' => $validated['organization_name'],
            'field' => $validated['field'] ?? null,
            'deadline' => $validated['deadline'] ?? null,
            'last_verified_at' => now(),
            'status' => $validated['status'] ?? $opportunity->status,
            'description' => $validated['description'] ?? null,
            'requirements' => $validated['requirements'] ?? null,
            'apply_url' => $validated['apply_url'] ?? null,
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'تم تحديث الفرصة بنجاح.');
    })->name('admin.opportunities.update');

    Route::delete('/admin/opportunities/{opportunity}', function (Opportunity $opportunity) {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $opportunity->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'تم حذف الفرصة بنجاح.');
    })->name('admin.opportunities.destroy');

    Route::post('/admin/questions', function (Request $request) {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $validated = $request->validate([
            'field' => ['required', 'string', 'max:255'],
            'skill' => ['required', 'string', 'max:255'],
            'question_text' => ['required', 'string'],
            'difficulty' => ['nullable', 'string', 'max:100'],
            'option_a' => ['required', 'string', 'max:255'],
            'option_b' => ['required', 'string', 'max:255'],
            'option_c' => ['required', 'string', 'max:255'],
            'option_d' => ['required', 'string', 'max:255'],
            'correct_answer' => ['required', 'in:a,b,c,d'],
        ]);

        Question::create([
            'field' => $validated['field'],
            'skill' => $validated['skill'],
            'question_text' => $validated['question_text'],
            'difficulty' => $validated['difficulty'] ?? 'متوسط',
            'option_a' => $validated['option_a'],
            'option_b' => $validated['option_b'],
            'option_c' => $validated['option_c'],
            'option_d' => $validated['option_d'],
            'correct_answer' => $validated['correct_answer'],
        ]);

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'تمت إضافة السؤال بنجاح.');
    })->name('admin.questions.store');

    Route::delete('/admin/questions/{question}', function (Question $question) {
        abort_unless(Auth::user()?->role === 'admin', 403);

        $question->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('status', 'تم حذف السؤال بنجاح.');
    })->name('admin.questions.destroy');
});

// رسائل النظام
Route::get('/system-messages', function () {
    return view('system-messages');
})->name('system.messages');

// مسارات الجهة المحمية (تتطلب تسجيل دخول + دور entity + اعتماد الإدارة)
Route::middleware('auth')->group(function () {
    Route::get('/entity/dashboard', function () {
        mada_ensure_approved_entity();
        return app(EntityController::class)->dashboard();
    })->name('entity.dashboard');

    Route::get('/entity/students', function () {
        mada_ensure_approved_entity();
        return app(EntityController::class)->students();
    })->name('entity.students');

    Route::get('/entity/requests', function (Request $request) {
        mada_ensure_approved_entity();
        return app(EntityController::class)->requests($request);
    })->name('entity.requests');

    Route::post('/entity/requests', function (Request $request) {
        mada_ensure_approved_entity();
        return app(EntityController::class)->storeRequest($request);
    })->name('entity.requests.store');

    Route::get('/entity/profile', function () {
        mada_ensure_approved_entity();
        return app(EntityController::class)->profile();
    })->name('entity.profile');

    Route::post('/entity/profile', function (Request $request) {
        mada_ensure_approved_entity();
        return app(EntityController::class)->updateProfile($request);
    })->name('entity.profile.update');
});
