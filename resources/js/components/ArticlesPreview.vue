<template>
    <section class="articles" id="articles">
        <div class="section-label">Экспертные материалы</div>
        <h2 class="section-title">Статьи и <em>аналитика</em></h2>

        <div v-if="loading" class="loading">Загрузка статей...</div>
        <div v-else class="articles-grid">
            <!-- Featured статья (первая) -->
            <div
                v-if="articles[0]"
                class="article-card featured"
                @click="openArticle(articles[0].id)"
            >
                <div class="article-meta">
                    <span class="article-tag">{{ articles[0].category }}</span>
                    <span class="article-meta-dot"></span>
                    <span>{{ articles[0].type }}</span>
                </div>
                <h3 class="article-title">{{ articles[0].title }}</h3>
                <p class="article-excerpt">{{ truncate(articles[0].excerpt, 120) }}</p>
                <div class="article-link">
                    Читать полностью →
                </div>
            </div>

            <!-- Остальные статьи -->
            <div
                v-for="article in articles.slice(1)"
                :key="article.id"
                class="article-card"
                @click="openArticle(article.id)"
            >
                <div class="article-meta">
                    <span class="article-tag">{{ article.category }}</span>
                    <span class="article-meta-dot"></span>
                    <span>{{ article.type }}</span>
                </div>
                <h3 class="article-title">{{ article.title }}</h3>
                <div class="article-link">
                    Читать полностью →
                </div>
            </div>
        </div>

        <div class="articles-footer">
            <button @click="openArticlesPage" class="articles-link">
                Читать все статьи →
            </button>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const emit = defineEmits(['open-article', 'open-all']);

const articles = ref([]);
const loading = ref(true);

const truncate = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};

const openArticle = (id) => {
    emit('open-article', id);
};

const openArticlesPage = () => {
    emit('open-all');
};

onMounted(async () => {
    try {
        const response = await fetch('/api/public/articles?is_published=1');
        const data = await response.json();
        articles.value = data.data || [];
    } catch (error) {
        console.error('Error:', error);
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.articles {
    background: var(--navy);
    padding: 6rem 3rem;
}
.section-label {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--teal-light);
    margin-bottom: 0.9rem;
}
.section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 400;
    line-height: 1.15;
    margin-bottom: 1.4rem;
    color: var(--sand);
}
.section-title em {
    font-style: italic;
    color: var(--teal-light);
}
.articles-grid {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 1px;
    background: rgba(255, 255, 255, 0.07);
    margin-top: 3.5rem;
    border: 1px solid rgba(255, 255, 255, 0.07);
    border-radius: 4px;
    overflow: hidden;
}
.article-card {
    background: var(--navy-2);
    padding: 2rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    transition: background 0.3s;
    cursor: pointer;
}
.article-card.featured {
    grid-row: span 2;
}
.article-card:hover {
    background: var(--navy-3);
}
.article-meta {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-size: 0.7rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: rgba(245, 240, 232, 0.6);  /* 👈 светлый текст */
}
.article-meta-dot {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: var(--teal-light);
    flex-shrink: 0;
}
.article-tag {
    color: var(--teal-light);
}
.article-title {
    font-family: 'Playfair Display', serif;
    font-weight: 400;
    color: var(--sand);  /* 👈 белый/светлый цвет */
    line-height: 1.3;
}
.article-card.featured .article-title {
    font-size: 1.5rem;
}
.article-card:not(.featured) .article-title {
    font-size: 1.2rem;
}
.article-excerpt {
    font-size: 0.87rem;
    color: rgba(245, 240, 232, 0.7);  /* 👈 светлый цвет с прозрачностью */
    line-height: 1.85;
}
.article-card:not(.featured) .article-excerpt {
    display: none;
}
.article-link {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    font-size: 0.75rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--teal-light);
    text-decoration: none;
    font-weight: 500;
    transition: gap 0.2s;
}
.article-link:hover {
    gap: 0.9rem;
}
.article-link::after {
    content: '→';
}
.articles-footer {
    text-align: center;
    margin-top: 2.5rem;
}
.articles-link {
    display: inline-flex;
    align-items: center;
    gap: 0.7rem;
    padding: 0.9rem 2.4rem;
    border: 1px solid rgba(93, 202, 165, 0.4);
    color: var(--teal-light);
    background: transparent;
    text-decoration: none;
    font-size: 0.8rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    font-weight: 500;
    border-radius: 3px;
    transition: all 0.25s;
    font-family: 'Outfit', sans-serif;
    cursor: pointer;
}
.articles-link:hover {
    background: var(--teal);
    color: #fff;
    border-color: var(--teal);
}
.loading {
    text-align: center;
    padding: 60px;
    color: var(--sand);
    font-size: 18px;
}
@media (max-width: 768px) {
    .articles {
        padding: 3rem 1.2rem;
    }
    .articles-grid {
        grid-template-columns: 1fr;
    }
    .article-card.featured {
        grid-row: auto;
    }
    .article-card {
        padding: 1.6rem;
    }
    .article-card.featured .article-title {
        font-size: 1.5rem;
    }
}
</style>
