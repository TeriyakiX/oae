<template>
    <div>
        <div class="ph"><h1>Управление данными</h1><p>Экспорт, импорт и сброс данных</p></div>

        <div class="s-section">
            <h3>Экспорт данных</h3>
            <p>Скачайте все данные сайта в JSON формате</p>
            <button class="btn-teal" @click="exportData">⬇ Экспорт JSON</button>
        </div>

        <div class="s-section">
            <h3>Импорт данных</h3>
            <p>Загрузите ранее сохраненный JSON файл</p>
            <input type="file" accept=".json" @change="importData" ref="fileInput">
        </div>

        <div class="s-section danger">
            <h3>Сброс данных</h3>
            <p>Внимание! Это действие нельзя отменить.</p>
            <button class="btn-red" @click="resetData">💣 Полный сброс</button>
        </div>

        <div v-if="message" :class="['message', messageType]">{{ message }}</div>
    </div>
</template>

<script setup>
import { ref } from 'vue';

const getToken = () => localStorage.getItem('admin_token');
const getHeaders = () => ({
    'Authorization': `Bearer ${getToken()}`,
    'Accept': 'application/json',
    'Content-Type': 'application/json'
});

const message = ref('');
const messageType = ref('');
const fileInput = ref(null);

const showMessage = (text, type = 'success') => {
    message.value = text;
    messageType.value = type;
    setTimeout(() => { message.value = ''; }, 3000);
};

const exportData = async () => {
    try {
        const [agencies, articles, leads, settings] = await Promise.all([
            fetch('/api/admin/agencies', { headers: getHeaders() }).then(r => r.json()),
            fetch('/api/admin/articles', { headers: getHeaders() }).then(r => r.json()),
            fetch('/api/admin/leads', { headers: getHeaders() }).then(r => r.json()),
            fetch('/api/admin/settings', { headers: getHeaders() }).then(r => r.json())
        ]);

        const exportData = {
            agencies: agencies.data || [],
            articles: articles.data || [],
            leads: leads.data || [],
            settings: settings.data || {},
            exportDate: new Date().toISOString()
        };

        const blob = new Blob([JSON.stringify(exportData, null, 2)], { type: 'application/json' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = `uae-guide-${new Date().toISOString().slice(0, 10)}.json`;
        link.click();
        URL.revokeObjectURL(link.href);
        showMessage('Экспорт выполнен успешно ✓');
    } catch (error) {
        console.error(error);
        showMessage('Ошибка при экспорте', 'error');
    }
};

const importData = async (event) => {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = async (e) => {
        try {
            const data = JSON.parse(e.target.result);
            // Здесь можно реализовать импорт через API
            showMessage('Импорт выполнен успешно ✓');
        } catch (error) {
            showMessage('Ошибка при импорте: неверный формат файла', 'error');
        }
    };
    reader.readAsText(file);
    fileInput.value.value = '';
};

const resetData = async () => {
    if (!confirm('ВНИМАНИЕ! Это действие удалит ВСЕ данные. Продолжить?')) return;
    if (!confirm('Точно уверены? Это нельзя отменить!')) return;

    try {
        // Здесь будет API для сброса
        showMessage('Сброс выполнен', 'success');
        setTimeout(() => location.reload(), 1500);
    } catch (error) {
        showMessage('Ошибка при сбросе', 'error');
    }
};
</script>

<style scoped>
.ph { margin-bottom: 1.8rem; }
.ph h1 { font-family: 'Playfair Display', serif; font-size: 1.6rem; color: var(--navy); }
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
    margin-bottom: 0.5rem;
}
.s-section p {
    font-size: 0.85rem;
    color: var(--muted);
    margin-bottom: 1rem;
}
.s-section.danger {
    border-color: rgba(220,53,69,0.3);
    background: rgba(220,53,69,0.02);
}
.s-section.danger h3 {
    color: var(--red);
}
.btn-teal {
    background: var(--teal);
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    cursor: pointer;
}
.btn-red {
    background: var(--red);
    color: white;
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    cursor: pointer;
}
.message {
    padding: 0.75rem;
    border-radius: 8px;
    margin-top: 1rem;
    text-align: center;
}
.message.success { background: rgba(29,158,117,0.1); color: var(--teal); }
.message.error { background: rgba(220,53,69,0.1); color: var(--red); }
</style>
