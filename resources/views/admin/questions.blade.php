<div class="page-header-between">
    <h2 class="page-title">أسئلة الاختبار</h2>
    <button type="button" class="btn-add-opportunity" onclick="document.getElementById('qForm').scrollIntoView({behavior: 'smooth'})">إضافة سؤال</button>
</div>
<div class="filter-tabs" id="questionFilterTabs">
    <button type="button" class="filter-tab active" data-filter="all" onclick="setQuestionFilter('all', this)">الكل</button>
    <button type="button" class="filter-tab" data-filter="field" onclick="setQuestionFilter('field', this)">المجال</button>
    <button type="button" class="filter-tab" data-filter="skill" onclick="setQuestionFilter('skill', this)">المهارة</button>
    <button type="button" class="filter-tab" data-filter="difficulty" onclick="setQuestionFilter('difficulty', this)">مستوى الصعوبة</button>
</div>
<div class="table-container mb-section">
    <table class="data-table" id="questionsTable">
        <thead>
            <tr>
                <th>نص السؤال</th>
                <th>المجال</th>
                <th>المهارة</th>
                <th>الصعوبة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($questions ?? [] as $question)
                <tr data-field="{{ $question->field }}" data-skill="{{ $question->skill }}" data-difficulty="{{ $question->difficulty }}">
                    <td>{{ $question->question_text }}</td>
                    <td>{{ $question->field }}</td>
                    <td>{{ $question->skill }}</td>
                    <td>{{ $question->difficulty }}</td>
                    <td>
                        <div class="text-actions">
                            <form method="POST" action="{{ route('admin.questions.destroy', $question->id) }}" style="display:inline;" onsubmit="return confirm('هل أنت متأكد من حذف هذا السؤال؟');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-link delete" style="background:none;border:none;cursor:pointer;padding:0;">حذف</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center;">لا توجد أسئلة مضافة حالياً.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="qForm" class="form-card-wrapper">
    <div class="opportunity-form-card">
        <form action="{{ route('admin.questions.store') }}" method="POST" onreset="setTimeout(updateQuestionSkills, 0)">
            @csrf
            <div class="admin-form-group">
                <label class="admin-label">المجال</label>
                <select name="field" id="questionField" class="admin-input" onchange="updateQuestionSkills()" required>
                    <option value="">-- اختاري المجال --</option>
                    <option value="تطوير الويب">تطوير الويب</option>
                    <option value="الذكاء الاصطناعي">الذكاء الاصطناعي</option>
                </select>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">المهارة</label>
                <select name="skill" id="questionSkill" class="admin-input" required>
                    <option value="">-- اختاري المجال أولاً --</option>
                </select>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">مستوى الصعوبة</label>
                <select name="difficulty" id="questionDifficulty" class="admin-input">
                    <option value="سهل">سهل</option>
                    <option value="متوسط" selected>متوسط</option>
                    <option value="صعب">صعب</option>
                </select>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">نص السؤال</label>
                <input type="text" name="question_text" class="admin-input" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الخيار الأول</label>
                <input type="text" name="option_a" class="admin-input" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الخيار الثاني</label>
                <input type="text" name="option_b" class="admin-input" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الخيار الثالث</label>
                <input type="text" name="option_c" class="admin-input" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الخيار الرابع</label>
                <input type="text" name="option_d" class="admin-input" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الإجابة الصحيحة</label>
                <select name="correct_answer" class="admin-input" required>
                    <option value="">-- اختاري --</option>
                    <option value="a">الخيار الأول</option>
                    <option value="b">الخيار الثاني</option>
                    <option value="c">الخيار الثالث</option>
                    <option value="d">الخيار الرابع</option>
                </select>
            </div>
            <div class="form-card-actions">
                <button type="submit" class="btn-modal-confirm">حفظ السؤال</button>
                <button type="reset" class="btn-modal-cancel">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
    const skillsByField = {
        'تطوير الويب': [
            'HTML, CSS',
            'JavaScript',
            'PHP / Laravel',
            'SQL وقواعد البيانات',
            'Responsive Design',
            'Git & GitHub'
        ],
        'الذكاء الاصطناعي': [
            'Python',
            'تحليل البيانات (Data Analysis)',
            'تعلم الآلة (Machine Learning)',
            'الشبكات العصبية (Deep Learning)',
            'معالجة اللغة الطبيعية (NLP)',
            'تقييم النماذج'
        ]
    };

    function updateQuestionSkills() {
        const fieldSelect = document.getElementById('questionField');
        const skillSelect = document.getElementById('questionSkill');
        const selectedField = fieldSelect.value;

        skillSelect.innerHTML = '';

        if (!selectedField || !skillsByField[selectedField]) {
            skillSelect.innerHTML = '<option value="">-- اختاري المجال أولاً --</option>';
            return;
        }

        const defaultOpt = document.createElement('option');
        defaultOpt.value = '';
        defaultOpt.textContent = '-- اختاري المهارة --';
        skillSelect.appendChild(defaultOpt);

        skillsByField[selectedField].forEach(skill => {
            const opt = document.createElement('option');
            opt.value = skill;
            opt.textContent = skill;
            skillSelect.appendChild(opt);
        });
    }

    function setQuestionFilter(mode, btn) {
        document.querySelectorAll('#questionFilterTabs .filter-tab').forEach(tab => {
            tab.classList.remove('active');
        });
        if (btn) btn.classList.add('active');

        const rows = Array.from(document.querySelectorAll('#questionsTable tbody tr[data-field]'));
        const tbody = document.querySelector('#questionsTable tbody');
        if (!tbody || rows.length === 0) return;

        const keyMap = {
            field: 'field',
            skill: 'skill',
            difficulty: 'difficulty'
        };

        if (mode === 'all' || !keyMap[mode]) {
            rows.forEach(r => tbody.appendChild(r));
            return;
        }

        const key = keyMap[mode];
        rows.sort((a, b) => (a.dataset[key] || '').localeCompare(b.dataset[key] || '', 'ar'));
        rows.forEach(r => tbody.appendChild(r));
    }
</script>