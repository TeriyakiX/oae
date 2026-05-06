<template>
    <div class="articles-page">
        <!-- Topbar -->
        <div class="topbar">
            <button class="back-btn" @click="closeArticlesPage">← Назад</button>
            <span class="topbar-divider">|</span>
            <span class="topbar-title">Гид агентств в ОАЭ</span>
            <span class="topbar-divider">|</span>
            <span class="topbar-breadcrumb">{{ breadcrumb }}</span>
        </div>

        <!-- LIST VIEW -->
        <div v-if="!currentArticle" class="list-view">
            <div class="list-hero">
                <p class="list-hero-label">Экспертные материалы</p>
                <h1 class="list-hero-title">Все статьи и <em>аналитика</em></h1>
                <p class="list-hero-desc">Подробные разборы, сравнения агентств, инвестиционные гиды и рекомендации редакции.</p>
            </div>

            <div class="tabs">
                <button
                    v-for="tab in tabs"
                    :key="tab.value"
                    class="tab-btn"
                    :class="{ active: activeTab === tab.value }"
                    @click="activeTab = tab.value"
                >
                    {{ tab.label }}
                </button>
            </div>

            <div v-if="loading" class="loading">Загрузка...</div>
            <div v-else class="cards-grid">
                <div
                    v-for="article in filteredArticles"
                    :key="article.id"
                    class="article-card-item"
                    @click="openArticle(article.id)"
                >
                    <div class="card-meta">
                        <span class="card-category">{{ article.category }}</span>
                        <span class="card-dot"></span>
                        <span class="card-type">{{ article.type }}</span>
                    </div>
                    <h3 class="card-title">{{ article.title }}</h3>
                    <p class="card-excerpt">{{ truncate(article.excerpt, 150) }}</p>
                    <div class="card-link">Читать →</div>
                </div>
            </div>
        </div>

        <!-- READER VIEW -->
        <div v-else class="reader-view">
            <button class="back-to-list" @click="closeArticle">← Все статьи</button>

            <div class="article-full-wrapper">
                <div class="article-header">
                    <div class="article-meta">
                        <span class="article-tag">{{ currentArticle.category }}</span>
                        <span class="article-meta-dot"></span>
                        <span>{{ currentArticle.type || 'Статья' }}</span>
                    </div>
                    <h2 class="article-title">{{ currentArticle.title }}</h2>
                </div>

                <!-- Контент статьи -->
                <div class="article-full" v-html="currentArticle.content"></div>

                <!-- Блок CTA (как в твоем примере) -->
                <div class="tips-cta">
                    <div class="tips-cta-content">
                        <p class="tips-cta-label">Бесплатная консультация</p>
                        <h3 class="tips-cta-title">Выбрать подходящее <em>агентство</em></h3>
                        <p class="tips-cta-desc">Оставьте имя и телефон — мы изучим ваши задачи и подберём агентство, которое подходит именно вам. Ответим в течение 30 минут.</p>
                    </div>
                    <div class="tips-cta-form">
                        <button class="btn-consult" @click="openModal">
                            Выбрать подходящее агентство
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { fetchArticles, fetchArticle } from '../services/api';

const emit = defineEmits(['close']);

const articles = ref([]);
const loading = ref(true);
const currentArticle = ref(null);
const activeTab = ref('all');
const breadcrumb = ref('Все статьи');

const tabs = [
    { value: 'all', label: 'Все' },
    { value: 'Рекомендации', label: 'Рекомендации' },
    { value: 'Сравнение', label: 'Сравнение' },
    { value: 'Рынок', label: 'Рынок' },
    { value: 'Инвесторам', label: 'Инвесторам' },
    { value: 'Районы', label: 'Районы' },
    { value: 'Переезд / Аренда', label: 'Переезд / Аренда' },
    { value: 'Новостройки', label: 'Новостройки' },
];

const filteredArticles = computed(() => {
    if (activeTab.value === 'all') return articles.value;
    return articles.value.filter(a => a.category === activeTab.value);
});

const truncate = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

const closeArticlesPage = () => {
    emit('close');
    document.body.style.overflow = '';
};

const openArticle = async (id) => {
    loading.value = true;
    try {
        const response = await fetchArticle(id);
        currentArticle.value = response.data;
        const article = articles.value.find(a => a.id === id);
        breadcrumb.value = article?.title?.substring(0, 40) + (article?.title?.length > 40 ? '…' : '') || 'Чтение статьи';
    } catch (error) {
        console.error('Error loading article:', error);
    } finally {
        loading.value = false;
    }
};

const closeArticle = () => {
    currentArticle.value = null;
    breadcrumb.value = 'Все статьи';
};

const openModal = () => {
    window.dispatchEvent(new CustomEvent('open-lead-modal'));
};

onMounted(async () => {
    try {
        const response = await fetchArticles();
        articles.value = response.data;
    } catch (error) {
        console.error('Error loading articles:', error);
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.articles-page {
    position: fixed;
    inset: 0;
    z-index: 500;
    background: var(--sand, #F5F0E8);
    overflow-y: auto;
}

/* Topbar */
.topbar {
    background: var(--navy, #0F2140);
    padding: 0.9rem 3rem;
    display: flex;
    align-items: center;
    gap: 1.2rem;
    position: sticky;
    top: 0;
    z-index: 10;
    border-bottom: 1px solid rgba(255, 255, 255, 0.07);
}
.back-btn {
    background: none;
    border: none;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(245, 240, 232, 0.55);
    cursor: pointer;
    font-family: 'Outfit', sans-serif;
    transition: color 0.2s;
}
.back-btn:hover {
    color: var(--teal-light, #5DCAA5);
}
.topbar-divider {
    color: rgba(255, 255, 255, 0.12);
}
.topbar-title {
    font-family: 'Playfair Display', serif;
    font-size: 0.95rem;
    color: var(--teal-light, #5DCAA5);
}
.topbar-breadcrumb {
    font-size: 0.75rem;
    letter-spacing: 0.08em;
    color: rgba(245, 240, 232, 0.35);
    font-family: 'Outfit', sans-serif;
}

/* List Hero */
.list-hero {
    background: var(--navy, #0F2140);
    padding: 4rem 3rem 3rem;
}
.list-hero-label {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--teal-light, #5DCAA5);
    margin-bottom: 0.9rem;
    font-family: 'Outfit', sans-serif;
}
.list-hero-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(1.8rem, 4vw, 2.8rem);
    font-weight: 400;
    color: var(--sand, #F5F0E8);
    line-height: 1.15;
    margin-bottom: 0.8rem;
}
.list-hero-title em {
    font-style: italic;
    color: var(--teal-light, #5DCAA5);
}
.list-hero-desc {
    font-size: 0.9rem;
    color: rgba(245, 240, 232, 0.5);
    font-family: 'Outfit', sans-serif;
    line-height: 1.8;
    max-width: 560px;
}

/* Tabs */
.tabs {
    background: var(--navy-2, #162B52);
    padding: 0 3rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.07);
    display: flex;
    gap: 0;
    overflow-x: auto;
}
.tab-btn {
    padding: 0.9rem 1.3rem;
    background: none;
    border: none;
    border-bottom: 2px solid transparent;
    color: rgba(245, 240, 232, 0.4);
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    cursor: pointer;
    font-family: 'Outfit', sans-serif;
    white-space: nowrap;
    transition: all 0.25s;
}
.tab-btn.active {
    border-bottom-color: var(--teal, #1D9E75);
    color: var(--teal-light, #5DCAA5);
}
.tab-btn:hover {
    color: var(--teal-light, #5DCAA5);
}

/* Cards Grid */
.cards-grid {
    padding: 2rem 3rem;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1.5rem;
}
.article-card-item {
    background: var(--cream, #FDFAF5);
    border: 1px solid var(--border, rgba(15, 33, 64, 0.1));
    border-radius: 4px;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    gap: 0.9rem;
    cursor: pointer;
    transition: all 0.25s;
}
.article-card-item:hover {
    box-shadow: 0 8px 30px rgba(15, 33, 64, 0.1);
    transform: translateY(-2px);
}
.card-meta {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    font-size: 0.68rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    font-family: 'Outfit', sans-serif;
}
.card-category {
    color: var(--teal, #1D9E75);
    font-weight: 500;
}
.card-dot {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: var(--teal, #1D9E75);
    display: inline-block;
}
.card-type {
    color: var(--text-dim, #8899AA);
}
.card-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    font-weight: 400;
    color: var(--navy, #0F2140);
    line-height: 1.3;
}
.card-excerpt {
    font-size: 0.83rem;
    color: var(--text-muted, #4A5568);
    line-height: 1.8;
    font-family: 'Outfit', sans-serif;
    flex: 1;
}
.card-link {
    font-size: 0.72rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--teal, #1D9E75);
    font-weight: 500;
    font-family: 'Outfit', sans-serif;
}

/* READER VIEW */
.reader-view {
    padding: 2rem 3rem 3rem;
    width: 100%;
}
.back-to-list {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 1.5rem;
    background: none;
    border: none;
    cursor: pointer;
    font-size: 0.75rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--teal, #1D9E75);
    font-family: 'Outfit', sans-serif;
    font-weight: 500;
    transition: gap 0.2s;
}
.back-to-list:hover {
    gap: 0.8rem;
}
.article-full-wrapper {
    background: var(--cream, #FDFAF5);
    border: 1px solid var(--border, rgba(15, 33, 64, 0.1));
    border-radius: 4px;
    overflow: hidden;
}
.article-header {
    padding: 2.5rem 3rem 1.5rem;
    border-bottom: 1px solid var(--border, rgba(15, 33, 64, 0.1));
}
.article-meta {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    font-size: 0.68rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-dim, #8899AA);
    font-family: 'Outfit', sans-serif;
    margin-bottom: 1.2rem;
}
.article-tag {
    background: var(--teal, #1D9E75);
    color: #fff;
    padding: 0.2rem 0.7rem;
    border-radius: 2px;
    font-weight: 500;
}
.article-meta-dot {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: var(--teal, #1D9E75);
}
.article-title {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 400;
    color: var(--navy, #0F2140);
    line-height: 1.2;
    margin: 0;
}

/* ========== СТИЛИ ДЛЯ КОНТЕНТА СТАТЬИ ========== */
.article-full {
    padding: 2rem 3rem;
    background: var(--cream, #FDFAF5);
}

.article-full :deep(p) {
    font-size: 1rem;
    color: var(--text-muted, #4A5568);
    line-height: 1.85;
    margin-bottom: 1.2rem;
}
.article-full :deep(strong) {
    font-weight: 600;
    color: var(--navy, #0F2140);
}
.article-full :deep(em) {
    font-style: italic;
}
.article-full :deep(a) {
    color: var(--teal, #1D9E75);
    text-decoration: none;
}
.article-full :deep(a:hover) {
    text-decoration: underline;
}
.article-full :deep(h2) {
    font-family: 'Playfair Display', serif;
    font-size: 1.8rem;
    font-weight: 400;
    color: var(--navy, #0F2140);
    margin: 2rem 0 1rem;
    line-height: 1.2;
}
.article-full :deep(h3) {
    font-family: 'Playfair Display', serif;
    font-size: 1.35rem;
    font-weight: 700;
    color: var(--teal-dim, #0F6E56);
    margin: 1.8rem 0 0.8rem;
}
.article-full :deep(h4) {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 600;
    color: var(--navy, #0F2140);
    margin: 1.2rem 0 0.6rem;
}
.article-full :deep(ul),
.article-full :deep(ol) {
    margin: 1rem 0 1rem 1.8rem;
    color: var(--text-muted, #4A5568);
    line-height: 1.85;
}
.article-full :deep(li) {
    margin-bottom: 0.4rem;
}
.article-full :deep(img) {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
    margin: 1.5rem 0;
    box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
}
.article-full :deep(.highlight) {
    border-left: 3px solid var(--teal, #1D9E75);
    padding: 1.2rem 2rem;
    margin: 2rem 0;
    background: var(--sand, #F5F0E8);
    border-radius: 0 6px 6px 0;
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-style: italic;
    color: var(--navy, #0F2140);
    line-height: 1.7;
}
.article-full :deep(.rec-table) {
    width: 100%;
    border-collapse: collapse;
    margin: 1.8rem 0;
    font-size: 0.9rem;
    background: var(--cream, #FDFAF5);
    border-radius: 6px;
    overflow: hidden;
}
.article-full :deep(.rec-table th) {
    text-align: left;
    font-size: 0.7rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-dim, #8899AA);
    padding: 1rem 1rem;
    border-bottom: 1px solid var(--border, rgba(15, 33, 64, 0.1));
    background: var(--sand, #F5F0E8);
    font-weight: 600;
}
.article-full :deep(.rec-table td) {
    padding: 1rem;
    border-bottom: 1px solid var(--border, rgba(15, 33, 64, 0.05));
    color: var(--text-muted, #4A5568);
    vertical-align: top;
}
.article-full :deep(.rec-table tr:last-child td) {
    border-bottom: none;
}
.article-full :deep(.rec-table .name-col) {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    color: var(--navy, #0F2140);
    font-weight: 500;
}
.article-full :deep(.star) {
    color: var(--gold, #C9A84C);
    letter-spacing: 1px;
}
.article-full :deep(.rec-box) {
    background: var(--navy, #0F2140);
    border-radius: 6px;
    padding: 2.5rem;
    margin: 2.5rem 0;
}
.article-full :deep(.rec-box-label) {
    display: inline-block;
    font-size: 0.68rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--teal-light, #5DCAA5);
    border: 1px solid rgba(93, 202, 165, 0.3);
    padding: 0.3rem 0.9rem;
    border-radius: 2px;
    margin-bottom: 1.2rem;
}
.article-full :deep(.rec-box h3) {
    font-family: 'Playfair Display', serif;
    font-size: 1.5rem;
    font-weight: 400;
    color: var(--sand, #F5F0E8);
    margin: 0 0 1rem;
}
.article-full :deep(.rec-box p) {
    font-size: 0.92rem;
    color: rgba(245, 240, 232, 0.7);
    line-height: 1.85;
    margin-bottom: 1rem;
}
.article-full :deep(.rec-box strong) {
    color: var(--teal-light, #5DCAA5);
    font-weight: 600;
}
.article-full :deep(.rec-items) {
    display: flex;
    flex-wrap: wrap;
    gap: 0.8rem;
    margin-top: 1.5rem;
}
.article-full :deep(.rec-item) {
    padding: 0.6rem 1.2rem;
    border: 1px solid rgba(93, 202, 165, 0.25);
    border-radius: 30px;
    font-size: 0.85rem;
    color: var(--teal-light, #5DCAA5);
    display: flex;
    align-items: center;
    gap: 0.6rem;
    background: rgba(29, 158, 117, 0.08);
}
.article-full :deep(.rec-item .num) {
    font-family: 'Playfair Display', serif;
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--teal-light, #5DCAA5);
}

/* ========== БЛОК CTA (как в твоем примере) ========== */
.tips-cta {
    background: var(--navy, #0F2140);
    border-radius: 8px;
    padding: 2.5rem 3rem;
    margin: 2rem 3rem 3rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 2rem;
    flex-wrap: wrap;
}
.tips-cta-content {
    flex: 1;
    min-width: 280px;
}
.tips-cta-label {
    font-size: 0.7rem;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--teal-light, #5DCAA5);
    margin-bottom: 0.8rem;
}
.tips-cta-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    font-weight: 400;
    color: var(--sand, #F5F0E8);
    margin-bottom: 1rem;
}
.tips-cta-title em {
    font-style: italic;
    color: var(--teal-light, #5DCAA5);
}
.tips-cta-desc {
    font-size: 0.88rem;
    color: rgba(245, 240, 232, 0.55);
    line-height: 1.7;
}
.tips-cta-form {
    flex-shrink: 0;
}
.btn-consult {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.95rem 2.4rem;
    border-radius: 3px;
    cursor: pointer;
    background: linear-gradient(135deg, #C9A84C, #E8C96A);
    border: none;
    color: #0F2140;
    font-family: 'Outfit', sans-serif;
    font-size: 0.82rem;
    font-weight: 500;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    box-shadow: 0 4px 20px rgba(201, 168, 76, 0.35);
    transition: box-shadow 0.25s, transform 0.2s, filter 0.25s;
}
.btn-consult:hover {
    box-shadow: 0 6px 28px rgba(201, 168, 76, 0.55);
    transform: translateY(-1px);
    filter: brightness(1.08);
}

.loading {
    text-align: center;
    padding: 60px;
    color: var(--navy, #0F2140);
    font-size: 18px;
}

/* Медиа-запросы */
@media (max-width: 768px) {
    .topbar {
        padding: 0.9rem 1.2rem;
    }
    .list-hero {
        padding: 3rem 1.2rem;
    }
    .tabs {
        padding: 0 1.2rem;
    }
    .cards-grid {
        padding: 1.5rem 1.2rem;
        grid-template-columns: 1fr;
    }
    .reader-view {
        padding: 1rem;
    }
    .article-header {
        padding: 1.5rem;
    }
    .article-title {
        font-size: 1.5rem;
    }
    .article-full {
        padding: 1.5rem;
    }
    .tips-cta {
        margin: 1.5rem;
        padding: 1.5rem;
        flex-direction: column;
        text-align: center;
    }
    .tips-cta-content {
        text-align: center;
    }
    .btn-consult {
        width: 100%;
        justify-content: center;
        padding: 0.85rem 1.5rem;
        font-size: 0.75rem;
    }
    .article-full :deep(h2) {
        font-size: 1.4rem;
    }
    .article-full :deep(.rec-table) {
        display: block;
        overflow-x: auto;
        font-size: 0.8rem;
    }
    .article-full :deep(.rec-box) {
        padding: 1.2rem;
    }
    .article-full :deep(.rec-items) {
        gap: 0.5rem;
    }
    .article-full :deep(.rec-item) {
        padding: 0.4rem 0.8rem;
        font-size: 0.75rem;
    }
}
</style>
