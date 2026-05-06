<template>
    <div>
        <div class="ph"><h1>Администраторы</h1><p>Управление доступом к админ-панели</p></div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Список администраторов</span>
                <button class="btn-teal-sm" @click="openCreateModal">+ Добавить</button>
            </div>

            <div v-if="loading" class="loading">Загрузка...</div>
            <div v-else class="table-wrapper">
                <table class="table">
                    <thead>
                    <tr><th>Имя</th><th>Email</th><th>Роль</th><th>Дата создания</th><th>Действия</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr v-for="user in users" :key="user.id">
                        <td class="td-name">{{ user.name }}</td>
                        <td class="td-email">{{ user.email }}</td>
                        <td><span :class="['badge', user.role === 'super_admin' ? 'badge-gold' : 'badge-navy']">
                                {{ user.role === 'super_admin' ? 'Супер админ' : 'Админ' }}
                            </span></td>
                        <td class="td-sm">{{ formatDate(user.created_at) }}</td>
                        <td><div class="action-btns">
                            <button class="btn-icon-sm" @click="openEditModal(user)">✏</button>
                            <button class="btn-icon-sm red" @click="deleteUser(user.id)" :disabled="user.id === currentUserId">✕</button>
                        </div></td>
                    </tr>
                    <tr v-if="users.length === 0">
                        <td colspan="5" class="empty">Нет администраторов</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal -->
        <div class="modal-overlay" :class="{ open: modalOpen }" @click.self="closeModal">
            <div class="modal">
                <div class="modal-head">
                    <h2>{{ isEdit ? 'Редактировать администратора' : 'Добавить администратора' }}</h2>
                    <button class="modal-close" @click="closeModal">✕</button>
                </div>
                <div class="modal-body">
                    <div class="fg">
                        <label>Имя *</label>
                        <input v-model="form.name" type="text" placeholder="Имя администратора">
                    </div>
                    <div class="fg">
                        <label>Email *</label>
                        <input v-model="form.email" type="email" placeholder="admin@example.com">
                    </div>
                    <div class="fg">
                        <label>Пароль</label>
                        <input v-model="form.password" type="password" :placeholder="isEdit ? 'Оставьте пустым, чтобы не менять' : 'Введите пароль'">
                    </div>
                    <div class="fg">
                        <label>Роль</label>
                        <select v-model="form.role">
                            <option value="admin">Администратор</option>
                            <option value="super_admin">Супер администратор</option>
                        </select>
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
                    <button class="btn-teal" @click="saveUser" :disabled="saving">{{ saving ? 'Сохранение...' : 'Сохранить' }}</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const getToken = () => localStorage.getItem('admin_token');
const getHeaders = () => ({
    'Authorization': `Bearer ${getToken()}`,
    'Accept': 'application/json',
    'Content-Type': 'application/json'
});

const users = ref([]);
const loading = ref(true);
const modalOpen = ref(false);
const isEdit = ref(false);
const editId = ref(null);
const saving = ref(false);
const errorMessage = ref('');
const validationErrors = ref(null);
const currentUserId = ref('');

const form = ref({
    name: '',
    email: '',
    password: '',
    role: 'admin'
});

const getFieldName = (field) => {
    const names = {
        name: 'Имя',
        email: 'Email',
        password: 'Пароль',
        role: 'Роль'
    };
    return names[field] || field;
};

const formatDate = (date) => {
    if (!date) return '';
    return date.slice(0, 10);
};

const fetchUsers = async () => {
    loading.value = true;
    try {
        const res = await fetch('/api/admin/admins', { headers: getHeaders() });
        const data = await res.json();
        if (data.success) {
            users.value = data.data;
        } else {
            errorMessage.value = data.message;
        }
    } catch (error) {
        console.error('Fetch error:', error);
        errorMessage.value = 'Ошибка загрузки данных';
    } finally {
        loading.value = false;
    }
};

const resetForm = () => {
    form.value = {
        name: '',
        email: '',
        password: '',
        role: 'admin'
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

const openEditModal = (user) => {
    isEdit.value = true;
    editId.value = user.id;
    form.value = {
        name: user.name || '',
        email: user.email || '',
        password: '',
        role: user.role || 'admin'
    };
    errorMessage.value = '';
    validationErrors.value = null;
    modalOpen.value = true;
};

const closeModal = () => {
    modalOpen.value = false;
    resetForm();
};

const saveUser = async () => {
    saving.value = true;
    errorMessage.value = '';
    validationErrors.value = null;

    const method = isEdit.value ? 'PUT' : 'POST';
    const url = isEdit.value ? `/api/admin/admins/${editId.value}` : '/api/admin/admins';

    const sendData = {
        name: form.value.name,
        email: form.value.email,
        role: form.value.role
    };

    if (form.value.password) {
        sendData.password = form.value.password;
    }

    try {
        const res = await fetch(url, {
            method,
            headers: getHeaders(),
            body: JSON.stringify(sendData)
        });
        const data = await res.json();

        if (data.success) {
            closeModal();
            await fetchUsers();
        } else if (data.errors) {
            validationErrors.value = data.errors;
            errorMessage.value = data.message || 'Ошибка валидации';
        } else {
            errorMessage.value = data.message || 'Ошибка при сохранении';
        }
    } catch (error) {
        console.error('Save error:', error);
        errorMessage.value = 'Ошибка соединения с сервером';
    } finally {
        saving.value = false;
    }
};

const deleteUser = async (id) => {
    if (!confirm('Удалить администратора? Это действие нельзя отменить.')) return;
    try {
        const res = await fetch(`/api/admin/admins/${id}`, { method: 'DELETE', headers: getHeaders() });
        const data = await res.json();
        if (data.success) {
            await fetchUsers();
        } else {
            alert(data.message);
        }
    } catch (error) {
        console.error('Delete error:', error);
        alert('Ошибка при удалении');
    }
};

onMounted(() => {
    const user = JSON.parse(localStorage.getItem('admin_user') || '{}');
    currentUserId.value = user.id;
    fetchUsers();
});
</script>

<style scoped>
.ph { margin-bottom: 1.8rem; }
.ph h1 { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: var(--navy); }
.card { background: var(--cream); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; }
.card-header { display: flex; justify-content: space-between; align-items: center; padding: 0.9rem 1.2rem; border-bottom: 1px solid var(--border); }
.btn-teal-sm { background: var(--teal); color: white; border: none; padding: 0.42rem 0.9rem; border-radius: 3px; cursor: pointer; }
.table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
th { text-align: left; padding: 0.65rem 1rem; font-size: 0.63rem; text-transform: uppercase; color: var(--dim); background: var(--sand); border-bottom: 1px solid var(--border); }
td { padding: 0.8rem 1rem; border-bottom: 1px solid var(--border); color: var(--muted); }
.td-name { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--navy); }
.td-email { font-size: 0.8rem; color: var(--muted); }
.td-sm { font-size: 0.75rem; }
.badge { display: inline-block; font-size: 0.6rem; text-transform: uppercase; padding: 0.2rem 0.6rem; border-radius: 2px; }
.badge-gold { background: linear-gradient(135deg, var(--gold), var(--gold-l)); color: #0F2140; }
.badge-navy { background: rgba(15,33,64,0.1); color: var(--navy); }
.action-btns { display: flex; gap: 4px; }
.btn-icon-sm { background: none; border: 1px solid var(--border2); border-radius: 3px; padding: 4px 8px; cursor: pointer; font-size: 0.7rem; }
.btn-icon-sm.red { color: var(--red); border-color: rgba(220,53,69,0.3); }
.btn-icon-sm:disabled { opacity: 0.4; cursor: not-allowed; }
.loading { text-align: center; padding: 40px; color: var(--dim); }
.empty { text-align: center; padding: 2rem; color: var(--dim); }

.modal-overlay { position: fixed; inset: 0; background: rgba(15,33,64,0.6); z-index: 1000; display: none; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
.modal-overlay.open { display: flex; }
.modal { background: var(--cream); border-radius: 12px; width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto; }
.modal-head { display: flex; justify-content: space-between; align-items: center; padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border); position: sticky; top: 0; background: var(--cream); border-radius: 12px 12px 0 0; }
.modal-head h2 { font-size: 1.2rem; font-weight: 500; color: var(--navy); }
.modal-close { background: none; border: none; font-size: 1.3rem; cursor: pointer; color: var(--dim); padding: 0 6px; }
.modal-close:hover { color: var(--red); }
.modal-body { padding: 1.5rem; display: flex; flex-direction: column; gap: 1rem; }
.modal-foot { padding: 1rem 1.5rem; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 0.8rem; }

.fg { display: flex; flex-direction: column; gap: 0.35rem; }
label { font-size: 0.7rem; text-transform: uppercase; color: var(--dim); font-weight: 500; letter-spacing: 0.5px; }
input, select { padding: 0.6rem 0.85rem; border: 1px solid var(--border); border-radius: 6px; font-size: 0.85rem; width: 100%; background: var(--sand); outline: none; transition: border-color 0.2s; }
input:focus, select:focus { border-color: var(--teal); background: var(--cream); }

.error-message { background: rgba(220,53,69,0.1); color: var(--red); padding: 0.75rem; border-radius: 6px; font-size: 0.8rem; text-align: center; margin-bottom: 1rem; }
.validation-errors { background: rgba(220,53,69,0.1); border-radius: 6px; padding: 0.75rem; margin-bottom: 1rem; }
.error-item { margin-bottom: 0.5rem; }
.error-item strong { color: var(--red); font-size: 0.8rem; display: block; margin-bottom: 0.25rem; }
.error-item ul { margin: 0; padding-left: 1rem; }
.error-item li { color: var(--red); font-size: 0.75rem; }

.btn-outline { background: transparent; color: var(--muted); border: 1px solid var(--border2); padding: 0.42rem 0.9rem; border-radius: 3px; cursor: pointer; }
.btn-teal { background: var(--teal); color: white; border: none; padding: 0.58rem 1rem; border-radius: 3px; cursor: pointer; }
.btn-teal:disabled { opacity: 0.6; cursor: not-allowed; }
</style>
