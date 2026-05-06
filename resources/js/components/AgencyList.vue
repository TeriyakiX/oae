<template>
    <section class="agencies" id="agencies">
        <div class="section-label">Рейтинг 2026</div>
        <h2 class="section-title">Лучшие агентства<br>недвижимости <em>Дубая</em></h2>
        <p class="section-desc">Отобранные редакцией топ-агентства по критериям репутации, объёма продаж, прозрачности и качества сервиса.</p>

        <div v-if="loading" class="loading">Загрузка...</div>
        <div v-else>
            <div class="agencies-grid">
                <AgencyCard v-for="agency in displayedAgencies" :key="agency.id" :agency="agency" />
            </div>

            <div v-if="hasMoreAgencies" class="toggle-btn-container">
                <button @click="toggleMoreAgencies" class="toggle-btn">
                    <span>{{ showAllAgencies ? 'Скрыть' : 'Показать больше агентств' }}</span>
                    <span class="toggle-arrow" :class="{ rotated: showAllAgencies }">↓</span>
                </button>
            </div>
        </div>
    </section>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import AgencyCard from './AgencyCard.vue';
import { fetchAgencies } from '../services/api';

const agencies = ref([]);
const loading = ref(true);
const showAllAgencies = ref(false);

const initialAgenciesCount = 6;
const displayedAgencies = computed(() => {
    if (showAllAgencies.value) return agencies.value;
    return agencies.value.slice(0, initialAgenciesCount);
});
const hasMoreAgencies = computed(() => agencies.value.length > initialAgenciesCount);

const toggleMoreAgencies = () => {
    showAllAgencies.value = !showAllAgencies.value;
};

onMounted(async () => {
    try {
        console.log('Fetching agencies...');
        const response = await fetchAgencies();
        console.log('Response:', response);
        agencies.value = response.data;
        console.log('Agencies loaded:', agencies.value.length);
    } catch (error) {
        console.error('API error:', error);
    } finally {
        loading.value = false;
    }
});
</script>

<style scoped>
.agencies {
    background: var(--sand);
    padding: 6rem 3rem;
}
.section-label {
    font-size: 0.68rem;
    letter-spacing: 0.3em;
    text-transform: uppercase;
    color: var(--teal);
    margin-bottom: 0.9rem;
}
.section-title {
    font-family: 'Playfair Display', serif;
    font-size: clamp(2rem, 4vw, 3rem);
    font-weight: 400;
    line-height: 1.15;
    margin-bottom: 1.4rem;
    color: var(--navy);
}
.section-title em {
    font-style: italic;
    color: var(--teal);
}
.section-desc {
    color: var(--text-muted);
    max-width: 560px;
    line-height: 1.9;
    font-size: 0.95rem;
}
.agencies-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 1.5rem;
    margin-top: 4rem;
}
.loading {
    text-align: center;
    padding: 60px;
    font-size: 18px;
    color: #666;
}
.toggle-btn-container {
    margin-top: 2rem;
    text-align: center;
}
.toggle-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    background: none;
    border: 1px solid var(--border-teal);
    color: var(--teal);
    font-family: 'Outfit', sans-serif;
    font-size: 0.8rem;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    padding: 0.75rem 2rem;
    cursor: pointer;
    border-radius: 3px;
    transition: background 0.25s, color 0.25s;
}
.toggle-btn:hover {
    background: var(--teal);
    color: #fff;
}
.toggle-arrow {
    font-size: 1rem;
    transition: transform 0.3s;
    display: inline-block;
}
.toggle-arrow.rotated {
    transform: rotate(180deg);
}
@media (max-width: 768px) {
    .agencies {
        padding: 3rem 1.2rem;
    }
    .agencies-grid {
        grid-template-columns: 1fr;
    }
}
</style>
