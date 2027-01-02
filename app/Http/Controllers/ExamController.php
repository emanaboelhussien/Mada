<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamController extends Controller
{
    private const TRACKS = ['web' => 'تطوير الويب', 'ai' => 'الذكاء الاصطناعي'];

    private const COUNT = 20;

    public function show(Request $request)
    {
        abort_unless(Auth::user()?->role === 'student', 403);

        $bank = [];
        foreach (self::TRACKS as $key => $title) {
            $bank[$key] = ['title' => $title, 'questions' => []];
        }

        $selectedTrack = $request->query('track');
        if ($selectedTrack && !array_key_exists($selectedTrack, $bank)) {
            $selectedTrack = null;
        }

        if ($selectedTrack) {
            $questions = Question::where('field', self::TRACKS[$selectedTrack])
                ->whereNotNull('correct_answer')
                ->inRandomOrder()
                ->limit(self::COUNT)
                ->get();

            abort_if($questions->count() < self::COUNT, 422, 'عدد أسئلة هذا المجال أقل من 20، يرجى مراجعة مشرف المنصة.');

            $request->session()->put("exam_ids.$selectedTrack", $questions->pluck('id')->all());

            $bank[$selectedTrack]['questions'] = $questions->map(fn (Question $q) => [
                'id' => $q->id,
                'q' => $q->question_text,
                'options' => ['a' => $q->option_a, 'b' => $q->option_b, 'c' => $q->option_c, 'd' => $q->option_d],
            ])->all();
        }

        return view('student-exam', [
            'bank' => $bank,
            'selectedTrack' => $selectedTrack,
            'user' => Auth::user(),
        ]);
    }

    public function submit(Request $request)
    {
        abort_unless(Auth::user()?->role === 'student', 403);

        // answers اختيارية: قد ينتهي الوقت قبل الإجابة على أي سؤال
        $request->validate([
            'track' => 'required|in:web,ai',
            'answers' => 'nullable|array',
        ]);

        $track = $request->input('track');
        $ids = $request->session()->pull("exam_ids.$track");
        if (!$ids) {
            return redirect()->route('student.exam');
        }

        $submittedAnswers = $request->input('answers', []);
        $score = 0;

        foreach (Question::whereIn('id', $ids)->get() as $question) {
            if (($submittedAnswers[$question->id] ?? null) === $question->correct_answer) {
                $score++;
            }
        }

        if ($score >= 15) {
            $level = 'متقدم';
        } elseif ($score >= 9) {
            $level = 'متوسط';
        } else {
            $level = 'مبتدئ';
        }

        $title = self::TRACKS[$track];
        $user = Auth::user();
        $user->update([
            'exam_completed' => true,
            'exam_track' => $track,
            'exam_score' => $score,
            'exam_level' => $level,
            'exam_completed_at' => now(),
        ]);

        return redirect()->route('student.dashboard')
            ->with('success', "تم إنهاء اختبار تحديد المستوى في {$title}! درجتك: {$score} من 20 — المستوى: {$level}.");
    }
}