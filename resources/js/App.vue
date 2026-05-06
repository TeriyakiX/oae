<template>
    <div id="app">
        <router-view />
        <LeadModal />
    </div>
</template>

<script setup>
import LeadModal from './components/LeadModal.vue';
</script>
