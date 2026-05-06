<template>
    <div class="agency-card" :class="{ gold: agency.badge_type === 'gold-pick' }">
        <div class="agency-rank">{{ String(agency.sort_order).padStart(2, '0') }}</div>
        <span :class="['agency-badge', badgeClass]">{{ badgeText }}</span>
        <h3 class="agency-name">{{ agency.name }}</h3>
        <p class="agency-tagline">{{ agency.tagline }}</p>
        <p class="agency-desc">{{ truncate(agency.description, 100) }}</p>

        <div class="agency-specs">
            <div class="agency-spec">
                <div class="agency-spec-val">{{ agency.year_founded || '—' }}</div>
                <div class="agency-spec-key">Год основания</div>
            </div>
            <div class="agency-spec">
                <div class="agency-spec-val">{{ agency.units_sold || '—' }}</div>
                <div class="agency-spec-key">{{ agency.specs?.units_label || 'Показатель' }}</div>
            </div>
            <div class="agency-spec">
                <div class="agency-spec-val star">{{ stars }}</div>
                <div class="agency-spec-key">Рейтинг</div>
            </div>
        </div>

        <div class="google-rating">
            <div class="google-g">G</div>
            <span class="google-score">{{ agency.google_rating || '—' }}</span>
            <span class="google-stars">{{ stars }}</span>
            <span class="google-count">{{ agency.google_reviews_count || 'нет отзывов' }}</span>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    agency: {
        type: Object,
        required: true,
    },
});

const badgeClass = computed(() => {
    const classes = {
        'good': 'good',
        'gold-pick': 'gold-pick',
        'note': 'note',
    };
    return classes[props.agency.badge_type] || '';
});

const badgeText = computed(() => {
    const texts = {
        'good': 'Надёжный выбор',
        'gold-pick': '★ Выбор редакции 2026',
        'note': 'На заметку',
    };
    return texts[props.agency.badge_type] || '';
});

const stars = computed(() => {
    const rating = props.agency.google_rating || 0;
    const full = Math.floor(rating);
    const hasHalf = rating - full >= 0.5;
    const empty = 5 - full - (hasHalf ? 1 : 0);
    return '★'.repeat(full) + (hasHalf ? '½' : '') + '☆'.repeat(empty);
});

const truncate = (text, length) => {
    if (!text) return '';
    return text.length > length ? text.substring(0, length) + '...' : text;
};
</script>

<style scoped>
.agency-card {
    background: var(--cream);
    border: 1px solid var(--border);
    border-radius: 4px;
    padding: 2rem;
    position: relative;
    transition: box-shadow 0.3s, transform 0.3s;
    cursor: default;
    overflow: hidden;
}
.agency-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: transparent;
    transition: background 0.3s;
}
.agency-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 40px rgba(15, 33, 64, 0.1);
}
.agency-card:hover::after {
    background: var(--teal);
}
.agency-card.gold {
    border-color: rgba(201, 168, 76, 0.5);
    background: linear-gradient(160deg, #FDFAF5 70%, rgba(201, 168, 76, 0.06) 100%);
}
.agency-card.gold::after {
    background: linear-gradient(90deg, #C9A84C, #E8C96A) !important;
}
.agency-rank {
    font-family: 'Playfair Display', serif;
    font-size: 4rem;
    font-weight: 400;
    color: var(--sand-3);
    position: absolute;
    top: 1.2rem;
    right: 1.8rem;
    line-height: 1;
    user-select: none;
}
.agency-badge {
    display: inline-block;
    font-size: 0.63rem;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    padding: 0.3rem 0.85rem;
    border-radius: 2px;
    margin-bottom: 1.2rem;
    font-weight: 500;
}
.agency-badge.good {
    background: var(--navy);
    color: #fff;
}
.agency-badge.gold-pick {
    background: linear-gradient(135deg, #C9A84C, #E8C96A);
    color: #0F2140;
}
.agency-badge.note {
    background: var(--sand-3);
    color: var(--navy);
}
.agency-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.65rem;
    font-weight: 400;
    margin-bottom: 0.3rem;
    color: var(--navy);
    line-height: 1.2;
}
.agency-tagline {
    font-size: 0.78rem;
    color: var(--teal);
    letter-spacing: 0.06em;
    margin-bottom: 1.2rem;
    font-weight: 500;
}
.agency-desc {
    font-size: 0.87rem;
    color: var(--text-muted);
    line-height: 1.85;
    margin-bottom: 1.8rem;
}
.agency-specs {
    display: flex;
    gap: 1.5rem;
    border-top: 1px solid var(--border);
    padding-top: 1.2rem;
    margin-bottom: 1rem;
}
.agency-spec {
    text-align: center;
}
.agency-spec-val {
    font-weight: 700;
    font-size: 1rem;
}
.agency-spec-val.star {
    color: #f5a623;
    font-size: 0.9rem;
}
.agency-spec-key {
    font-size: 0.67rem;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--text-dim);
    margin-top: 0.1rem;
}
.google-rating {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    margin-top: 0.5rem;
    padding: 0.5rem 0.85rem;
    background: var(--sand);
    border-radius: 3px;
    border: 1px solid var(--border);
}
.google-g {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    flex-shrink: 0;
    background: linear-gradient(135deg, #4285f4 0%, #34a853 40%, #fbbc04 70%, #ea4335 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.6rem;
    font-weight: 700;
    color: #fff;
}
.google-score {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    color: var(--navy);
    font-weight: 400;
}
.google-stars {
    color: #FBBC04;
    font-size: 0.75rem;
    letter-spacing: -1px;
}
.google-count {
    font-size: 0.7rem;
    color: var(--text-dim);
}
</style>
