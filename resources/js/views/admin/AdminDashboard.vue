<template>
    <div>
        <div class="ph"><h1>Дашборд</h1><p>Обзор состояния сайта</p></div>

        <div class="stats-row">
            <div class="stat-card"><div class="stat-val">{{ agenciesCount }}</div><div class="stat-label">Агентств</div><div class="stat-sub">{{ recommendedCount }} рекомендованных</div></div>
            <div class="stat-card"><div class="stat-val teal">{{ leadsCount }}</div><div class="stat-label">Заявок</div><div class="stat-sub">{{ newLeadsCount }} новых</div></div>
            <div class="stat-card"><div class="stat-val">{{ articlesCount }}</div><div class="stat-label">Статей</div></div>
            <div class="stat-card"><div class="stat-val gold">{{ ratingYear }}</div><div class="stat-label">Год рейтинга</div></div>
        </div>

        <div class="two-col">
            <div class="card">
                <div class="card-header"><span class="card-title">Последние заявки</span><router-link to="/admin/leads" class="btn-outline-sm">Все →</router-link></div>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                        <tr><th>Имя</th><th>Телефон</th><th>Дата</th><th>Статус</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="lead in recentLeads" :key="lead.id">
                            <td class="td-name">{{ lead.name }}</td>
                            <td class="td-sm">{{ lead.phone }}</td>
                            <td class="td-sm">{{ formatDate(lead.created_at) }}</td>
                            <td><span :class="['badge', getStatusClass(lead.status)]">{{ getStatusLabel(lead.status) }}</span></td>
                        </tr>
                        <tr v-if="recentLeads.length === 0">
                            <td colspan="4" class="empty">Нет заявок</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header"><span class="card-title">Топ агентств</span></div>
                <div class="table-wrapper">
                    <table class="table">
                        <thead>
                        <tr><th>#</th><th>Агентство</th><th>Google ★</th><th>Статус</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="agency in topAgencies" :key="agency.id">
                            <td class="td-sm">{{ agency.sort_order }}</td>
                            <td class="td-name">{{ agency.name }}</td>
                            <td class="td-sm">{{ agency.google_rating || '—' }}</td>
                            <td><span :class="['badge', getAgencyBadgeClass(agency.badge_type)]">{{ getAgencyBadgeLabel(agency.badge_type) }}</span></td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const getToken = () => localStorage.getItem('admin_token');
const headers = () => ({ 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' });

const agenciesCount = ref(0);
const recommendedCount = ref(0);
const leadsCount = ref(0);
const newLeadsCount = ref(0);
const articlesCount = ref(0);
const ratingYear = ref('2026');
const recentLeads = ref([]);
const topAgencies = ref([]);

const formatDate = (date) => {
    if (!date) return '';
    return new Date(date).toLocaleDateString('ru-RU');
};

const loadDashboard = async () => {
    try {
        const [agenciesRes, leadsRes, articlesRes, settingsRes] = await Promise.all([
            fetch('/api/admin/agencies', { headers: headers() }),
            fetch('/api/admin/leads', { headers: headers() }),
            fetch('/api/admin/articles', { headers: headers() }),
            fetch('/api/public/settings')
        ]);

        const agenciesData = await agenciesRes.json();
        const leadsData = await leadsRes.json();
        const articlesData = await articlesRes.json();
        const settingsData = await settingsRes.json();

        if (agenciesData.success) {
            agenciesCount.value = agenciesData.data.length;
            recommendedCount.value = agenciesData.data.filter(a => a.badge_type === 'gold-pick').length;
            topAgencies.value = agenciesData.data.sort((a, b) => a.sort_order - b.sort_order).slice(0, 5);
        }

        if (leadsData.success) {
            leadsCount.value = leadsData.data.length;
            newLeadsCount.value = leadsData.data.filter(l => l.status === 'new').length;
            recentLeads.value = [...leadsData.data].reverse().slice(0, 5);
        }

        if (articlesData.success) {
            articlesCount.value = articlesData.data.length;
        }

        if (settingsData.success) {
            ratingYear.value = settingsData.data.rating_year || settingsData.data.year || '2026';
        }
    } catch (error) {
        console.error('Dashboard error:', error);
    }
};

const getStatusClass = (s) => {
    const classes = { 'new': 'badge-gold badge-pulse', 'processing': 'badge-navy', 'completed': 'badge-sand' };
    return classes[s] || 'badge-sand';
};
const getStatusLabel = (s) => {
    const labels = { 'new': 'Новая', 'processing': 'В работе', 'completed': 'Закрыта' };
    return labels[s] || s;
};
const getAgencyBadgeClass = (b) => {
    const classes = { 'gold-pick': 'badge-gold', 'good': 'badge-navy', 'note': 'badge-sand' };
    return classes[b] || 'badge-sand';
};
const getAgencyBadgeLabel = (b) => {
    const labels = { 'gold-pick': '★ Рекомендуем', 'good': 'Надёжный', 'note': 'На заметку' };
    return labels[b] || b;
};

onMounted(loadDashboard);
</script>

<style scoped>
.ph { margin-bottom: 1.8rem; }
.ph h1 { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 400; color: var(--navy); }
.ph p { font-size: 0.83rem; color: var(--muted); margin-top: 0.25rem; }
.stats-row { display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1rem; margin-bottom: 1.8rem; }
.stat-card { background: var(--cream); border: 1px solid var(--border); border-radius: 4px; padding: 1.1rem 1.3rem; }
.stat-val { font-family: 'Playfair Display', serif; font-size: 1.9rem; font-weight: 400; color: var(--navy); line-height: 1; }
.stat-val.teal { color: var(--teal); }
.stat-val.gold { color: var(--gold); }
.stat-label { font-size: 0.66rem; letter-spacing: 0.1em; text-transform: uppercase; color: var(--dim); margin-top: 0.3rem; }
.stat-sub { font-size: 0.72rem; color: var(--teal); margin-top: 0.15rem; }
.card { background: var(--cream); border: 1px solid var(--border); border-radius: 4px; overflow: hidden; }
.card-header { display: flex; align-items: center; justify-content: space-between; padding: 0.9rem 1.2rem; border-bottom: 1px solid var(--border); }
.card-title { font-size: 0.82rem; font-weight: 500; color: var(--navy); }
.btn-outline-sm { padding: 0.3rem 0.8rem; background: transparent; color: var(--muted); border: 1px solid var(--border2); border-radius: 3px; font-size: 0.68rem; text-decoration: none; cursor: pointer; }
.table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
th { text-align: left; padding: 0.65rem 1rem; font-size: 0.63rem; letter-spacing: 0.12em; text-transform: uppercase; color: var(--dim); background: var(--sand); border-bottom: 1px solid var(--border); }
td { padding: 0.8rem 1rem; border-bottom: 1px solid var(--border); color: var(--muted); }
.td-name { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--navy); }
.td-sm { font-size: 0.75rem; }
.badge { display: inline-block; font-size: 0.6rem; letter-spacing: 0.1em; text-transform: uppercase; padding: 0.2rem 0.6rem; border-radius: 2px; font-weight: 500; }
.badge-gold { background: linear-gradient(135deg, var(--gold), var(--gold-l)); color: #0F2140; }
.badge-navy { background: rgba(15,33,64,0.1); color: var(--navy); }
.badge-sand { background: var(--sand3); color: var(--muted); }
.badge-pulse { animation: pulse 1.8s infinite; }
@keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.55} }
.empty { text-align: center; padding: 1.5rem; color: var(--dim); }
.two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; }
@media (max-width: 768px) { .two-col { grid-template-columns: 1fr; } }
</style>
