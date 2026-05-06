<template>
    <div class="admin-layout">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-left">
                <button class="mobile-toggle" @click="sidebarOpen = !sidebarOpen">☰</button>
                <a class="t-logo" href="#">Гид агентств в ОАЭ <span>Admin</span></a>
            </div>
            <div class="topbar-right">
                <button class="btn-top-export" @click="exportAll">⬇ Экспорт</button>
                <button class="btn-top-site" @click="openSite">↗ Открыть сайт</button>
                <button class="btn-top-logout" @click="logout">Выйти</button>
            </div>
        </div>

        <div class="layout">
            <!-- Sidebar -->
            <aside class="sidebar" :class="{ open: sidebarOpen }">
                <div class="sb-section">Главное</div>
                <router-link to="/admin" class="sb-item" exact-active-class="active">
                    <span class="sb-icon">▦</span> Дашборд
                </router-link>
                <router-link to="/admin/leads" class="sb-item" active-class="active">
                    <span class="sb-icon">📋</span> Заявки
                    <span v-if="newLeadsCount" class="sb-badge">{{ newLeadsCount }}</span>
                </router-link>

                <div class="sb-section">Контент</div>
                <router-link to="/admin/agencies" class="sb-item" active-class="active">
                    <span class="sb-icon">🏢</span> Агентства
                </router-link>
                <router-link to="/admin/articles" class="sb-item" active-class="active">
                    <span class="sb-icon">📄</span> Статьи
                </router-link>

                <div class="sb-section">Пользователи</div>
                <router-link to="/admin/users" class="sb-item" active-class="active">
                    <span class="sb-icon">👤</span> Администраторы
                </router-link>

                <div class="sb-section">Настройки</div>
                <router-link to="/admin/settings" class="sb-item" active-class="active">
                    <span class="sb-icon">⚙</span> Сайт
                </router-link>
                <router-link to="/admin/seo" class="sb-item" active-class="active">
                    <span class="sb-icon">🔍</span> SEO
                </router-link>
                <router-link to="/admin/data" class="sb-item" active-class="active">
                    <span class="sb-icon">💾</span> Данные
                </router-link>
            </aside>

            <!-- Main Content -->
            <main class="main">
                <router-view />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';

const router = useRouter();
const sidebarOpen = ref(false);
const newLeadsCount = ref(0);

const getToken = () => localStorage.getItem('admin_token');
const headers = () => ({ 'Authorization': `Bearer ${getToken()}`, 'Accept': 'application/json' });

const openSite = () => window.open('/', '_blank');

const logout = () => {
    localStorage.removeItem('admin_token');
    localStorage.removeItem('admin_user');
    router.push('/admin/login');
};

const fetchNewLeadsCount = async () => {
    try {
        const response = await fetch('/api/admin/leads?status=new', { headers: headers() });
        const data = await response.json();
        if (data.success) newLeadsCount.value = data.data?.length || 0;
    } catch (error) { console.error(error); }
};

const exportAll = async () => {
    try {
        const [agencies, articles, leads, settingsRes] = await Promise.all([
            fetch('/api/admin/agencies', { headers: headers() }).then(r => r.json()),
            fetch('/api/admin/articles', { headers: headers() }).then(r => r.json()),
            fetch('/api/admin/leads', { headers: headers() }).then(r => r.json()),
            fetch('/api/admin/settings', { headers: headers() }).then(r => r.json())
        ]);
        const exportData = {
            agencies: agencies.data || [],
            articles: articles.data || [],
            leads: leads.data || [],
            settings: settingsRes.data || {},
            exportDate: new Date().toISOString()
        };
        const blob = new Blob([JSON.stringify(exportData, null, 2)], { type: 'application/json' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `uae-guide-${new Date().toISOString().slice(0, 10)}.json`;
        link.click();
        URL.revokeObjectURL(link.href);
    } catch (error) { console.error(error); }
};

onMounted(() => {
    fetchNewLeadsCount();
    setInterval(fetchNewLeadsCount, 30000);
});
</script>

<style scoped>
.admin-layout {
    min-height: 100vh;
    background: var(--sand);
    display: flex;
    flex-direction: column;
}

/* TOPBAR */
.topbar {
    background: var(--navy);
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 1.5rem;
    position: sticky;
    top: 0;
    z-index: 200;
    border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    flex-shrink: 0;
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.mobile-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--teal-light);
    font-size: 1.2rem;
    cursor: pointer;
}

.t-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    color: var(--teal-light);
    text-decoration: none;
}

.t-logo span {
    color: rgba(245, 240, 232, 0.4);
    font-size: 0.72rem;
    margin-left: 0.7rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
}

.topbar-right {
    display: flex;
    gap: 0.6rem;
    align-items: center;
}

.btn-top-site {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 1rem;
    background: var(--teal);
    color: #fff;
    border: none;
    border-radius: 6px;
    font-size: 0.75rem;
    cursor: pointer;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-top-site:hover {
    background: var(--teal-dim);
}

.btn-top-export {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 1rem;
    background: transparent;
    color: rgba(245, 240, 232, 0.6);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 6px;
    font-size: 0.75rem;
    cursor: pointer;
    transition: all 0.2s;
}

.btn-top-export:hover {
    background: rgba(255, 255, 255, 0.07);
    color: rgba(245, 240, 232, 0.9);
}

.btn-top-logout {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.45rem 1rem;
    background: var(--red);
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 0.75rem;
    cursor: pointer;
    transition: background 0.2s;
}

.btn-top-logout:hover {
    background: var(--red-d);
}

/* LAYOUT */
.layout {
    display: flex;
    flex: 1;
}

/* SIDEBAR */
.sidebar {
    width: 220px;
    background: var(--navy-2);
    flex-shrink: 0;
    overflow-y: auto;
    padding: 1.2rem 0;
    transition: transform 0.3s ease;
}

.sb-section {
    font-size: 0.6rem;
    letter-spacing: 0.24em;
    text-transform: uppercase;
    color: rgba(245, 240, 232, 0.25);
    padding: 0.9rem 1.2rem 0.4rem;
}

.sb-item {
    display: flex;
    align-items: center;
    gap: 0.65rem;
    padding: 0.6rem 1.2rem;
    font-size: 0.8rem;
    color: rgba(245, 240, 232, 0.5);
    text-decoration: none;
    border-left: 2px solid transparent;
    transition: all 0.2s;
    cursor: pointer;
}

.sb-item:hover {
    background: rgba(255, 255, 255, 0.04);
    color: rgba(245, 240, 232, 0.8);
}

.sb-item.active {
    background: rgba(29, 158, 117, 0.1);
    color: var(--teal-light);
    border-left-color: var(--teal);
}

.sb-icon {
    font-size: 0.85rem;
    width: 20px;
    text-align: center;
}

.sb-badge {
    margin-left: auto;
    background: var(--gold);
    color: #0F2140;
    font-size: 0.58rem;
    padding: 2px 6px;
    border-radius: 10px;
}

/* MAIN */
.main {
    flex: 1;
    overflow-y: auto;
    padding: 1.8rem;
}

/* Responsive */
@media (max-width: 768px) {
    .mobile-toggle {
        display: block;
    }

    .sidebar {
        position: fixed;
        left: 0;
        top: 54px;
        height: calc(100vh - 54px);
        transform: translateX(-100%);
        z-index: 99;
    }

    .sidebar.open {
        transform: translateX(0);
    }

    .main {
        padding: 1rem;
    }

    .topbar {
        padding: 0 1rem;
    }

    .topbar-right {
        gap: 0.3rem;
    }

    .btn-top-site,
    .btn-top-export,
    .btn-top-logout {
        padding: 0.4rem 0.7rem;
        font-size: 0.7rem;
    }
}
</style>
