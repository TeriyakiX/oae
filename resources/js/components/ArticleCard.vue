<template>
    <div class="article-card" :class="{ featured: article.type === 'Ключевая статья' }" @click="$emit('click', article)">
        <div class="article-meta">
            <span class="article-tag">{{ article.category }}</span>
            <span class="article-meta-dot"></span>
            <span>{{ article.type }}</span>
        </div>
        <h3 class="article-title">{{ article.title }}</h3>
        <p v-if="article.excerpt" class="article-excerpt">{{ truncate(article.excerpt, 120) }}</p>
        <div class="article-link">
            Читать полностью <span>→</span>
        </div>
    </div>
</template>

<script setup>
const props = defineProps({
    article: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(['click']);

const truncate = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};
</script>

<style scoped>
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
    font-size: 1.5rem;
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
.article-link span {
    transition: transform 0.2s;
}
.article-link:hover span {
    transform: translateX(4px);
}
</style>
