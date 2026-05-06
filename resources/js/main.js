import { createApp } from 'vue';
import router from './router';
import App from './App.vue';

console.log('Vue app starting...'); // добавим для проверки

const app = createApp(App);
app.use(router);
app.mount('#app');

console.log('Vue app mounted');
