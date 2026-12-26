<div class="page-header-between">
    <h2 class="page-title">الفرص</h2>
    <button type="button" class="btn-add-opportunity" onclick="resetOpportunityForm(); document.getElementById('oppForm').scrollIntoView({behavior: 'smooth'})">إضافة فرصة</button>
</div>
<div class="table-container mb-section">
    <table class="data-table">
        <thead>
            <tr>
                <th>العنوان</th>
                <th>النوع</th>
                <th>الجهة</th>
                <th>آخر موعد</th>
                <th>آخر تحقق</th>
                <th>الحالة</th>
                <th>الإجراءات</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($opportunities ?? [] as $opportunity)
                @php
                    $isOpen = ($opportunity->status ?? 'مفتوحة') === 'مفتوحة';
                @endphp
                <tr>
                    <td>{{ $opportunity->title }}</td>
                    <td>{{ $opportunity->type }}</td>
                    <td>{{ $opportunity->organization_name }}</td>
                    <td>{{ optional($opportunity->deadline)->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ optional($opportunity->last_verified_at)->format('d/m/Y') ?? '-' }}</td>
                    <td>
                        <span class="{{ $isOpen ? 'status-pill-open' : 'status-pill-closed' }}">
                            {{ $opportunity->status ?? 'مفتوحة' }}
                        </span>
                    </td>
                    <td>
                        <div class="text-actions">
                            <a href="javascript:void(0);"
                               class="action-link edit"
                               data-update-url="{{ route('admin.opportunities.update', $opportunity->id) }}"
                               data-type="{{ $opportunity->type }}"
                               data-title="{{ $opportunity->title }}"
                               data-org="{{ $opportunity->organization_name }}"
                               data-field="{{ $opportunity->field ?? '' }}"
                               data-deadline="{{ optional($opportunity->deadline)->format('Y-m-d') ?? '' }}"
                               data-status="{{ $opportunity->status ?? 'مفتوحة' }}"
                               data-description="{{ $opportunity->description ?? '' }}"
                               data-requirements="{{ $opportunity->requirements ?? '' }}"
                               data-apply-url="{{ $opportunity->apply_url ?? '' }}"
                               onclick="editOpportunity(this)">تعديل</a>
                            <a href="javascript:void(0);" class="action-link delete" onclick="openDeleteModal('{{ route('admin.opportunities.destroy', $opportunity->id) }}')">حذف</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">لا توجد فرص مضافة حالياً.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="oppForm" class="form-card-wrapper">
    <div class="opportunity-form-card">
        <h3 id="oppFormTitle" class="form-card-title">نموذج الفرصة</h3>
        <form id="opportunityForm" action="{{ route('admin.opportunities.store') }}" method="POST">
            @csrf
            <input type="hidden" name="_method" id="oppFormMethod" value="POST" disabled>

            <div class="admin-form-group">
                <label class="admin-label">نوع الفرصة</label>
                <input type="text" name="type" id="oppType" class="admin-input" placeholder="مثال: تدريب ميداني أو منح" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">العنوان</label>
                <input type="text" name="title" id="oppTitle" class="admin-input" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الجهة</label>
                <input type="text" name="organization_name" id="oppOrg" class="admin-input" required>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">المجال</label>
                <input type="text" name="field" id="oppField" class="admin-input">
            </div>
            <div class="admin-form-group">
                <label class="admin-label">آخر موعد</label>
                <input type="date" name="deadline" id="oppDeadline" class="admin-input">
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الحالة</label>
                <select name="status" id="oppStatus" class="admin-input">
                    <option value="مفتوحة">مفتوحة</option>
                    <option value="مغلقة">مغلقة</option>
                </select>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">رابط التقديم الرسمي</label>
                <input type="text" name="apply_url" id="oppApplyUrl" class="admin-input" placeholder="https://example.com/apply">
            </div>
            <div class="admin-form-group">
                <label class="admin-label">وصف الفرصة</label>
                <textarea name="description" id="oppDescription" class="admin-input" rows="3"></textarea>
            </div>
            <div class="admin-form-group">
                <label class="admin-label">الشروط والمتطلبات</label>
                <textarea name="requirements" id="oppRequirements" class="admin-input" rows="3"></textarea>
            </div>

            <div class="form-card-actions">
                <button type="submit" id="oppSubmitBtn" class="btn-modal-confirm">حفظ الفرصة</button>
                <button type="button" class="btn-modal-cancel" onclick="resetOpportunityForm()">إلغاء</button>
            </div>
        </form>
    </div>
</div>

<script>
    const oppStoreAction = "{{ route('admin.opportunities.store') }}";

    function editOpportunity(el) {
        const form = document.getElementById('opportunityForm');
        const methodInput = document.getElementById('oppFormMethod');

        form.action = el.dataset.updateUrl;
        methodInput.disabled = false;
        methodInput.value = 'PATCH';

        document.getElementById('oppFormTitle').textContent = 'تعديل الفرصة';
        document.getElementById('oppSubmitBtn').textContent = 'تحديث الفرصة';

        document.getElementById('oppType').value = el.dataset.type || '';
        document.getElementById('oppTitle').value = el.dataset.title || '';
        document.getElementById('oppOrg').value = el.dataset.org || '';
        document.getElementById('oppField').value = el.dataset.field || '';
        document.getElementById('oppDeadline').value = el.dataset.deadline || '';
        document.getElementById('oppStatus').value = el.dataset.status || 'مفتوحة';
        document.getElementById('oppApplyUrl').value = el.dataset.applyUrl || '';
        document.getElementById('oppDescription').value = el.dataset.description || '';
        document.getElementById('oppRequirements').value = el.dataset.requirements || '';

        document.getElementById('oppForm').scrollIntoView({ behavior: 'smooth' });
    }

    function resetOpportunityForm() {
        const form = document.getElementById('opportunityForm');
        const methodInput = document.getElementById('oppFormMethod');

        form.reset();
        form.action = oppStoreAction;
        methodInput.value = 'POST';
        methodInput.disabled = true;

        document.getElementById('oppFormTitle').textContent = 'نموذج الفرصة';
        document.getElementById('oppSubmitBtn').textContent = 'حفظ الفرصة';
        document.getElementById('oppStatus').value = 'مفتوحة';
    }
</script>