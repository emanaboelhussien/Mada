<?php

namespace App\Http\Controllers;

use App\Models\ContactRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        return view('entity-students', compact('students'));
    }

    public function storeRequest(Request $request)
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'opportunity_title' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        ContactRequest::create([
            'entity_id' => Auth::id(),
            'student_id' => $validated['student_id'],
            'opportunity_title' => $validated['opportunity_title'] ?? 'فرصة تدريبية / تواصل',
            'message' => $validated['message'] ?? 'دعوة للتواصل بخصوص فرصة متاحة لدى الجهة.',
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
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'entity_type' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'website' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string'],
        ]);

        /** @var \App\Models\User $entity */
        $entity = Auth::user();
        $entity->update($validated);

        return redirect()->route('entity.profile')
            ->with('success', 'تم حفظ بيانات الجهة بنجاح.');
    }
}