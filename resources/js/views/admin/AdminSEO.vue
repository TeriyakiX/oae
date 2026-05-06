<template>
    <div>
        <div class="ph"><h1>SEO настройки</h1><p>Метатеги и оптимизация для поисковых систем</p></div>

        <div class="s-section">
            <h3>Главная страница</h3>
            <div class="fg">
                <label>Meta Title (заголовок)</label>
                <input v-model="form.seo_title" type="text" placeholder="Заголовок страницы">
                <div class="char-counter">Рекомендуемая длина: 50-60 символов. Сейчас: {{ form.seo_title?.length || 0 }}</div>
            </div>
            <div class="fg">
                <label>Meta Description</label>
                <textarea v-model="form.seo_description" rows="3" placeholder="Описание страницы"></textarea>
                <div class="char-counter">Рекомендуемая длина: 120-160 символов. Сейчас: {{ form.seo_description?.length || 0 }}</div>
            </div>
            <div class="fg">
                <label>Meta Keywords</label>
                <input v-model="form.seo_keywords" type="text" placeholder="Ключевые слова через запятую">
                <div class="char-counter">Ключевые слова: {{ form.seo_keywords?.split(',').length || 0 }}</div>
            </div>
        </div>

        <div class="s-section">
            <h3>Open Graph (соцсети)</h3>
            <div class="fg">
                <label>OG Title</label>
                <input v-model="form.og_title" type="text" placeholder="Заголовок для соцсетей">
            </div>
            <div class="fg">
                <label>OG Description</label>
                <textarea v-model="form.og_description" rows="3" placeholder="Описание для соцсетей"></textarea>
            </div>
        </div>

        <div class="preview-card">
            <h3>Предпросмотр в поиске</h3>
            <div class="preview-title">{{ form.seo_title || 'Заголовок страницы' }}</div>
            <div class="preview-url">{{ siteUrl }}/</div>
            <div class="preview-desc">{{ truncate(form.seo_description, 160) || 'Описание страницы появится здесь...' }}</div>
        </div>

        <div v-if="message" :class="['message', messageType]">{{ message }}</div>

        <div class="actions">
            <button class="btn-teal" @click="saveSEO" :disabled="saving">{{ saving ? 'Сохранение...' : '💾 Сохранить SEO настройки' }}</button>
            <button class="btn-outline" @click="fetchSEO">⟳ Сбросить</button>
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

const siteUrl = window.location.origin;

const form = ref({
    seo_title: '',
    seo_description: '',
    seo_keywords: '',
    og_title: '',
    og_description: ''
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

const truncate = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

const fetchSEO = async () => {
    try {
        const res = await fetch('/api/admin/settings', { headers: getHeaders() });
        const data = await res.json();
        if (data.success && data.data) {
            // Преобразуем группированные данные в плоский объект
            const flatSettings = {};
            Object.values(data.data).forEach(group => {
                group.forEach(item => {
                    flatSettings[item.key] = item.value;
                });
            });

            form.value = {
                seo_title: flatSettings.seo_title || '',
                seo_description: flatSettings.seo_description || '',
                seo_keywords: flatSettings.seo_keywords || '',
                og_title: flatSettings.og_title || flatSettings.seo_title || '',
                og_description: flatSettings.og_description || flatSettings.seo_description || ''
            };
        }
    } catch (error) {
        console.error('Fetch error:', error);
        showMessage('Ошибка загрузки SEO настроек', 'error');
    }
};

const saveSEO = async () => {
    saving.value = true;
    try {
        const res = await fetch('/api/admin/settings', {
            method: 'PUT',
            headers: getHeaders(),
            body: JSON.stringify({
                settings: {
                    seo_title: form.value.seo_title,
                    seo_description: form.value.seo_description,
                    seo_keywords: form.value.seo_keywords,
                    og_title: form.value.og_title,
                    og_description: form.value.og_description
                }
            })
        });
        const data = await res.json();
        if (data.success) {
            showMessage('SEO настройки сохранены ✓', 'success');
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

onMounted(fetchSEO);
</script>

<style scoped>
.ph { margin-bottom: 1.8rem; }
.ph h1 { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: var(--navy); }
.ph p { font-size: 0.83rem; color: var(--muted); margin-top: 0.25rem; }

.s-section {
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 1.5rem;
}

.s-section h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--navy);
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 1px solid var(--border);
}

.fg {
    display: flex;
    flex-direction: column;
    gap: 0.35rem;
    margin-bottom: 1rem;
}

.fg:last-child {
    margin-bottom: 0;
}

label {
    font-size: 0.7rem;
    text-transform: uppercase;
    color: var(--dim);
    font-weight: 500;
    letter-spacing: 0.5px;
}

input, textarea {
    padding: 0.6rem 0.85rem;
    border: 1px solid var(--border);
    border-radius: 8px;
    font-size: 0.85rem;
    width: 100%;
    background: var(--sand);
    outline: none;
    transition: border-color 0.2s;
}

input:focus, textarea:focus {
    border-color: var(--teal);
    background: var(--cream);
}

textarea {
    resize: vertical;
    font-family: 'Outfit', sans-serif;
}

.char-counter {
    font-size: 0.7rem;
    color: var(--dim);
    margin-top: 0.2rem;
}

.preview-card {
    background: var(--sand);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 1rem;
    margin-bottom: 1.5rem;
}

.preview-card h3 {
    font-size: 0.8rem;
    font-weight: 500;
    color: var(--dim);
    margin-bottom: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.preview-title {
    color: #1a0dab;
    font-size: 1.1rem;
    font-weight: 500;
    margin-bottom: 0.2rem;
    cursor: pointer;
}

.preview-url {
    color: #006621;
    font-size: 0.75rem;
    margin-bottom: 0.3rem;
}

.preview-desc {
    color: #545454;
    font-size: 0.8rem;
    line-height: 1.4;
}

.actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btn-teal {
    background: var(--teal);
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.85rem;
    font-weight: 500;
    transition: background 0.2s;
}

.btn-teal:hover:not(:disabled) {
    background: var(--teal-dim);
}

.btn-teal:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.btn-outline {
    background: transparent;
    color: var(--muted);
    border: 1px solid var(--border2);
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    cursor: pointer;
    font-size: 0.85rem;
    transition: all 0.2s;
}

.btn-outline:hover {
    background: var(--sand);
}

.message {
    padding: 0.75rem;
    border-radius: 8px;
    margin-bottom: 1rem;
    text-align: center;
}

.message.success {
    background: rgba(29, 158, 117, 0.1);
    color: var(--teal);
}

.message.error {
    background: rgba(220, 53, 69, 0.1);
    color: var(--red);
}

@media (max-width: 768px) {
    .actions {
        flex-direction: column;
    }

    .btn-teal, .btn-outline {
        width: 100%;
        text-align: center;
    }
}
</style>
