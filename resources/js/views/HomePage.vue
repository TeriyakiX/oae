<template>
    <div>
        <NavBar />
        <HeroSection />
        <div class="divider"></div>
        <AgencyList />
        <div class="divider"></div>
        <ArticlesPreview
            @open-article="openArticle"
            @open-all="openArticlesPage"
        />
        <div class="divider"></div>
        <TipsSection />
        <FooterSection />

        <ArticlesPage
            v-if="showArticlesPage"
            @close="showArticlesPage = false"
        />
    </div>
</template>

<script setup>
import { ref } from 'vue';
import NavBar from '../components/NavBar.vue';
import HeroSection from '../components/HeroSection.vue';
import AgencyList from '../components/AgencyList.vue';
import ArticlesPreview from '../components/ArticlesPreview.vue';
import TipsSection from '../components/TipsSection.vue';
import FooterSection from '../components/FooterSection.vue';
import ArticlesPage from './ArticlesPage.vue';

const showArticlesPage = ref(false);

const openArticlesPage = () => {
    showArticlesPage.value = true;
    document.body.style.overflow = 'hidden';
};

const openArticle = (id) => {
    showArticlesPage.value = true;
};
</script>

<style>
.divider {
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--border-teal), transparent);
}
</style>
