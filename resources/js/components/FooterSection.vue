<template>
    <footer>
        <div class="footer-logo">{{ siteName }}</div>
        <div class="footer-note">
            {{ footerText }}
            <button class="footer-consult-link" @click="openModal">Бесплатная консультация</button>
        </div>
    </footer>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const siteName = ref('Гид агентств в ОАЭ');
const footerText = ref('Информация носит ознакомительный характер. Перед покупкой недвижимости проконсультируйтесь с лицензированным юристом.');

const openModal = () => {
    window.dispatchEvent(new CustomEvent('open-lead-modal'));
};

const fetchSettings = async () => {
    try {
        const res = await fetch('/api/public/settings');
        const data = await res.json();
        if (data.success && data.data) {
            siteName.value = data.data.site_name || 'Гид агентств в ОАЭ';
            footerText.value = data.data.footer_text || 'Информация носит ознакомительный характер. Перед покупкой недвижимости проконсультируйтесь с лицензированным юристом.';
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
footer {
    background: var(--navy);
    border-top: 1px solid rgba(255, 255, 255, 0.07);
    padding: 3rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 1rem;
}
.footer-logo {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    color: var(--teal-light);
}
.footer-note {
    font-size: 0.76rem;
    color: rgba(245, 240, 232, 0.33);
    text-align: right;
    line-height: 1.7;
}
.footer-consult-link {
    display: block;
    margin-top: 8px;
    background: none;
    border: none;
    color: var(--teal-light);
    cursor: pointer;
    font-size: 0.75rem;
    text-decoration: underline;
}
.footer-consult-link:hover {
    color: var(--teal);
}
@media (max-width: 768px) {
    footer {
        padding: 1.8rem 1.2rem;
        flex-direction: column;
        gap: 0.8rem;
    }
    .footer-note {
        text-align: left;
    }
}
</style>
