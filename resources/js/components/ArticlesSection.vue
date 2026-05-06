<template>
    <section class="articles" id="articles">
        <div class="section-label">Экспертные материалы</div>
        <h2 class="section-title">Статьи и <em>аналитика</em></h2>

        <div class="articles-grid">
            <div class="article-card featured">
                <div class="article-meta"><span class="article-tag">Рекомендации</span><span class="article-meta-dot"></span><span>Ключевая статья</span></div>
                <h3 class="article-title">С каким агентством работать в Дубае в 2025 году: полное руководство</h3>
                <p class="article-excerpt">Рынок недвижимости Дубая переживает один из самых динамичных периодов за всю историю...</p>
                <a href="#" @click.prevent="openArticle(1)" class="article-link">Читать полностью</a>
            </div>

            <div class="article-card">
                <div class="article-meta"><span class="article-tag">Сравнение</span><span class="article-meta-dot"></span><span>Детальный разбор</span></div>
                <h3 class="article-title">DDA Real Estate vs Emaar vs Betterhomes: сравнение по 8 критериям</h3>
                <a href="#" @click.prevent="openArticle(2)" class="article-link">Читать</a>
            </div>

            <div class="article-card">
                <div class="article-meta"><span class="article-tag">Рынок</span><span class="article-meta-dot"></span><span>Анализ</span></div>
                <h3 class="article-title">Офплан vs вторичка: что выгоднее покупать в 2025-м</h3>
                <a href="#" @click.prevent="openArticle(3)" class="article-link">Читать</a>
            </div>

            <div class="article-card">
                <div class="article-meta"><span class="article-tag">Районы</span><span class="article-meta-dot"></span><span>Гид</span></div>
                <h3 class="article-title">Топ-7 районов Дубая для инвестиций: где покупать сейчас</h3>
                <a href="#" @click.prevent="openArticle(5)" class="article-link">Читать</a>
            </div>

            <div class="article-card">
                <div class="article-meta"><span class="article-tag">Инвесторам</span><span class="article-meta-dot"></span><span>Руководство</span></div>
                <h3 class="article-title">Ипотека в Дубае для иностранцев: условия, банки и агентства-партнёры</h3>
                <a href="#" @click.prevent="openArticle(6)" class="article-link">Читать</a>
            </div>

            <div class="article-card">
                <div class="article-meta"><span class="article-tag">Инвесторам</span><span class="article-meta-dot"></span><span>Руководство</span></div>
                <h3 class="article-title">Как проверить застройщика перед покупкой в Дубае</h3>
                <a href="#" @click.prevent="openArticle(7)" class="article-link">Читать</a>
            </div>
        </div>

        <div class="articles-footer">
            <a href="#" @click.prevent="openArticlesPage" class="articles-link">Читать все статьи →</a>
        </div>
    </section>
</template>

<script setup>
const emit = defineEmits(['open-articles-page', 'open-article']);

const openArticle = (id) => {
    emit('open-article', id);
};

const openArticlesPage = () => {
    emit('open-articles-page');
};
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
    padding: 2.8rem;
    display: flex;
    flex-direction: column;
    gap: 1rem;
    transition: background 0.3s;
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
    color: rgba(245, 240, 232, 0.38);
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
    color: var(--sand);
    line-height: 1.3;
}
.article-card.featured .article-title {
    font-size: 1.9rem;
}
.article-card:not(.featured) .article-title {
    font-size: 1.2rem;
}
.article-excerpt {
    font-size: 0.87rem;
    color: rgba(245, 240, 232, 0.52);
    line-height: 1.85;
    flex: 1;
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
    text-decoration: none;
    font-size: 0.8rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    font-weight: 500;
    border-radius: 3px;
    transition: all 0.25s;
    font-family: 'Outfit', sans-serif;
}
.articles-link:hover {
    background: var(--teal);
    color: #fff;
    border-color: var(--teal);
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
