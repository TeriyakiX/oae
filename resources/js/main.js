import { createApp } from 'vue';
import router from './router';
import App from './App.vue';
import '../css/app.css';

console.log('Vue app starting...');

const app = createApp(App);
app.use(router);
app.mount('#app');

console.log('Vue app mounted');
