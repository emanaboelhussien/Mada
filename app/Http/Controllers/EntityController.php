<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class EntityController extends Controller
{
    public function dashboard()
    {
        $entityId = Auth::id();

        $studentsCount = User::where('role', 'student')
            ->where('is_visible', true)
            ->count();

        $latestStudents = User::where('role', 'student')
            ->where('is_visible', true)
            ->latest()
            ->take(3)
            ->get();

        $requestsCount = ContactRequest::where('entity_id', $entityId)->count();
        $approvedRequestsCount = ContactRequest::where('entity_id', $entityId)
            ->where('status', 'approved')
            ->count();

        return view('entity-dashboard', compact(
            'studentsCount',
            'latestStudents',
            'requestsCount',
            'approvedRequestsCount'
        ));
    }

    public function students()
    {
        $students = User::where('role', 'student')
            ->where('is_visible', true)
            ->latest()
            ->get();

        $majors = User::where('role', 'student')
            ->where('is_visible', true)
            ->whereNotNull('major')
            ->where('major', '!=', '')
            ->distinct()
            ->pluck('major');

        // جلب حالة آخر طلب لكل طالب (student_id => status) لتحديث الأزرار ومنع التكرار
        $sentRequests = ContactRequest::where('entity_id', Auth::id())
            ->latest()
            ->get()
            ->unique('student_id')
            ->pluck('status', 'student_id');

        return view('entity-students', compact('students', 'majors', 'sentRequests'));
    }

    public function storeRequest(Request $request)
    {
        $validated = $request->validate([
            'student_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->where('role', 'student')->where('is_visible', true);
                }),
            ],
            'opportunity_type' => ['nullable', 'string', 'max:100'],
            'opportunity_title' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $entityId = Auth::id();
        $studentId = (int) $validated['student_id'];

        // منع إرسال طلب مكرر إذا كان هناك طلب معلق أو مقبول مسبقاً
        $hasActiveRequest = ContactRequest::where('entity_id', $entityId)
            ->where('student_id', $studentId)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($hasActiveRequest) {
            return redirect()->route('entity.students')
                ->with('error', 'يوجد طلب تواصل قائم أو مقبول مسبقاً لهذا الطالب.');
        }

        $title = trim((string) ($validated['opportunity_title'] ?? 'فرصة تدريبية / تواصل'));
        $type = trim((string) ($validated['opportunity_type'] ?? ''));
        $opportunityTitle = $type !== '' ? "{$type} - {$title}" : $title;

        ContactRequest::create([
            'entity_id' => $entityId,
            'student_id' => $studentId,
            'opportunity_title' => $opportunityTitle,
            'message' => trim((string) ($validated['message'] ?? 'دعوة للتواصل بخصوص فرصة متاحة لدى الجهة.')),
            'status' => 'pending',
        ]);

        return redirect()->route('entity.students')
            ->with('success', 'تم إرسال طلب التواصل بنجاح.');
    }

    public function requests(Request $request)
    {
        $query = ContactRequest::with('student')
            ->where('entity_id', Auth::id())
            ->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $requests = $query->get();

        return view('entity-requests', compact('requests'));
    }

    public function profile()
    {
        $entity = Auth::user();

        return view('entity-profile', compact('entity'));
    }

    public function updateProfile(Request $request)
    {
        if ($request->filled('website')) {
            $website = trim((string) $request->input('website'));
            if (!preg_match('#^https?://#i', $website)) {
                $website = 'https://' . $website;
            }
            $request->merge(['website' => $website]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'entity_type' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
            'bio' => ['nullable', 'string'],
        ]);

        /** @var \App\Models\User $entity */
        $entity = Auth::user();
        $entity->update([
            'name' => $validated['name'],
            'entity_name' => $validated['name'],
            'entity_type' => $validated['entity_type'] ?? null,
            'location' => $validated['location'] ?? null,
            'email' => $validated['email'],
            'website' => $validated['website'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ]);

        return redirect()->route('entity.profile')
            ->with('success', 'تم حفظ بيانات الجهة بنجاح.');
    }
}
