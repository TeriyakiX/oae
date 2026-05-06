<template>
    <div>
        <div class="ph"><h1>Статьи</h1><p>Управление экспертными материалами</p></div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Список статей</span>
                <div class="card-actions">
                    <div class="search-wrap">
                        <span class="search-icon">🔍</span>
                        <input v-model="search" class="search-input" placeholder="Поиск...">
                    </div>
                    <select v-model="categoryFilter" class="filter-select">
                        <option value="all">Все теги</option>
                        <option value="Рекомендации">Рекомендации</option>
                        <option value="Сравнение">Сравнение</option>
                        <option value="Рынок">Рынок</option>
                        <option value="Инвесторам">Инвесторам</option>
                        <option value="Районы">Районы</option>
                        <option value="Новостройки">Новостройки</option>
                    </select>
                    <button class="btn-teal-sm" @click="openCreateModal">+ Добавить</button>
                </div>
            </div>

            <div v-if="loading" class="loading">Загрузка...</div>
            <div v-else class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr><th>Заголовок</th><th>Тег</th><th>Тип</th><th>Анонс</th><th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="article in filteredArticles" :key="article.id">
                        <td class="td-name" style="max-width:250px;">{{ article.title }}</td>
                        <td><span class="badge badge-green">{{ article.category }}</span></td>
                        <td class="td-sm">{{ article.type }}</td>
                        <td class="td-sm" style="max-width:200px;">{{ truncate(article.excerpt, 80) }}</td>
                        <td><div class="action-btns"><button class="btn-icon-sm" @click="openEditModal(article)">✏</button><button class="btn-icon-sm red" @click="deleteArticle(article.id)">✕</button></div></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal с Quill редактором -->
        <div class="modal-overlay" :class="{ open: modalOpen }" @click.self="closeModal">
            <div class="modal modal-large">
                <div class="modal-head">
                    <h2>{{ isEdit ? 'Редактировать статью' : 'Добавить статью' }}</h2>
                    <button class="modal-close" @click="closeModal">✕</button>
                </div>
                <div class="modal-body">
                    <div class="fg"><label>Заголовок *</label><input v-model="form.title" placeholder="Заголовок статьи"></div>

                    <div class="fg-row">
                        <div class="fg"><label>Тег</label>
                            <select v-model="form.category">
                                <option>Рекомендации</option><option>Сравнение</option><option>Рынок</option>
                                <option>Инвесторам</option><option>Районы</option><option>Новостройки</option>
                            </select>
                        </div>
                        <div class="fg"><label>Тип</label>
                            <select v-model="form.type">
                                <option>Анализ</option><option>Руководство</option><option>Гид</option>
                                <option>Ключевая статья</option><option>Детальный разбор</option><option>Обзор ЖК</option>
                            </select>
                        </div>
                    </div>

                    <div class="fg"><label>Анонс (краткое описание)</label>
                        <textarea v-model="form.excerpt" rows="3" placeholder="Краткое описание для карточки..."></textarea>
                    </div>

                    <div class="fg"><label>Полный текст статьи</label>
                        <div class="editor-wrapper">
                            <QuillEditor
                                v-model:content="form.content"
                                content-type="html"
                                theme="snow"
                                :toolbar="toolbarOptions"
                                placeholder="Введите текст статьи..."
                            />
                        </div>
                    </div>

                    <div v-if="errorMessage" class="error-message">{{ errorMessage }}</div>
                    <div v-if="validationErrors" class="validation-errors">
                        <div v-for="(errors, field) in validationErrors" :key="field" class="error-item">
                            <strong>{{ field }}:</strong>
                            <ul><li v-for="err in errors" :key="err">{{ err }}</li></ul>
                        </div>
                    </div>
                </div>
                <div class="modal-foot">
                    <button class="btn-outline" @click="closeModal">Отмена</button>
                    <button class="btn-teal" @click="saveArticle" :disabled="saving">{{ saving ? 'Сохранение...' : 'Сохранить' }}</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';

const getToken = () => localStorage.getItem('admin_token');
const getHeaders = () => ({
    'Authorization': `Bearer ${getToken()}`,
    'Accept': 'application/json',
    'Content-Type': 'application/json'
});

const toolbarOptions = [
    ['bold', 'italic', 'underline', 'strike'],
    ['blockquote', 'code-block'],
    [{ 'header': 1 }, { 'header': 2 }],
    [{ 'list': 'ordered'}, { 'list': 'bullet' }],
    [{ 'script': 'sub'}, { 'script': 'super' }],
    [{ 'indent': '-1'}, { 'indent': '+1' }],
    [{ 'direction': 'rtl' }],
    [{ 'size': ['small', false, 'large', 'huge'] }],
    [{ 'header': [1, 2, 3, 4, 5, 6, false] }],
    [{ 'color': [] }, { 'background': [] }],
    [{ 'font': [] }],
    [{ 'align': [] }],
    ['clean'],
    ['link', 'image', 'video']
];

const articles = ref([]);
const loading = ref(true);
const search = ref('');
const categoryFilter = ref('all');
const modalOpen = ref(false);
const isEdit = ref(false);
const editId = ref(null);
const saving = ref(false);
const errorMessage = ref('');
const validationErrors = ref(null);

const form = ref({
    title: '',
    category: 'Рекомендации',
    type: 'Анализ',
    excerpt: '',
    content: ''
});

const filteredArticles = computed(() => {
    let list = [...articles.value];
    if (search.value) {
        const s = search.value.toLowerCase();
        list = list.filter(a => a.title?.toLowerCase().includes(s));
    }
    if (categoryFilter.value !== 'all') {
        list = list.filter(a => a.category === categoryFilter.value);
    }
    return list;
});

const truncate = (text, len) => text?.length > len ? text.substring(0, len) + '...' : text || '';

const fetchArticles = async () => {
    loading.value = true;
    try {
        const res = await fetch('/api/admin/articles', { headers: getHeaders() });
        const data = await res.json();
        if (data.success) {
            articles.value = data.data || [];
        }
    } catch (error) {
        console.error('Fetch error:', error);
    } finally {
        loading.value = false;
    }
};

const resetForm = () => {
    form.value = {
        title: '',
        category: 'Рекомендации',
        type: 'Анализ',
        excerpt: '',
        content: ''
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

const openEditModal = async (article) => {
    isEdit.value = true;
    editId.value = article.id;
    resetForm();

    try {
        const res = await fetch(`/api/admin/articles/${article.id}`, { headers: getHeaders() });
        const data = await res.json();
        if (data.success && data.data) {
            form.value = {
                title: data.data.title || '',
                category: data.data.category || 'Рекомендации',
                type: data.data.type || 'Анализ',
                excerpt: data.data.excerpt || '',
                content: data.data.content || ''
            };
        } else {
            form.value = { ...article };
        }
    } catch (error) {
        console.error('Error fetching article:', error);
        form.value = { ...article };
    }

    modalOpen.value = true;
};

const closeModal = () => {
    modalOpen.value = false;
    resetForm();
};

const saveArticle = async () => {
    saving.value = true;
    errorMessage.value = '';
    validationErrors.value = null;

    const method = isEdit.value ? 'PUT' : 'POST';
    const url = isEdit.value ? `/api/admin/articles/${editId.value}` : '/api/admin/articles';

    const sendData = {
        title: form.value.title,
        category: form.value.category,
        type: form.value.type,
        excerpt: form.value.excerpt || null,
        content: form.value.content || null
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
            await fetchArticles();
        } else if (data.errors) {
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

const deleteArticle = async (id) => {
    if (!confirm('Удалить статью? Это действие нельзя отменить.')) return;
    try {
        const res = await fetch(`/api/admin/articles/${id}`, { method: 'DELETE', headers: getHeaders() });
        const data = await res.json();
        if (data.success) {
            await fetchArticles();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Delete error:', error);
        alert('Ошибка при удалении');
    }
};

onMounted(fetchArticles);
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
.btn-teal-sm { background: var(--teal); color: white; border: none; padding: 0.42rem 0.9rem; border-radius: 3px; cursor: pointer; }
.table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
th { text-align: left; padding: 0.65rem 1rem; font-size: 0.63rem; text-transform: uppercase; color: var(--dim); background: var(--sand); border-bottom: 1px solid var(--border); }
td { padding: 0.8rem 1rem; border-bottom: 1px solid var(--border); color: var(--muted); }
.td-name { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--navy); }
.td-sm { font-size: 0.75rem; }
.badge { display: inline-block; font-size: 0.6rem; text-transform: uppercase; padding: 0.2rem 0.6rem; border-radius: 2px; }
.badge-green { background: rgba(29,158,117,0.1); color: var(--teal-d); }
.action-btns { display: flex; gap: 4px; }
.btn-icon-sm { background: none; border: 1px solid var(--border2); border-radius: 3px; padding: 4px 8px; cursor: pointer; font-size: 0.7rem; }
.btn-icon-sm.red { color: var(--red); border-color: rgba(220,53,69,0.3); }
.loading { text-align: center; padding: 40px; color: var(--dim); }

/* Modal Large */
.modal-overlay { position: fixed; inset: 0; background: rgba(15,33,64,0.6); z-index: 1000; display: none; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
.modal-overlay.open { display: flex; }
.modal { background: var(--cream); border-radius: 12px; width: 100%; max-width: 560px; max-height: 90vh; overflow-y: auto; }
.modal-large { max-width: 900px; width: 90%; }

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

.editor-wrapper {
    border: 1px solid var(--border);
    border-radius: 6px;
    overflow: hidden;
}
.editor-wrapper :deep(.ql-container) {
    min-height: 300px;
    font-family: 'Outfit', sans-serif;
}
.editor-wrapper :deep(.ql-editor) {
    min-height: 300px;
}

.error-message { background: rgba(220,53,69,0.1); color: var(--red); padding: 0.75rem; border-radius: 6px; font-size: 0.8rem; text-align: center; margin-bottom: 1rem; }
.validation-errors { background: rgba(220,53,69,0.1); border-radius: 6px; padding: 0.75rem; margin-bottom: 1rem; }
.error-item { margin-bottom: 0.5rem; }
.error-item strong { color: var(--red); font-size: 0.8rem; display: block; margin-bottom: 0.25rem; }
.error-item ul { margin: 0; padding-left: 1rem; }
.error-item li { color: var(--red); font-size: 0.75rem; }

.btn-outline { background: transparent; color: var(--muted); border: 1px solid var(--border2); padding: 0.42rem 0.9rem; border-radius: 3px; cursor: pointer; }
.btn-teal { background: var(--teal); color: white; border: none; padding: 0.58rem 1rem; border-radius: 3px; cursor: pointer; }
.btn-teal:disabled { opacity: 0.6; cursor: not-allowed; }
.empty { text-align: center; padding: 2rem; color: var(--dim); }

@media (max-width: 768px) {
    .fg-row { grid-template-columns: 1fr; }
    .search-input { width: 100%; }
    .modal-large { width: 95%; }
}
</style>
