<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // دالة تفحص الإيميل وكلمة المرور
    public function login(Request $request)
    {
        // توحيد صيغة البريد الإلكتروني (إزالة المسافات والأحرف الكبيرة)
        if ($request->has('email')) {
            $request->merge([
                'email' => strtolower(trim((string) $request->input('email'))),
            ]);
        }

        // 1. التأكد أن المستخدم كتب إيميل وكلمة مرور
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
        ]);

        // 2. محاولة تسجيل الدخول والتحقق من قاعدة البيانات
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // توجيه المستخدم حسب دوره (طالب، جهة، أو أدمن)
            $user = Auth::user();
            $role = $user->role ?? 'student';

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($role === 'entity') {
                if (!(bool) ($user->is_approved ?? false)) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    return redirect()->route('login')->withErrors([
                        'email' => 'حساب الجهة قيد المراجعة ولم يتم اعتماده بعد من قِبل الإدارة.',
                    ])->onlyInput('email');
                }

                return redirect()->route('entity.dashboard');
            }

            return redirect()->route('student.dashboard');
        }

        // 3. لو البيانات غلط، نرجعه للصفحة مع رسالة خطأ
        return back()->withErrors([
            'email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        if ($request->has('email')) {
            $request->merge([
                'email' => strtolower(trim((string) $request->input('email'))),
            ]);
        }

        $allowedUniversities = [
            'جامعة الأقصى',
            'جامعة الأزهر',
            'الجامعة الإسلامية',
            'الكلية الجامعية للعلوم التطبيقية',
        ];

        $allowedMajors = [
            'تكنولوجيا المعلومات',
            'علوم الحاسوب',
            'هندسة البرمجيات',
            'الذكاء الاصطناعي وعلم البيانات',
            'نظم المعلومات',
        ];

        $allowedLevels = [
            'المستوى الأول',
            'المستوى الثاني',
            'المستوى الثالث',
            'المستوى الرابع',
            'خريج',
        ];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'university' => ['required', 'string', 'max:255'],
            'university_other' => ['nullable', 'string', 'max:255'],
            'major' => ['required', 'string', 'max:255'],
            'major_other' => ['nullable', 'string', 'max:255'],
            'level' => ['required', 'string', 'in:' . implode(',', $allowedLevels)],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'يرجى إدخال الاسم الكامل.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique' => 'هذا البريد الإلكتروني مسجل مسبقاً.',
            'university.required' => 'يرجى اختيار أو إدخال اسم الجامعة.',
            'major.required' => 'يرجى اختيار أو إدخال التخصص.',
            'level.required' => 'يرجى اختيار المستوى الدراسي.',
            'level.in' => 'يرجى اختيار مستوى دراسي صحيح من القائمة.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
            'password.min' => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        // معالجة خيار "أخرى" للجامعة والتخصص
        $university = trim($validated['university']);
        if ($university === '__other__' || $university === 'أخرى') {
            $university = trim((string) ($validated['university_other'] ?? ''));
            if ($university === '') {
                return back()->withErrors([
                    'university' => 'يرجى كتابة اسم الجامعة أو الكلية.',
                ])->withInput();
            }
        }

        $major = trim($validated['major']);
        if ($major === '__other__' || $major === 'أخرى') {
            $major = trim((string) ($validated['major_other'] ?? ''));
            if ($major === '') {
                return back()->withErrors([
                    'major' => 'يرجى كتابة التخصص.',
                ])->withInput();
            }
        }

        // تنبيه لطيف في حال أُرسلت قيمة غير معتادة من خارج القوائم (دون كسر الحفظ)
        if (!in_array($university, $allowedUniversities, true) && mb_strlen($university) < 2) {
            return back()->withErrors([
                'university' => 'يرجى اختيار جامعة صحيحة من القائمة.',
            ])->withInput();
        }

        if (!in_array($major, $allowedMajors, true) && mb_strlen($major) < 2) {
            return back()->withErrors([
                'major' => 'يرجى اختيار تخصص صحيح من القائمة.',
            ])->withInput();
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'university' => $university,
            'major' => $major,
            'level' => $validated['level'],
            'password' => Hash::make($validated['password']),
            'role' => 'student',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard');
    }
}