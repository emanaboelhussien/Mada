<?php

namespace Database\Seeders;

use App\Models\Opportunity;
use Illuminate\Database\Seeder;

class OpportunitySeeder extends Seeder
{
    public function run(): void
    {
        $opportunities = [
            [
                'type' => 'منحة دراسية',
                'title' => 'منحة سعيد للتنمية للدراسات العليا (الماجستير)',
                'organization_name' => 'مؤسسة سعيد للتنمية',
                'field' => 'الذكاء الاصطناعي',
                'deadline' => now()->addDays(25)->toDateString(),
                'last_verified_at' => now(),
                'status' => 'مفتوحة',
                'description' => 'منحة دراسية ممولة بالكامل لدراسة الماجستير في الجامعات البريطانية لطلبة وخريجي قطاع غزة المتفوقين في التخصصات التقنية.',
                'requirements' => 'شهادة بكالوريوس بتقدير جيد جداً على الأقل، وإثبات إجادة اللغة الإنجليزية.',
                'apply_url' => 'https://saidfoundation.org',
            ],
            [
                'type' => 'تدريب عملي',
                'title' => 'معسكر تطوير تطبيقات الويب المتكاملة (Laravel & Vue)',
                'organization_name' => 'Gaza Sky Geeks',
                'field' => 'تطوير الويب',
                'deadline' => now()->addDays(14)->toDateString(),
                'last_verified_at' => now(),
                'status' => 'مفتوحة',
                'description' => 'برنامج تدريبي عملي مكثف لمدة 3 أشهر لبناء مشاريع ويب حقيقية بإشراف مهندسين محترفين وتأهيل للعمل الحر.',
                'requirements' => 'معرفة أساسية بـ HTML و CSS و PHP، واجتياز اختبار تحديد المستوى في منصة مدى.',
                'apply_url' => 'https://gazaskygeeks.com',
            ],
            [
                'type' => 'دورة تدريبية',
                'title' => 'دورة أساسيات تعلم الآلة وتحليل البيانات باستخدام Python',
                'organization_name' => 'حاضنة يوكاس التكنولوجية',
                'field' => 'الذكاء الاصطناعي',
                'deadline' => now()->addDays(18)->toDateString(),
                'last_verified_at' => now(),
                'status' => 'مفتوحة',
                'description' => 'دورة تطبيقية تغطي تنظيف البيانات وبناء نماذج التصنيف والتنبؤ باستخدام مكتبات Pandas و Scikit-Learn.',
                'requirements' => 'إلمام بأساسيات البرمجة بلغة بايثون وامتلاك جهاز حاسوب واتصال إنترنت.',
                'apply_url' => 'https://ucas.edu.ps',
            ],
            [
                'type' => 'عمل عن بُعد',
                'title' => 'مطور واجهات أمامية (Frontend Developer - Remote)',
                'organization_name' => 'شركة مسار للحلول الرقمية',
                'field' => 'تطوير الويب',
                'deadline' => now()->addDays(10)->toDateString(),
                'last_verified_at' => now(),
                'status' => 'مفتوحة',
                'description' => 'فرصة عمل عن بُعد بدوام جزئي لتطوير واجهات مستخدم متجاوبة وسريعة لمواقع وتطبيقات تجارية.',
                'requirements' => 'إتقان HTML5, CSS3, JavaScript ووجود معرض أعمال (Portfolio) أو حساب GitHub نشط.',
                'apply_url' => 'https://github.com',
            ],
            [
                'type' => 'منحة دراسية',
                'title' => 'منحة التبادل الأكاديمي والتدريب البحثي الأوروبي (Erasmus+)',
                'organization_name' => 'برنامج إيراسموس بلس',
                'field' => 'تكنولوجيا المعلومات',
                'deadline' => now()->addDays(30)->toDateString(),
                'last_verified_at' => now(),
                'status' => 'مفتوحة',
                'description' => 'منحة فصل دراسي ممول بالكامل في الجامعات الأوروبية تشمل السفر والإقامة ومخصصات شهرية لطلبة البكالوريوس.',
                'requirements' => 'أن يكون الطالب منتظماً في السنة الثانية أو الثالثة بمعدل تراكمي لا يقل عن 80%.',
                'apply_url' => 'https://erasmus-plus.ec.europa.eu',
            ],
            [
                'type' => 'دورة تدريبية',
                'title' => 'ورشة تصميم تجربة وواجهة المستخدم (UI/UX Design) عبر Figma',
                'organization_name' => 'مؤسسة التعاون',
                'field' => 'تصميم الواجهات',
                'deadline' => now()->addDays(12)->toDateString(),
                'last_verified_at' => now(),
                'status' => 'مفتوحة',
                'description' => 'تدريب عملي من الصفر حتى بناء نموذج تفاعلي كامل (Prototype) لتطبيقات الهواتف الذكية والويب.',
                'requirements' => 'الشغف بالتصميم الرقمي والالتزام بحضور اللقاءات التدريبية الأسبوعية.',
                'apply_url' => 'https://taawon.org',
            ],
            [
                'type' => 'تدريب عملي',
                'title' => 'تدريب هندسة البيانات والذكاء الاصطناعي التوليدي',
                'organization_name' => 'أكاديمية التكنولوجيا الحديثة',
                'field' => 'الذكاء الاصطناعي',
                'deadline' => now()->addDays(20)->toDateString(),
                'last_verified_at' => now(),
                'status' => 'مفتوحة',
                'description' => 'تدريب عملي على بناء تطبيقات تعتمد على نماذج اللغة الكبيرة (LLMs) وربطها بواجهات برمجية.',
                'requirements' => 'مستوى متوسط أو متقدم في اختبار الذكاء الاصطناعي على منصة مدى.',
                'apply_url' => 'https://example.com/ai-internship',
            ],
            [
                'type' => 'منحة دراسية',
                'title' => 'منحة التفوق البرمجي للخريجين (الدفعة السابقة)',
                'organization_name' => 'صندوق دعم الطلبة',
                'field' => 'تطوير الويب',
                'deadline' => now()->subDays(5)->toDateString(),
                'last_verified_at' => now()->subDays(5),
                'status' => 'مغلقة',
                'description' => 'منحة تدريبية سابقة لدعم مشاريع التخرج الريادية في مجال البرمجيات.',
                'requirements' => 'تقديم مقترح مشروع تقني متكامل.',
                'apply_url' => 'https://example.com/closed-grant',
            ],
        ];

        foreach ($opportunities as $item) {
            Opportunity::updateOrCreate(
                [
                    'title' => $item['title'],
                    'organization_name' => $item['organization_name'],
                ],
                $item
            );
        }
    }
}
