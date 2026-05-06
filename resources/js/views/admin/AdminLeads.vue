<template>
    <div>
        <div class="ph"><h1>Заявки</h1><p>Входящие заявки с форм сайта</p></div>

        <div class="card">
            <div class="card-header">
                <span class="card-title">Заявок: {{ leads.length }}</span>
                <div class="card-actions">
                    <select v-model="statusFilter" class="filter-select"><option value="all">Все статусы</option><option value="new">Новые</option><option value="processing">В работе</option><option value="completed">Закрыты</option></select>
                    <button class="btn-outline-sm" @click="clearCompleted">Удалить закрытые</button>
                    <button class="btn-teal-sm" @click="addTestLead">+ Тест-заявка</button>
                </div>
            </div>

            <div v-if="loading" class="loading">Загрузка...</div>
            <div v-else class="table-wrapper">
                <table class="table">
                    <thead><tr><th>Статус</th><th>Имя</th><th>Телефон</th><th>Источник</th><th>Дата</th><th>Действия</th></tr></thead>
                    <tbody>
                    <tr v-for="lead in filteredLeads" :key="lead.id">
                        <td><span :class="['ldot', `ldot-${lead.status}`]"></span><span :class="['badge', getStatusClass(lead.status)]">{{ getStatusLabel(lead.status) }}</span></td>
                        <td class="td-name">{{ lead.name }}</td><td class="td-sm">{{ lead.phone }}</td><td class="td-sm">{{ lead.agency_name || 'Форма' }}</td>
                        <td class="td-sm">{{ lead.created_at?.slice(0,10) }}</td>
                        <td><div class="action-btns"><button class="btn-icon-sm" @click="viewLead(lead)">Открыть</button><button class="btn-icon-sm red" @click="deleteLead(lead.id)">✕</button></div></td>
                    </tr>
                    <tr v-if="filteredLeads.length === 0"><td colspan="6" class="empty">Нет заявок</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Lead Modal -->
        <div class="modal-overlay" :class="{ open: leadModalOpen }" @click.self="leadModalOpen = false">
            <div class="modal">
                <div class="modal-head"><h2>Заявка</h2><button class="modal-close" @click="leadModalOpen = false">✕</button></div>
                <div class="modal-body"><div class="fg-row"><div class="fg"><label>Имя</label><input v-model="currentLead.name" readonly></div><div class="fg"><label>Телефон</label><input v-model="currentLead.phone" readonly></div></div><div class="fg-row"><div class="fg"><label>Дата</label><input v-model="currentLead.created_at" readonly></div><div class="fg"><label>Источник</label><input v-model="currentLead.agency_name" readonly></div></div><div class="fg"><label>Сообщение</label><textarea v-model="currentLead.message" readonly rows="3"></textarea></div><div class="fg"><label>Статус</label><select v-model="currentLead.status" @change="updateLeadStatus"><option value="new">Новая</option><option value="processing">В работе</option><option value="completed">Закрыта</option></select></div></div>
                <div class="modal-foot"><button class="btn-outline" @click="leadModalOpen = false">Закрыть</button><button class="btn-teal" @click="markLeadCompleted">✓ Закрыть заявку</button></div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';

const getToken = () => localStorage.getItem('admin_token');
const headers = () => ({ 'Authorization': `Bearer ${getToken()}`, 'Content-Type': 'application/json' });

const leads = ref([]); const loading = ref(true); const statusFilter = ref('all');
const leadModalOpen = ref(false); const currentLead = ref({});

const filteredLeads = computed(() => {
    let list = [...leads.value];
    if (statusFilter.value !== 'all') list = list.filter(l => l.status === statusFilter.value);
    return list.reverse();
});

const fetchLeads = async () => {
    loading.value = true;
    try {
        const res = await fetch('/api/admin/leads', { headers: headers() });
        const data = await res.json();
        if (data.success) leads.value = data.data;
    } catch (error) { console.error(error); }
    finally { loading.value = false; }
};

const viewLead = (lead) => { currentLead.value = { ...lead }; leadModalOpen.value = true; };
const updateLeadStatus = async () => {
    try {
        await fetch(`/api/admin/leads/${currentLead.value.id}`, { method: 'PUT', headers: headers(), body: JSON.stringify({ status: currentLead.value.status }) });
        fetchLeads();
    } catch (error) { console.error(error); }
};
const markLeadCompleted = async () => {
    currentLead.value.status = 'completed';
    await updateLeadStatus();
    leadModalOpen.value = false;
};
const deleteLead = async (id) => {
    if (!confirm('Удалить заявку?')) return;
    try {
        await fetch(`/api/admin/leads/${id}`, { method: 'DELETE', headers: headers() });
        fetchLeads();
    } catch (error) { console.error(error); }
};
const clearCompleted = async () => {
    const completed = leads.value.filter(l => l.status === 'completed');
    for (const lead of completed) await deleteLead(lead.id);
    fetchLeads();
};
const addTestLead = async () => {
    const names = ['Александр', 'Мария', 'Дмитрий', 'Елена'];
    const randomName = names[Math.floor(Math.random() * names.length)];
    await fetch('/api/public/leads', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ name: randomName, phone: '+7 999 123 45 67', message: 'Тестовая заявка' }) });
    fetchLeads();
};

const getStatusClass = (s) => ({ 'new': 'badge-gold badge-pulse', 'processing': 'badge-navy', 'completed': 'badge-sand' }[s] || 'badge-sand');
const getStatusLabel = (s) => ({ 'new': 'Новая', 'processing': 'В работе', 'completed': 'Закрыта' }[s] || s);

onMounted(fetchLeads);
</script>

<style scoped>
.ph { margin-bottom: 1.8rem; }
.ph h1 { font-size: 1.6rem; color: var(--navy); font-family: 'Playfair Display', serif; }
.card { background: var(--cream); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; }
.card-header { display: flex; justify-content: space-between; align-items: center; padding: 0.9rem 1.2rem; border-bottom: 1px solid var(--border); flex-wrap: wrap; gap: 0.6rem; }
.card-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }
.filter-select { padding: 0.38rem 0.7rem; border: 1px solid var(--border); border-radius: 3px; font-size: 0.75rem; }
.btn-outline-sm { background: transparent; color: var(--muted); border: 1px solid var(--border2); padding: 0.38rem 0.8rem; border-radius: 3px; cursor: pointer; font-size: 0.73rem; }
.btn-teal-sm { background: var(--teal); color: white; border: none; padding: 0.38rem 0.9rem; border-radius: 3px; cursor: pointer; }
.table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
th { text-align: left; padding: 0.65rem 1rem; font-size: 0.63rem; text-transform: uppercase; color: var(--dim); background: var(--sand); border-bottom: 1px solid var(--border); }
td { padding: 0.8rem 1rem; border-bottom: 1px solid var(--border); color: var(--muted); }
.td-name { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--navy); }
.td-sm { font-size: 0.75rem; }
.badge { display: inline-block; font-size: 0.6rem; text-transform: uppercase; padding: 0.2rem 0.6rem; border-radius: 2px; margin-left: 5px; }
.badge-gold { background: linear-gradient(135deg, var(--gold), var(--gold-l)); color: #0F2140; }
.badge-navy { background: rgba(15,33,64,0.1); color: var(--navy); }
.badge-sand { background: var(--sand3); color: var(--muted); }
.badge-pulse { animation: pulse 1.8s infinite; }
.ldot { display: inline-block; width: 7px; height: 7px; border-radius: 50%; vertical-align: middle; }
.ldot-new { background: var(--gold); animation: pulse 1.5s infinite; }
.ldot-processing { background: var(--teal); }
.ldot-completed { background: var(--dim); }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.55} }
.action-btns { display: flex; gap: 4px; }
.btn-icon-sm { background: none; border: 1px solid var(--border2); border-radius: 3px; padding: 4px 8px; cursor: pointer; font-size: 0.7rem; }
.btn-icon-sm.red { color: var(--red); border-color: rgba(220,53,69,0.3); }
.modal-overlay { position: fixed; inset: 0; background: rgba(15,33,64,0.5); z-index: 500; display: none; align-items: center; justify-content: center; backdrop-filter: blur(4px); }
.modal-overlay.open { display: flex; }
.modal { background: var(--cream); border-radius: 6px; width: 100%; max-width: 540px; max-height: 88vh; overflow-y: auto; }
.modal-head { display: flex; justify-content: space-between; align-items: center; padding: 1.2rem 1.5rem; border-bottom: 1px solid var(--border); }
.modal-head h2 { font-size: 1.1rem; color: var(--navy); }
.modal-close { background: none; border: none; font-size: 1.2rem; color: var(--dim); cursor: pointer; }
.modal-body { padding: 1.4rem 1.5rem; display: flex; flex-direction: column; gap: 0.9rem; }
.modal-foot { padding: 0.9rem 1.5rem; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 0.6rem; }
.fg { display: flex; flex-direction: column; gap: 0.35rem; }
.fg-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; }
label { font-size: 0.65rem; text-transform: uppercase; color: var(--dim); font-weight: 500; }
input, select, textarea { padding: 0.58rem 0.85rem; border: 1px solid var(--border); border-radius: 3px; font-size: 0.83rem; width: 100%; background: var(--sand); }
input[readonly] { background: var(--sand2); }
.btn-outline { background: transparent; color: var(--muted); border: 1px solid var(--border2); padding: 0.58rem 1rem; border-radius: 3px; cursor: pointer; }
.btn-teal { background: var(--teal); color: white; border: none; padding: 0.58rem 1rem; border-radius: 3px; cursor: pointer; }
.loading { text-align: center; padding: 40px; }
.empty { text-align: center; padding: 2rem; color: var(--dim); }
@media (max-width: 768px) { .fg-row { grid-template-columns: 1fr; } }
</style>
