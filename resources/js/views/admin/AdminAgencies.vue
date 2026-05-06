<template>
    <div>
        <div class="ph"><h1>Агентства</h1><p>Управление рейтингом, карточками и данными</p></div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Список агентств</span>
                <div class="card-actions">
                    <div class="search-wrap"><span class="search-icon">🔍</span><input v-model="search" class="search-input" placeholder="Поиск..."></div>
                    <select v-model="statusFilter" class="filter-select">
                        <option value="all">Все статусы</option>
                        <option value="gold-pick">★ Рекомендуем</option>
                        <option value="good">Надёжный</option>
                        <option value="note">На заметку</option>
                    </select>
                    <button class="btn-teal-sm" @click="openCreateModal">+ Добавить</button>
                </div>
            </div>

            <div v-if="loading" class="loading">Загрузка...</div>
            <div v-else class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr><th>№</th><th>Агентство</th><th>Тэглайн</th><th>Статус</th><th>Google</th><th>Оценка</th><th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="agency in filteredAgencies" :key="agency.id">
                        <td class="td-sm">{{ agency.sort_order }}</td>
                        <td class="td-name">{{ agency.name }}</td>
                        <td class="td-sm">{{ agency.tagline }}</td>
                        <td><span :class="['badge', getBadgeClass(agency.badge_type)]">{{ getBadgeLabel(agency.badge_type) }}</span></td>
                        <td class="td-sm">{{ agency.google_rating || '—' }}</td>
                        <td class="star">{{ getStars(agency.google_rating) }}</td>
                        <td><div class="action-btns"><button class="btn-icon-sm" @click="openEditModal(agency)">✏</button><button class="btn-icon-sm red" @click="deleteAgency(agency.id)">✕</button></div></td>
                    </tr>
                    <tr v-if="filteredAgencies.length === 0"><td colspan="7" class="empty">Нет агентств</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal-overlay" :class="{ open: modalOpen }" @click.self="closeModal">
            <div class="modal">
                <div class="modal-head">
                    <h2>{{ isEdit ? 'Редактировать агентство' : 'Добавить агентство' }}</h2>
                    <button class="modal-close" @click="closeModal">✕</button>
                </div>
                <div class="modal-body">
                    <div class="fg-row">
                        <div class="fg"><label>Название *</label><input v-model="form.name" placeholder="Emaar Properties"></div>
                        <div class="fg"><label>Тэглайн</label><input v-model="form.tagline" placeholder="Крупнейший девелопер"></div>
                    </div>
                    <div class="fg"><label>Описание</label><textarea v-model="form.description" rows="3" placeholder="Описание агентства..."></textarea></div>
                    <div class="fg-row">
                        <div class="fg"><label>Год основания</label><input v-model="form.year_founded" type="number" placeholder="1997"></div>
                        <div class="fg"><label>Единиц продано</label><input v-model="form.units_sold" placeholder="200k+"></div>
                    </div>
                    <div class="fg-row">
                        <div class="fg"><label>Google рейтинг</label><input v-model="form.google_rating" type="number" step="0.1" min="0" max="5" placeholder="4.5"></div>
                        <div class="fg"><label>Кол-во отзывов</label><input v-model="form.google_reviews_count" placeholder="1 200+"></div>
                    </div>
                    <div class="fg-row">
                        <div class="fg"><label>Статус</label>
                            <select v-model="form.badge_type">
                                <option value="gold-pick">★ Рекомендуем</option>
                                <option value="good">Надёжный выбор</option>
                                <option value="note">На заметку</option>
                            </select>
                        </div>
                        <div class="fg"><label>Позиция (сортировка)</label><input v-model="form.sort_order" type="number" min="1" placeholder="1"></div>
                    </div>
                    <div v-if="errorMessage" class="error-message">{{ errorMessage }}</div>
                    <div v-if="validationErrors" class="validation-errors">
                        <div v-for="(errors, field) in validationErrors" :key="field" class="error-item">
                            <strong>{{ getFieldName(field) }}:</strong>
                            <ul><li v-for="err in errors" :key="err">{{ err }}</li></ul>
                        </div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button class="btn-outline" @click="closeModal">Отмена</button>
                    <button class="btn-teal" @click="saveAgency" :disabled="saving">{{ saving ? 'Сохранение...' : 'Сохранить' }}</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const getToken = () => localStorage.getItem('admin_token');
const getHeaders = () => ({
    'Authorization': `Bearer ${getToken()}`,
    'Accept': 'application/json',        // 👈 ДОБАВЛЕНО
    'Content-Type': 'application/json'
});

const agencies = ref([]);
const loading = ref(true);
const search = ref('');
const statusFilter = ref('all');
const modalOpen = ref(false);
const isEdit = ref(false);
const editId = ref(null);
const saving = ref(false);
const errorMessage = ref('');
const validationErrors = ref(null);

const form = ref({
    name: '',
    tagline: '',
    description: '',
    year_founded: '',
    units_sold: '',
    google_rating: '',
    google_reviews_count: '',
    badge_type: 'note',
    sort_order: 1
});

const filteredAgencies = computed(() => {
    let list = [...agencies.value];
    if (search.value) {
        const s = search.value.toLowerCase();
        list = list.filter(a => a.name?.toLowerCase().includes(s) || a.tagline?.toLowerCase().includes(s));
    }
    if (statusFilter.value !== 'all') {
        list = list.filter(a => a.badge_type === statusFilter.value);
    }
    return list.sort((a, b) => (a.sort_order || 999) - (b.sort_order || 999));
});

const fetchAgencies = async () => {
    loading.value = true;
    try {
        const res = await fetch('/api/admin/agencies', { headers: getHeaders() });
        const data = await res.json();
        if (data.success) {
            agencies.value = data.data;
        } else {
            console.error('Fetch error:', data.message);
        }
    } catch (error) {
        console.error('Fetch error:', error);
    } finally {
        loading.value = false;
    }
};

const resetForm = () => {
    form.value = {
        name: '',
        tagline: '',
        description: '',
        year_founded: '',
        units_sold: '',
        google_rating: '',
        google_reviews_count: '',
        badge_type: 'note',
        sort_order: agencies.value.length + 1
    };
    errorMessage.value = '';
    validationErrors.value = null;
};

const openCreateModal = () => {
    isEdit.value = false;
    editId.value = null;
    resetForm();
    modalOpen.value = true;
};

const openEditModal = async (agency) => {
    isEdit.value = true;
    editId.value = agency.id;
    saving.value = false;
    errorMessage.value = '';
    validationErrors.value = null;

    try {
        // Запрос на получение полных данных агентства
        const res = await fetch(`/api/admin/agencies/${agency.id}`, {
            headers: getHeaders()
        });
        const data = await res.json();

        if (data.success && data.data) {
            const fullAgency = data.data;
            form.value = {
                name: fullAgency.name || '',
                tagline: fullAgency.tagline || '',
                description: fullAgency.description || '',
                year_founded: fullAgency.year_founded || '',
                units_sold: fullAgency.units_sold || '',
                google_rating: fullAgency.google_rating || '',
                google_reviews_count: fullAgency.google_reviews_count || '',
                badge_type: fullAgency.badge_type || 'note',
                sort_order: fullAgency.sort_order || 1
            };
        } else {
            // fallback на данные из списка, если запрос не удался
            form.value = {
                name: agency.name || '',
                tagline: agency.tagline || '',
                description: agency.description || '',
                year_founded: agency.year_founded || '',
                units_sold: agency.units_sold || '',
                google_rating: agency.google_rating || '',
                google_reviews_count: agency.google_reviews_count || '',
                badge_type: agency.badge_type || 'note',
                sort_order: agency.sort_order || 1
            };
        }
    } catch (error) {
        console.error('Error fetching agency details:', error);
        // fallback на данные из списка
        form.value = {
            name: agency.name || '',
            tagline: agency.tagline || '',
            description: agency.description || '',
            year_founded: agency.year_founded || '',
            units_sold: agency.units_sold || '',
            google_rating: agency.google_rating || '',
            google_reviews_count: agency.google_reviews_count || '',
            badge_type: agency.badge_type || 'note',
            sort_order: agency.sort_order || 1
        };
    }

    modalOpen.value = true;
};

const closeModal = () => {
    modalOpen.value = false;
    resetForm();
};

const getFieldName = (field) => {
    const names = {
        year_founded: 'Год основания',
        google_rating: 'Google рейтинг',
        sort_order: 'Позиция',
        badge_type: 'Статус',
        name: 'Название',
        tagline: 'Тэглайн',
        description: 'Описание',
        units_sold: 'Единиц продано',
        google_reviews_count: 'Количество отзывов'
    };
    return names[field] || field;
};

const saveAgency = async () => {
    saving.value = true;
    errorMessage.value = '';
    validationErrors.value = null;

    const method = isEdit.value ? 'PUT' : 'POST';
    const url = isEdit.value ? `/api/admin/agencies/${editId.value}` : '/api/admin/agencies';

    const sendData = {
        name: form.value.name,
        tagline: form.value.tagline || null,
        description: form.value.description || null,
        year_founded: form.value.year_founded ? parseInt(form.value.year_founded) : null,
        units_sold: form.value.units_sold || null,
        google_rating: form.value.google_rating ? parseFloat(form.value.google_rating) : null,
        google_reviews_count: form.value.google_reviews_count || null,
        badge_type: form.value.badge_type,
        sort_order: parseInt(form.value.sort_order) || 1
    };

    try {
        const res = await fetch(url, {
            method,
            headers: getHeaders(),
            body: JSON.stringify(sendData)
        });
        const data = await res.json();

        if (data.success) {
            closeModal();
            await fetchAgencies();
        } else if (data.errors) {
            // Ошибки валидации
            validationErrors.value = data.errors;
            errorMessage.value = data.message || 'Ошибка валидации';
        } else {
            errorMessage.value = data.message || 'Ошибка при сохранении';
        }
    } catch (error) {
        errorMessage.value = 'Ошибка соединения с сервером';
        console.error('Save error:', error);
    } finally {
        saving.value = false;
    }
};

const deleteAgency = async (id) => {
    if (!confirm('Удалить агентство? Это действие нельзя отменить.')) return;
    try {
        const res = await fetch(`/api/admin/agencies/${id}`, { method: 'DELETE', headers: getHeaders() });
        const data = await res.json();
        if (data.success) {
            await fetchAgencies();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Delete error:', error);
        alert('Ошибка при удалении');
    }
};

const getBadgeClass = (b) => ({ 'gold-pick': 'badge-gold', 'good': 'badge-navy', 'note': 'badge-sand' }[b] || 'badge-sand');
const getBadgeLabel = (b) => ({ 'gold-pick': '★ Рекомендуем', 'good': 'Надёжный', 'note': 'На заметку' }[b] || b);
const getStars = (r) => {
    if (!r) return '☆☆☆☆☆';
    const f = Math.floor(r);
    const hasHalf = (r - f) >= 0.5;
    const empty = 5 - f - (hasHalf ? 1 : 0);
    return '★'.repeat(f) + (hasHalf ? '½' : '') + '☆'.repeat(empty);
};

onMounted(fetchAgencies);
</script>

<style scoped>
.ph { margin-bottom: 1.8rem; }
.ph h1 { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: var(--navy); }
.card { background: var(--cream); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; }
.card-header { display: flex; justify-content: space-between; align-items: center; padding: 0.9rem 1.2rem; border-bottom: 1px solid var(--border); flex-wrap: wrap; gap: 0.6rem; }
.card-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
.search-wrap { position: relative; }
.search-input { padding: 0.42rem 0.85rem 0.42rem 2rem; border: 1px solid var(--border); border-radius: 3px; font-size: 0.78rem; width: 200px; background: var(--sand); }
.search-icon { position: absolute; left: 0.6rem; top: 50%; transform: translateY(-50%); color: var(--dim); }
.filter-select { padding: 0.38rem 0.7rem; border: 1px solid var(--border); border-radius: 3px; font-size: 0.75rem; background: var(--sand); }
.btn-teal-sm { background: var(--teal); color: white; border: none; padding: 0.42rem 0.9rem; border-radius: 3px; cursor: pointer; font-size: 0.73rem; }
.btn-outline { background: transparent; color: var(--muted); border: 1px solid var(--border2); border-radius: 3px; padding: 0.42rem 0.9rem; cursor: pointer; }
.btn-teal { background: var(--teal); color: white; border: none; padding: 0.58rem 1rem; border-radius: 3px; cursor: pointer; }
.btn-teal:disabled { opacity: 0.6; cursor: not-allowed; }
.table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
th { text-align: left; padding: 0.65rem 1rem; font-size: 0.63rem; text-transform: uppercase; color: var(--dim); background: var(--sand); border-bottom: 1px solid var(--border); }
td { padding: 0.8rem 1rem; border-bottom: 1px solid var(--border); color: var(--muted); }
.td-name { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--navy); }
.td-sm { font-size: 0.75rem; }
.badge { display: inline-block; font-size: 0.6rem; text-transform: uppercase; padding: 0.2rem 0.6rem; border-radius: 2px; }
.badge-gold { background: linear-gradient(135deg, var(--gold), var(--gold-l)); color: #0F2140; }
.badge-navy { background: rgba(15,33,64,0.1); color: var(--navy); }
.badge-sand { background: var(--sand3); color: var(--muted); }
.star { color: var(--teal); letter-spacing: -2px; }
.action-btns { display: flex; gap: 4px; }
.btn-icon-sm { background: none; border: 1px solid var(--border2); border-radius: 3px; padding: 4px 8px; cursor: pointer; font-size: 0.7rem; }
.btn-icon-sm.red { color: var(--red); border-color: rgba(220,53,69,0.3); }
.loading { text-align: center; padding: 40px; color: var(--dim); }
.modal-overlay { position: fixed; inset: 0; background: rgba(15,33,64,0.6); z-index: 1000; display: none; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
.modal-overlay.open { display: flex; }
.modal { background: var(--cream); border-radius: 12px; width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 40px rgba(0,0,0,0.2); }
.modal-head { display: flex; justify-content: space-between; align-items: center; padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border); position: sticky; top: 0; background: var(--cream); border-radius: 12px 12px 0 0; }
.modal-head h2 { font-size: 1.2rem; font-weight: 500; color: var(--navy); }
.modal-close { background: none; border: none; font-size: 1.3rem; cursor: pointer; color: var(--dim); padding: 0 6px; }
.modal-close:hover { color: var(--red); }
.modal-body { padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
.modal-foot { padding: 1rem 1.5rem; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 0.8rem; }
.fg { display: flex; flex-direction: column; gap: 0.35rem; }
.fg-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
label { font-size: 0.7rem; text-transform: uppercase; color: var(--dim); font-weight: 500; letter-spacing: 0.5px; }
input, select, textarea { padding: 0.6rem 0.85rem; border: 1px solid var(--border); border-radius: 6px; font-size: 0.85rem; width: 100%; background: var(--sand); outline: none; transition: border-color 0.2s; }
input:focus, select:focus, textarea:focus { border-color: var(--teal); background: var(--cream); }
.error-message { background: rgba(220,53,69,0.1); color: var(--red); padding: 0.75rem; border-radius: 6px; font-size: 0.8rem; text-align: center; margin-bottom: 1rem; }
.validation-errors { background: rgba(220,53,69,0.1); border-radius: 6px; padding: 0.75rem; margin-bottom: 1rem; }
.error-item { margin-bottom: 0.5rem; }
.error-item strong { color: var(--red); font-size: 0.8rem; display: block; margin-bottom: 0.25rem; }
.error-item ul { margin: 0; padding-left: 1rem; }
.error-item li { color: var(--red); font-size: 0.75rem; }
.empty { text-align: center; padding: 2rem; color: var(--dim); }
@media (max-width: 768px) { .fg-row { grid-template-columns: 1fr; } .search-input { width: 100%; } }
</style>
