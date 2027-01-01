<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [
            // تطوير الويب
            [
                'question_text' => 'ما هو الوسم المسؤول عن إنشاء فقرة نصية في HTML؟',
                'field' => 'تطوير الويب',
                'skill' => 'HTML',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'أي خاصية CSS تُستخدم لتغيير لون النص؟',
                'field' => 'تطوير الويب',
                'skill' => 'CSS',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'أي خاصية في Flexbox تجعل العناصر تتوزع أفقياً؟',
                'field' => 'تطوير الويب',
                'skill' => 'CSS Flexbox',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما هي وحدة القياس النسبية المعتمدة على حجم خط الجذر في CSS؟',
                'field' => 'تطوير الويب',
                'skill' => 'CSS',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'أي سمة في HTML تُستخدم لتحديد اتجاه الصفحة من اليمين لليسار؟',
                'field' => 'تطوير الويب',
                'skill' => 'HTML',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'في JavaScript، أي كلمة مفتاحية تعرّف متغيراً قابلاً لإعادة التعيين؟',
                'field' => 'تطوير الويب',
                'skill' => 'JavaScript',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما وظيفة دالة querySelector في DOM؟',
                'field' => 'تطوير الويب',
                'skill' => 'JavaScript DOM',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'أي نوع طلب HTTP يُستخدم عادةً لإرسال بيانات نموذج جديد؟',
                'field' => 'تطوير الويب',
                'skill' => 'HTTP',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما معنى اختصار REST في واجهات البرمجة؟',
                'field' => 'تطوير الويب',
                'skill' => 'APIs',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'في Laravel، أين تُعرّف مسارات الويب الأساسية؟',
                'field' => 'تطوير الويب',
                'skill' => 'Laravel Routing',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما وظيفة Blade في Laravel؟',
                'field' => 'تطوير الويب',
                'skill' => 'Laravel Blade',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'أي توجيه في Blade يُستخدم لطباعة متغير مع حماية من XSS؟',
                'field' => 'تطوير الويب',
                'skill' => 'Security',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما فائدة الـ Middleware في Laravel؟',
                'field' => 'تطوير الويب',
                'skill' => 'Laravel Middleware',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'في قواعد البيانات العلائقية، ما هو المفتاح الأساسي Primary Key؟',
                'field' => 'تطوير الويب',
                'skill' => 'Databases',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما أمر SQL المستخدم لاسترجاع البيانات من جدول؟',
                'field' => 'تطوير الويب',
                'skill' => 'SQL',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'في Git، ما الأمر الذي ينشئ فرعاً جديداً أو ينتقل إليه؟',
                'field' => 'تطوير الويب',
                'skill' => 'Git',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما فائدة CSRF Token في نماذج الويب؟',
                'field' => 'تطوير الويب',
                'skill' => 'Web Security',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما هي خاصية CSS Grid التي تحدد الأعمدة؟',
                'field' => 'تطوير الويب',
                'skill' => 'CSS Grid',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'في JavaScript، ماذا يُستخدم للتعامل مع العمليات غير المتزامنة مثل Fetch؟',
                'field' => 'تطوير الويب',
                'skill' => 'Async JS',
                'difficulty' => 'متقدم',
            ],
            [
                'question_text' => 'ما الهدف الرئيسي من Responsive Design؟',
                'field' => 'تطوير الويب',
                'skill' => 'UI/UX',
                'difficulty' => 'مبتدئ',
            ],

            // الذكاء الاصطناعي
            [
                'question_text' => 'ما هو الذكاء الاصطناعي (Artificial Intelligence) بشكل عام؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'AI Fundamentals',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما الفرق الأساسي بين التعلم الآلي (ML) والبرمجة التقليدية؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Machine Learning',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'أي مما يلي يُعد مثالاً على التعلم الموجّه (Supervised Learning)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Supervised Learning',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما معنى التجميع (Clustering) في التعلم غير الموجّه؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Unsupervised Learning',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما هو الانحدار (Regression)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Regression',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما هي مشكلة فرط التكيّف (Overfitting)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Model Evaluation',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'لماذا نقسّم البيانات عادةً إلى مجموعة تدريب (Train) واختبار (Test)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Data Splitting',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'أي مكتبة في Python تُستخدم بكثرة للتعامل مع المصفوفات والعمليات العددية؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'NumPy',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'أي مكتبة في Python تُستخدم لتحليل البيانات والجداول (DataFrames)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Pandas',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما وظيفة دالة التفعيل (Activation Function) في الشبكات العصبية؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Neural Networks',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'أي نوع من الشبكات العصبية يُستخدم غالباً في معالجة الصور؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'CNN',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما هو مقياس الدقة (Accuracy)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Metrics',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'متى يكون مقياس F1-Score أو Precision/Recall أهم من Accuracy؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Imbalanced Data',
                'difficulty' => 'متقدم',
            ],
            [
                'question_text' => 'ما هو التطبيع (Normalization / Scaling) للبيانات؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Preprocessing',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما المقصود بـ NLP (Natural Language Processing)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'NLP',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما هي معمارية Transformer؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Transformers',
                'difficulty' => 'متقدم',
            ],
            [
                'question_text' => 'ما هو التعلم بالتعزيز (Reinforcement Learning)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'RL',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما فائدة نقل التعلّم (Transfer Learning)؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Transfer Learning',
                'difficulty' => 'متوسط',
            ],
            [
                'question_text' => 'ما هو الـ Prompt في النماذج التوليدية؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'Prompt Engineering',
                'difficulty' => 'مبتدئ',
            ],
            [
                'question_text' => 'ما أهمية أخلاقيات الذكاء الاصطناعي والتحيّز (Bias) في البيانات؟',
                'field' => 'الذكاء الاصطناعي',
                'skill' => 'AI Ethics',
                'difficulty' => 'متوسط',
            ],
        ];

        foreach ($questions as $item) {
            Question::firstOrCreate(
                ['question_text' => $item['question_text']],
                [
                    'field' => $item['field'],
                    'skill' => $item['skill'],
                    'difficulty' => $item['difficulty'],
                ]
            );
        }
    }
}
