<template>
    <section class="hero">
        <div class="hero-bg"></div>
        <div class="hero-dots"></div>
        <div class="hero-photo"></div>
        <div class="hero-content">
            <p class="hero-eyebrow">{{ settings.hero_eyebrow || 'Независимый гид по рынку недвижимости' }}</p>
            <h1 v-html="formatTitle(settings.hero_title || 'Недвижимость<br>Дубая — экспертный<br>обзор агентств')"></h1>
            <p class="hero-desc">{{ settings.hero_description || 'Полное руководство по ведущим агентствам недвижимости Дубая: рейтинги, отзывы, рекомендации и советы для покупателей и инвесторов.' }}</p>
            <div class="hero-buttons">
                <a href="#agencies" class="hero-cta">{{ settings.hero_btn_text || 'Смотреть рейтинг агентств' }}</a>
                <button class="hero-btn-gold" @click="openModal">{{ settings.hero_btn_gold || 'Подобрать агентство' }}</button>
            </div>
        </div>
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num">{{ settings.stats_agencies || '50+' }}</div>
                <div class="hero-stat-label">{{ settings.stats_agencies_label || 'Агентств в рейтинге' }}</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">{{ settings.stats_year || '2026' }}</div>
                <div class="hero-stat-label">{{ settings.stats_year_label || 'Актуальные данные' }}</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">{{ settings.stats_articles || '12+' }}</div>
                <div class="hero-stat-label">{{ settings.stats_articles_label || 'Экспертных статей' }}</div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, onMounted } from 'vue';

const settings = ref({});

const openModal = () => {
    window.dispatchEvent(new CustomEvent('open-lead-modal'));
};

const formatTitle = (text) => {
    if (!text) return '';
    return text.replace(/Дубая/g, '<span class="dubai">Дубая</span>');
};

const fetchSettings = async () => {
    try {
        const res = await fetch('/api/public/settings');
        const data = await res.json();
        if (data.success) {
            settings.value = data.data;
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
.hero {
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 8rem 3rem 5rem;
    position: relative;
    overflow: hidden;
    background: transparent;
}
.hero-bg {
    position: absolute;
    inset: 0;
    background: linear-gradient(to right, rgba(15, 33, 64, 0.97) 0%, rgba(15, 33, 64, 0.92) 45%, rgba(15, 33, 64, 0.65) 72%, rgba(15, 33, 64, 0.3) 100%), radial-gradient(ellipse 40% 50% at 10% 85%, rgba(93, 202, 165, 0.05) 0%, transparent 50%);
}
.hero-dots {
    position: absolute;
    inset: 0;
    opacity: 0.04;
    background-image: radial-gradient(circle, #5DCAA5 1px, transparent 1px);
    background-size: 40px 40px;
}
.hero-photo {
    position: absolute;
    top: 0;
    right: 0;
    bottom: 0;
    left: 0;
    width: 100%;
    background: url('/images/hero_bg.webp') center/cover no-repeat;
    mask-image: linear-gradient(to right, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.4) 35%, rgba(0, 0, 0, 0.75) 60%, black 100%);
    -webkit-mask-image: linear-gradient(to right, rgba(0, 0, 0, 0.15) 0%, rgba(0, 0, 0, 0.4) 35%, rgba(0, 0, 0, 0.75) 60%, black 100%);
    opacity: 0.45;
}
.hero-content {
    position: relative;
    max-width: 780px;
}
.hero-eyebrow {
    font-size: 0.7rem;
    letter-spacing: 0.32em;
    text-transform: uppercase;
    color: var(--teal-light);
    margin-bottom: 1.5rem;
}
.hero h1 {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2.8rem, 6vw, 5.2rem);
    font-weight: 400;
    line-height: 1.1;
    margin-bottom: 2rem;
    color: var(--sand);
}

.hero-desc {
    font-size: 1rem;
    color: rgba(245, 240, 232, 0.6);
    max-width: 520px;
    margin-bottom: 3rem;
    line-height: 1.85;
}
.hero-buttons {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}
.hero-cta {
    display: inline-flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.95rem 2.4rem;
    background: var(--teal);
    color: #fff;
    text-decoration: none;
    font-size: 0.82rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    font-weight: 500;
    border-radius: 3px;
    transition: background 0.3s;
}
.hero-cta:hover {
    background: var(--teal-dim);
}
.hero-btn-gold {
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
    transition: all 0.25s;
}
.hero-btn-gold:hover {
    box-shadow: 0 6px 28px rgba(201, 168, 76, 0.55);
    transform: translateY(-1px);
    filter: brightness(1.08);
}
.hero-stats {
    position: absolute;
    right: 3rem;
    bottom: 4rem;
    display: flex;
    gap: 3rem;
}
.hero-stat {
    text-align: right;
}
.hero-stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 2.8rem;
    font-weight: 400;
    color: var(--teal-light);
    line-height: 1;
}
.hero-stat-label {
    font-size: 0.68rem;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: rgba(245, 240, 232, 0.35);
    margin-top: 0.4rem;
}
@media (max-width: 768px) {
    .hero {
        padding: 5.5rem 1.2rem 3.5rem;
        min-height: auto;
    }
    .hero h1 {
        font-size: clamp(2rem, 8vw, 2.8rem);
    }
    .hero-stats {
        position: static;
        margin-top: 2.5rem;
        gap: 1.5rem;
        flex-wrap: wrap;
    }
    .hero-stat {
        text-align: left;
    }
    .hero-stat-num {
        font-size: 2rem;
    }
}
</style>
