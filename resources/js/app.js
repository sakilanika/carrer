import { createApp } from 'vue';
import App from './App.vue';
import { reveal } from './composables/reveal';

createApp(App).directive('reveal', reveal).mount('#app');
