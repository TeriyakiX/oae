<template>
    <div>
        <div class="ph"><h1>Настройки сайта</h1><p>Основная информация и Hero-блок</p></div>

        <div class="s-section"><h3>Основная информация</h3>
            <div class="fg-row">
                <div class="fg"><label>Название сайта</label><input v-model="settings.site_name" placeholder="Гид агентств в ОАЭ"></div>
            </div>
            <div class="fg"><label>Описание Hero</label><textarea v-model="settings.hero_description" rows="3" placeholder="Описание для hero-блока..."></textarea></div>
        </div>

        <div class="s-section"><h3>Статистика</h3>
            <div class="fg-row">
                <div class="fg"><label>Счётчик агентств</label><input v-model="settings.stats_agencies" placeholder="50+"></div>
                <div class="fg"><label>Подпись агентств</label><input v-model="settings.stats_agencies_label" placeholder="Агентств в рейтинге"></div>
            </div>
            <div class="fg-row">
                <div class="fg"><label>Счётчик статей</label><input v-model="settings.stats_articles" placeholder="12+"></div>
                <div class="fg"><label>Подпись статей</label><input v-model="settings.stats_articles_label" placeholder="Экспертных статей"></div>
            </div>
            <div class="fg-row">
                <div class="fg"><label>Год (статистика)</label><input v-model="settings.stats_year" placeholder="2026"></div>
                <div class="fg"><label>Подпись к году</label><input v-model="settings.stats_year_label" placeholder="Актуальные данные"></div>
            </div>
        </div>

        <div class="s-section"><h3>Контакты</h3>
            <div class="fg-row">
                <div class="fg"><label>Email для заявок</label><input v-model="settings.admin_email" placeholder="admin@example.com"></div>
                <div class="fg"><label>Телефон</label><input v-model="settings.contact_phone" placeholder="+971 800 332"></div>
            </div>
            <div class="fg"><label>Email (контактный)</label><input v-model="settings.contact_email" placeholder="info@example.com"></div>
            <div class="fg"><label>Адрес</label><input v-model="settings.contact_address" placeholder="Dubai, UAE"></div>
        </div>

        <div class="s-section"><h3>SEO</h3>
            <div class="fg"><label>SEO Title</label><input v-model="settings.seo_title" placeholder="Заголовок для поисковиков"></div>
            <div class="fg"><label>SEO Description</label><textarea v-model="settings.seo_description" rows="2" placeholder="Описание для поисковиков"></textarea></div>
            <div class="fg"><label>SEO Keywords</label><input v-model="settings.seo_keywords" placeholder="Ключевые слова через запятую"></div>
        </div>

        <div v-if="message" :class="['message', messageType]">{{ message }}</div>
        <button class="btn-teal" @click="saveSettings" :disabled="saving">{{ saving ? 'Сохранение...' : '💾 Сохранить настройки' }}</button>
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

const settings = ref({
    site_name: '',
    rating_year: '',
    hero_description: '',
    stats_agencies: '',
    stats_agencies_label: '',
    stats_articles: '',
    stats_articles_label: '',
    stats_year: '',
    stats_year_label: '',
    admin_email: '',
    contact_phone: '',
    contact_email: '',
    contact_address: '',
    seo_title: '',
    seo_description: '',
    seo_keywords: ''
});

const saving = ref(false);
const message = ref('');
const messageType = ref('');

const showMessage = (text, type = 'success') => {
    message.value = text;
    messageType.value = type;
    setTimeout(() => {
        message.value = '';
    }, 3000);
};

const fetchSettings = async () => {
    try {
        const res = await fetch('/api/admin/settings', { headers: getHeaders() });
        const data = await res.json();
        if (data.success) {
            const flatSettings = {};
            if (data.data) {
                Object.values(data.data).forEach(group => {
                    group.forEach(item => {
                        flatSettings[item.key] = item.value;
                    });
                });
            }
            settings.value = {
                site_name: flatSettings.site_name || '',
                rating_year: flatSettings.rating_year || '',
                hero_description: flatSettings.hero_description || '',
                stats_agencies: flatSettings.stats_agencies || '',
                stats_agencies_label: flatSettings.stats_agencies_label || 'Агентств в рейтинге',
                stats_articles: flatSettings.stats_articles || '',
                stats_articles_label: flatSettings.stats_articles_label || 'Экспертных статей',
                stats_year: flatSettings.stats_year || '',
                stats_year_label: flatSettings.stats_year_label || 'Актуальные данные',
                admin_email: flatSettings.admin_email || '',
                contact_phone: flatSettings.contact_phone || '',
                contact_email: flatSettings.contact_email || '',
                contact_address: flatSettings.contact_address || '',
                seo_title: flatSettings.seo_title || '',
                seo_description: flatSettings.seo_description || '',
                seo_keywords: flatSettings.seo_keywords || ''
            };
        }
    } catch (error) {
        console.error('Fetch error:', error);
        showMessage('Ошибка загрузки настроек', 'error');
    }
};

const saveSettings = async () => {
    saving.value = true;
    try {
        const res = await fetch('/api/admin/settings', {
            method: 'PUT',
            headers: getHeaders(),
            body: JSON.stringify({ settings: settings.value })
        });
        const data = await res.json();
        if (data.success) {
            showMessage('Настройки сохранены ✓', 'success');
        } else {
            showMessage(data.message || 'Ошибка сохранения', 'error');
        }
    } catch (error) {
        console.error('Save error:', error);
        showMessage('Ошибка соединения', 'error');
    } finally {
        saving.value = false;
    }
};

onMounted(fetchSettings);
</script>

<style scoped>
.ph { margin-bottom: 1.8rem; }
.ph h1 { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: var(--navy); }
.s-section { background: var(--cream); border: 1px solid var(--border); border-radius: 4px; padding: 1.4rem; margin-bottom: 1.2rem; }
.s-section h3 { font-family: 'Playfair Display', serif; font-size: 1rem; font-weight: 700; color: var(--navy); margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border); }
.fg { display: flex; flex-direction: column; gap: 0.35rem; margin-bottom: 0.8rem; }
.fg-row { display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; margin-bottom: 0.8rem; }
label { font-size: 0.65rem; text-transform: uppercase; color: var(--dim); font-weight: 500; }
input, textarea { padding: 0.58rem 0.85rem; border: 1px solid var(--border); border-radius: 6px; font-size: 0.85rem; width: 100%; background: var(--sand); outline: none; transition: border-color 0.2s; }
input:focus, textarea:focus { border-color: var(--teal); background: var(--cream); }
.btn-teal { background: var(--teal); color: white; border: none; padding: 0.58rem 1rem; border-radius: 6px; cursor: pointer; margin-top: 1rem; font-size: 0.85rem; font-weight: 500; }
.btn-teal:disabled { opacity: 0.6; cursor: not-allowed; }
.message { padding: 0.75rem; border-radius: 6px; margin-bottom: 1rem; text-align: center; }
.message.success { background: rgba(29,158,117,0.1); color: var(--teal); }
.message.error { background: rgba(220,53,69,0.1); color: var(--red); }
@media (max-width: 768px) { .fg-row { grid-template-columns: 1fr; } }
</style>
