<template>
    <nav>
        <a class="nav-logo" href="#">{{ siteName || 'Гид агентств' }} <span></span></a>
        <ul class="nav-links">
            <li><a href="#agencies">Агентства</a></li>
            <li><a href="#articles">Статьи</a></li>
            <li><a href="#recommendations">Рекомендации</a></li>
            <li><a href="#tips">Советы</a></li>
        </ul>
        <button class="nav-hamburger" @click="toggleMenu" aria-label="Меню">
            <span></span><span></span><span></span>
        </button>
    </nav>
    <div class="nav-mobile-menu" :class="{ open: mobileOpen }">
        <a href="#agencies" @click="closeMenu">Агентства</a>
        <a href="#articles" @click="closeMenu">Статьи</a>
        <a href="#recommendations" @click="closeMenu">Рекомендации</a>
        <a href="#tips" @click="closeMenu">Советы</a>
        <a href="#" @click="openLeadModal" style="color:var(--teal);font-weight:500;">Подобрать агентство</a>
    </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const mobileOpen = ref(false);
const siteName = ref('Гид агентств');

const toggleMenu = () => {
    mobileOpen.value = !mobileOpen.value;
};

const closeMenu = () => {
    mobileOpen.value = false;
};

const openLeadModal = () => {
    closeMenu();
    window.dispatchEvent(new CustomEvent('open-lead-modal'));
};

const fetchSettings = async () => {
    try {
        const res = await fetch('/api/public/settings');
        const data = await res.json();
        if (data.success && data.data) {
            siteName.value = data.data.site_name || 'Гид агентств';
        }
    } catch (error) {
        console.error('Error fetching settings:', error);
    }
};

onMounted(() => {
    fetchSettings();
});
</script>

<style scoped>
/* стили без изменений */
</style>

<style scoped>
nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 1.2rem 3rem;
    background: rgba(253, 250, 245, 0.95);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--border);
}
.nav-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    font-weight: 400;
    color: var(--navy);
    text-decoration: none;
}
.nav-hamburger {
    display: none;
}
.nav-links {
    display: flex;
    gap: 2.2rem;
    list-style: none;
}
.nav-links a {
    font-size: 0.78rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.25s;
}
.nav-links a:hover {
    color: var(--teal);
}
.nav-mobile-menu {
    position: fixed;
    top: 56px;
    left: 0;
    right: 0;
    background: var(--cream);
    border-bottom: 1px solid var(--border);
    padding: 1rem 1.2rem 1.5rem;
    display: none;
    flex-direction: column;
    z-index: 99;
    box-shadow: 0 8px 24px rgba(15, 33, 64, 0.12);
}
.nav-mobile-menu.open {
    display: flex;
}
.nav-mobile-menu a {
    font-size: 0.9rem;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    color: var(--navy);
    text-decoration: none;
    padding: 0.8rem 0;
    border-bottom: 1px solid var(--border);
    font-family: 'Outfit', sans-serif;
    font-weight: 400;
}
.nav-mobile-menu a:last-child {
    border-bottom: none;
}
@media (max-width: 768px) {
    nav {
        padding: 0.9rem 1.2rem;
    }
    .nav-links {
        display: none;
    }
    .nav-hamburger {
        display: flex;
        flex-direction: column;
        gap: 5px;
        background: none;
        border: none;
        padding: 4px;
        cursor: pointer;
    }
    .nav-hamburger span {
        display: block;
        width: 22px;
        height: 2px;
        background: var(--navy);
        border-radius: 2px;
    }
}
</style>
