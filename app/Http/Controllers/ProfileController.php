<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        abort_unless($user && $user->role === 'student', 403);

        return view('student-profile', [
            'user' => $user,
        ]);
    }

    public function update(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        abort_unless($user && $user->role === 'student', 403);

        // تطبيع رابط معرض الأعمال إذا أُدخل بدون https://
        if ($request->filled('portfolio')) {
            $portfolio = trim((string) $request->input('portfolio'));
            if (!preg_match('#^https?://#i', $portfolio)) {
                $portfolio = 'https://' . $portfolio;
            }
            $request->merge(['portfolio' => $portfolio]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'university' => ['nullable', 'string', 'max:255'],
            'major' => ['nullable', 'string', 'max:255'],
            'level' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'portfolio' => ['nullable', 'url', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
        ]);

        // الـ checkbox يُرسل فقط عند التفعيل، لذلك نحدّده صراحةً كقيمة منطقية
        $validated['is_visible'] = $request->boolean('is_visible');

        $user->update($validated);

        return redirect()
            ->route('student.profile')
            ->with('status', 'تم حفظ التغييرات وتحديث حالة ظهور ملفك للجهات.');
    }
}
